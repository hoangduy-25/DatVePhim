<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingStatus;
use App\Enums\MovieStatus;
use App\Enums\RefundStatus;
use App\Enums\RoomType;
use App\Enums\SeatType;
use App\Enums\ShowtimeStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CancelShowtimeRequest;
use App\Http\Requests\Admin\StoreShowtimeRequest;
use App\Http\Requests\Admin\UpdateShowtimeRequest;
use App\Models\Booking;
use App\Models\BookingSeat;
use App\Models\Cinema;
use App\Models\Movie;
use App\Models\RefundRequest;
use App\Models\Room;
use App\Models\Showtime;
use App\Models\ShowtimePrice;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ShowtimeController extends Controller
{
    private const CLEANING_BUFFER_MINUTES = 15;

    private const MAX_SHIFT_WITH_BOOKINGS_MINUTES = 120;

    public function index(Request $request): View
    {
        $selectedDate = $request->input('date', now()->toDateString());
        $selectedCinemaId = $request->integer('cinema_id') ?: null;
        $selectedRoomId = $request->integer('room_id') ?: null;

        $cinemas = Cinema::query()
            ->with(['rooms' => fn ($q) => $q->orderBy('name')])
            ->orderBy('name')
            ->get();

        $movies = Movie::query()
            ->whereIn('status', [MovieStatus::NowShowing->value, MovieStatus::ComingSoon->value])
            ->orderBy('title')
            ->get();

        $showtimes = Showtime::query()
            ->with([
                'movie',
                'room' => fn ($q) => $q->with('cinema')->withCount([
                    'seats as sellable_seats_count' => fn ($sq) => $sq->where('seat_type', '!=', SeatType::Aisle->value),
                ]),
                'prices',
            ])
            ->withCount([
                'bookings as active_bookings_count' => fn ($q) => $q->whereIn('status', [
                    BookingStatus::Pending->value,
                    BookingStatus::Paid->value,
                ]),
            ])
            ->whereDate('start_time', $selectedDate)
            ->when($selectedCinemaId, fn ($q) => $q->whereHas('room', fn ($rq) => $rq->where('cinema_id', $selectedCinemaId)))
            ->when($selectedRoomId, fn ($q) => $q->where('room_id', $selectedRoomId))
            ->orderBy('start_time')
            ->get();

        $bookedCounts = BookingSeat::query()
            ->selectRaw('showtime_id, COUNT(*) as total')
            ->whereIn('showtime_id', $showtimes->pluck('id'))
            ->whereHas('booking', fn ($q) => $q->whereIn('status', [BookingStatus::Pending->value, BookingStatus::Paid->value]))
            ->groupBy('showtime_id')
            ->pluck('total', 'showtime_id');

        return view('admin.showtimes.index', [
            'showtimes' => $showtimes,
            'bookedCounts' => $bookedCounts,
            'cinemas' => $cinemas,
            'movies' => $movies,
            'selectedDate' => $selectedDate,
            'selectedCinemaId' => $selectedCinemaId,
            'selectedRoomId' => $selectedRoomId,
            'roomTypes' => RoomType::cases(),
        ]);
    }

    public function store(StoreShowtimeRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $movie = Movie::findOrFail($data['movie_id']);
        if ($movie->status === MovieStatus::Ended) {
            return back()->withInput()->with('error', 'Phim đã ngừng chiếu, không thể tạo suất chiếu.');
        }

        $room = Room::withCount([
            'seats as sellable_seats_count' => fn ($q) => $q->where('seat_type', '!=', SeatType::Aisle->value),
        ])->findOrFail($data['room_id']);
        if ($room->sellable_seats_count === 0) {
            return back()->withInput()->with('error', 'Phòng chiếu chưa có ghế hợp lệ để mở bán. Vui lòng thiết lập sơ đồ ghế trước.');
        }

        $startTime = Carbon::parse($data['start_time']);
        $endTime = $startTime->copy()->addMinutes($movie->duration_minutes + self::CLEANING_BUFFER_MINUTES);

        $conflict = $this->findOverlappingShowtime($room->id, $startTime, $endTime);
        if ($conflict !== null) {
            return back()->withInput()->with(
                'error',
                "Trùng khung giờ với suất chiếu phim \"{$conflict->movie->title}\" ({$conflict->start_time->format('H:i')} - {$conflict->end_time->format('H:i')})."
            );
        }

        DB::transaction(function () use ($movie, $room, $startTime, $endTime, $data): void {
            $showtime = Showtime::create([
                'movie_id' => $movie->id,
                'room_id' => $room->id,
                'start_time' => $startTime,
                'end_time' => $endTime,
                'format' => $data['format'] ?? $room->room_type->value,
                'status' => ShowtimeStatus::Scheduled,
            ]);

            $defaultPrices = [
                SeatType::Standard->value => 75000,
                SeatType::Vip->value => 95000,
                SeatType::Couple->value => 170000,
            ];

            foreach ($defaultPrices as $seatType => $price) {
                ShowtimePrice::create([
                    'showtime_id' => $showtime->id,
                    'seat_type' => $seatType,
                    'price' => $price,
                ]);
            }
        });

        return redirect()
            ->route('admin.showtimes.index', ['date' => $startTime->toDateString()])
            ->with('success', 'Tạo suất chiếu mới thành công. Bạn có thể điều chỉnh lại bảng giá vé nếu cần.');
    }

    public function update(UpdateShowtimeRequest $request, Showtime $showtime): RedirectResponse
    {
        if ($showtime->status !== ShowtimeStatus::Scheduled || $showtime->start_time->isPast()) {
            return back()->with('error', 'Không thể sửa suất chiếu đã bắt đầu, đã kết thúc hoặc đã hủy.');
        }

        $data = $request->validated();
        $showtime->loadMissing(['movie', 'room']);

        $targetRoom = Room::withCount([
            'seats as sellable_seats_count' => fn ($q) => $q->where('seat_type', '!=', SeatType::Aisle->value),
        ])->findOrFail($data['room_id']);
        if ($targetRoom->sellable_seats_count === 0) {
            return back()->withInput()->with('error', 'Phòng chiếu đích chưa có ghế hợp lệ.');
        }

        $newStartTime = Carbon::parse($data['start_time']);
        $newEndTime = $newStartTime->copy()->addMinutes($showtime->movie->duration_minutes + self::CLEANING_BUFFER_MINUTES);

        $hasActiveBookings = $showtime->bookings()
            ->whereIn('status', [BookingStatus::Pending->value, BookingStatus::Paid->value])
            ->exists();

        if ($hasActiveBookings) {
            if ($targetRoom->id !== $showtime->room_id) {
                $oldSeatsCount = $showtime->room->seats()
                    ->where('seat_type', '!=', SeatType::Aisle->value)
                    ->count();
                if ($targetRoom->sellable_seats_count !== $oldSeatsCount) {
                    return back()->withInput()->with('error', 'Suất chiếu đã có vé đặt, không thể đổi sang phòng khác sức chứa.');
                }
            }

            if (abs($newStartTime->diffInMinutes($showtime->start_time)) > self::MAX_SHIFT_WITH_BOOKINGS_MINUTES) {
                return back()->withInput()->with('error', 'Suất chiếu đã có vé đặt, chỉ được phép dời giờ tối đa 120 phút.');
            }
        }

        $conflict = $this->findOverlappingShowtime($targetRoom->id, $newStartTime, $newEndTime, $showtime->id);
        if ($conflict !== null) {
            return back()->withInput()->with(
                'error',
                "Trùng khung giờ với suất chiếu phim \"{$conflict->movie->title}\" ({$conflict->start_time->format('H:i')} - {$conflict->end_time->format('H:i')})."
            );
        }

        $showtime->update([
            'room_id' => $targetRoom->id,
            'start_time' => $newStartTime,
            'end_time' => $newEndTime,
            'format' => $data['format'] ?? $targetRoom->room_type->value,
        ]);

        return redirect()
            ->route('admin.showtimes.index', ['date' => $newStartTime->toDateString()])
            ->with('success', $hasActiveBookings
                ? 'Cập nhật suất chiếu thành công. Hệ thống đã ghi nhận thay đổi cho các đơn vé đã đặt.'
                : 'Cập nhật suất chiếu thành công.');
    }

    public function cancel(CancelShowtimeRequest $request, Showtime $showtime): RedirectResponse
    {
        if ($showtime->status !== ShowtimeStatus::Scheduled || $showtime->start_time->isPast()) {
            return back()->with('error', 'Chỉ có thể hủy suất chiếu chưa bắt đầu và đang ở trạng thái mở bán.');
        }

        $cancelReason = $request->validated('cancel_reason');
        $refundCount = 0;

        DB::transaction(function () use ($showtime, $cancelReason, &$refundCount): void {
            $showtime->update([
                'status' => ShowtimeStatus::Cancelled,
                'cancel_reason' => $cancelReason,
            ]);

            $paidBookings = Booking::query()
                ->where('showtime_id', $showtime->id)
                ->where('status', BookingStatus::Paid->value)
                ->get();

            foreach ($paidBookings as $booking) {
                RefundRequest::firstOrCreate(
                    ['booking_id' => $booking->id],
                    [
                        'user_id' => $booking->user_id,
                        'reason' => 'Hủy suất chiếu: '.$cancelReason,
                        'refund_amount' => $booking->total_amount,
                        'status' => RefundStatus::Pending,
                    ]
                );
                $refundCount++;
            }

            Booking::query()
                ->where('showtime_id', $showtime->id)
                ->where('status', BookingStatus::Pending->value)
                ->update(['status' => BookingStatus::Cancelled->value]);
        });

        $message = $refundCount > 0
            ? "Đã hủy suất chiếu và tạo {$refundCount} yêu cầu hoàn tiền cho khách hàng."
            : 'Đã hủy suất chiếu thành công.';

        return redirect()
            ->route('admin.showtimes.index', ['date' => $showtime->start_time->toDateString()])
            ->with('success', $message);
    }

    private function findOverlappingShowtime(
        int $roomId,
        Carbon $startTime,
        Carbon $endTime,
        ?int $ignoreShowtimeId = null,
    ): ?Showtime {
        return Showtime::query()
            ->with('movie')
            ->where('room_id', $roomId)
            ->where('status', '!=', ShowtimeStatus::Cancelled->value)
            ->when($ignoreShowtimeId !== null, fn ($q) => $q->where('id', '!=', $ignoreShowtimeId))
            ->where('start_time', '<', $endTime)
            ->where('end_time', '>', $startTime)
            ->first();
    }
}
