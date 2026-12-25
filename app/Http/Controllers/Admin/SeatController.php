<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingStatus;
use App\Enums\SeatType;
use App\Enums\ShowtimeStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GenerateSeatRequest;
use App\Http\Requests\Admin\UpdateSeatTypeRequest;
use App\Models\BookingSeat;
use App\Models\Room;
use App\Models\Seat;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SeatController extends Controller
{
    public function index(Room $room): View
    {
        $room->load('cinema');

        $seats = $room->seats()
            ->orderBy('row_label')
            ->orderBy('col_number')
            ->get();

        $totalSellableSeats = $seats->where('seat_type', '!=', SeatType::Aisle)->count();

        return view('admin.seats.index', [
            'room' => $room,
            'seatRows' => $seats->groupBy('row_label'),
            'totalSellableSeats' => $totalSellableSeats,
        ]);
    }

    public function generateLayout(GenerateSeatRequest $request, Room $room): RedirectResponse
    {
        if ($this->roomHasFutureBookings($room)) {
            return back()->with('error', 'Phòng đã có vé đặt cho suất chiếu tương lai, không thể tạo lại sơ đồ ghế.');
        }

        $rows = (int) $request->validated('total_rows');
        $cols = (int) $request->validated('total_cols');
        $now = now();

        DB::transaction(function () use ($room, $rows, $cols, $now): void {
            $room->seats()->delete();

            $records = [];
            for ($r = 1; $r <= $rows; $r++) {
                $rowLabel = chr(64 + $r);
                for ($c = 1; $c <= $cols; $c++) {
                    $records[] = [
                        'room_id' => $room->id,
                        'row_label' => $rowLabel,
                        'col_number' => $c,
                        'seat_code' => $rowLabel.$c,
                        'seat_type' => SeatType::Standard->value,
                        'pair_code' => null,
                        'is_broken' => false,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
            }

            Seat::insert($records);

            $room->update([
                'total_rows' => $rows,
                'total_cols' => $cols,
            ]);
        });

        return redirect()
            ->route('admin.seats.index', $room)
            ->with('success', "Đã tạo sơ đồ ghế {$rows} hàng × {$cols} cột thành công.");
    }

    public function updateSeatTypes(UpdateSeatTypeRequest $request, Room $room): RedirectResponse|JsonResponse
    {
        $seatIds = $request->validated('seat_ids');
        $seatType = SeatType::from($request->validated('seat_type'));

        $seats = $room->seats()
            ->whereIn('id', $seatIds)
            ->orderBy('row_label')
            ->orderBy('col_number')
            ->get();

        if ($seats->count() !== count(array_unique($seatIds))) {
            return $this->respondError('Danh sách ghế không hợp lệ với phòng chiếu này.');
        }

        if ($this->seatsHaveFutureBookings($seats->pluck('id')->all())) {
            return $this->respondError('Không thể đổi loại ghế vì có ghế đang được đặt cho suất chiếu tương lai.');
        }

        if ($seatType === SeatType::Couple) {
            if ($seats->contains(fn (Seat $seat): bool => $seat->seat_type === SeatType::Aisle)) {
                return $this->respondError('Không thể gán ghế đôi lên ô lối đi. Vui lòng chuyển ô lối đi về ghế thường trước nếu muốn sử dụng lại.');
            }

            $pairs = $this->validateAndGroupAdjacentPairs($seats);
            if ($pairs === null) {
                return $this->respondError('Ghế đôi phải gồm các cặp 2 ghế liền kề nhau trên cùng một hàng.');
            }

            DB::transaction(function () use ($pairs): void {
                foreach ($pairs as [$first, $second]) {
                    $this->detachExistingCouplePartner($first);
                    $this->detachExistingCouplePartner($second);

                    $pairCode = $first->seat_code.'-'.$second->seat_code;
                    $first->update(['seat_type' => SeatType::Couple, 'pair_code' => $pairCode]);
                    $second->update(['seat_type' => SeatType::Couple, 'pair_code' => $pairCode]);
                }
            });
        } else {
            DB::transaction(function () use ($seats, $seatType): void {
                foreach ($seats as $seat) {
                    $this->detachExistingCouplePartner($seat);
                    $seat->update([
                        'seat_type' => $seatType,
                        'pair_code' => null,
                        'is_broken' => $seatType === SeatType::Aisle ? false : $seat->is_broken,
                    ]);
                }
            });
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Cập nhật loại ghế thành công.']);
        }

        return redirect()
            ->route('admin.seats.index', $room)
            ->with('success', 'Cập nhật loại ghế thành công.');
    }

    public function toggleBrokenStatus(Seat $seat): RedirectResponse|JsonResponse
    {
        if ($seat->seat_type === SeatType::Aisle) {
            return $this->respondError('Không thể khóa ghế hỏng đối với ô lối đi.');
        }

        $willLock = ! $seat->is_broken;

        if ($willLock && $this->seatsHaveFutureBookings([$seat->id])) {
            return $this->respondError("Ghế {$seat->seat_code} đã được đặt cho suất chiếu sắp tới. Vui lòng xử lý vé liên quan trước khi khóa.");
        }

        $seat->update(['is_broken' => $willLock]);

        $message = $willLock
            ? "Đã khóa ghế hỏng {$seat->seat_code}."
            : "Đã mở khóa ghế {$seat->seat_code}.";

        if (request()->expectsJson()) {
            return response()->json([
                'message' => $message,
                'is_broken' => $willLock,
            ]);
        }

        return redirect()
            ->route('admin.seats.index', $seat->room_id)
            ->with('success', $message);
    }

    /**
     * @param  Collection<int, Seat>  $seats
     * @return array<int, array{0: Seat, 1: Seat}>|null
     */
    private function validateAndGroupAdjacentPairs($seats): ?array
    {
        if ($seats->count() < 2 || $seats->count() % 2 !== 0) {
            return null;
        }

        $pairs = [];
        $list = $seats->values();

        for ($i = 0; $i < $list->count(); $i += 2) {
            $first = $list[$i];
            $second = $list[$i + 1];

            if ($first->row_label !== $second->row_label) {
                return null;
            }

            if ($second->col_number - $first->col_number !== 1) {
                return null;
            }

            $pairs[] = [$first, $second];
        }

        return $pairs;
    }

    private function detachExistingCouplePartner(Seat $seat): void
    {
        if ($seat->pair_code === null) {
            return;
        }

        Seat::query()
            ->where('room_id', $seat->room_id)
            ->where('pair_code', $seat->pair_code)
            ->where('id', '!=', $seat->id)
            ->update([
                'seat_type' => SeatType::Standard->value,
                'pair_code' => null,
            ]);
    }

    private function roomHasFutureBookings(Room $room): bool
    {
        return BookingSeat::query()
            ->whereHas('showtime', function ($q) use ($room): void {
                $q->where('room_id', $room->id)
                    ->where('start_time', '>', now())
                    ->where('status', '!=', ShowtimeStatus::Cancelled->value);
            })
            ->whereHas('booking', function ($q): void {
                $q->whereIn('status', [BookingStatus::Pending->value, BookingStatus::Paid->value]);
            })
            ->exists();
    }

    /**
     * @param  array<int, int>  $seatIds
     */
    private function seatsHaveFutureBookings(array $seatIds): bool
    {
        return BookingSeat::query()
            ->whereIn('seat_id', $seatIds)
            ->whereHas('showtime', function ($q): void {
                $q->where('start_time', '>', now())
                    ->where('status', '!=', ShowtimeStatus::Cancelled->value);
            })
            ->whereHas('booking', function ($q): void {
                $q->whereIn('status', [BookingStatus::Pending->value, BookingStatus::Paid->value]);
            })
            ->exists();
    }

    private function respondError(string $message): RedirectResponse|JsonResponse
    {
        if (request()->expectsJson()) {
            return response()->json(['message' => $message], 422);
        }

        return back()->with('error', $message);
    }
}
