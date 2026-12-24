<?php

namespace App\Http\Controllers;

use App\Enums\BookingStatus;
use App\Enums\ComboStatus;
use App\Enums\DiscountType;
use App\Enums\PaymentMethod;
use App\Enums\SeatType;
use App\Enums\ShowtimeStatus;
use App\Http\Requests\Booking\HoldSeatRequest;
use App\Http\Requests\Booking\SelectComboRequest;
use App\Models\Booking;
use App\Models\BookingCombo;
use App\Models\BookingSeat;
use App\Models\Cinema;
use App\Models\Combo;
use App\Models\Movie;
use App\Models\Promotion;
use App\Models\Seat;
use App\Models\Showtime;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BookingController extends Controller
{
    public const HOLD_MINUTES = 10;

    public const MAX_SEATS_PER_BOOKING = HoldSeatRequest::MAX_SEATS;

    /**
     * UC-10: Chọn ngày chiếu, rạp & giờ chiếu.
     */
    public function selectShowtime(Request $request): View
    {
        $validated = Validator::make($request->query(), [
            'movie_id' => ['nullable', 'integer', 'exists:movies,id'],
            'cinema_id' => ['nullable', 'integer', 'exists:cinemas,id'],
            'date' => ['nullable', 'date_format:Y-m-d'],
        ])->valid();

        $movies = Movie::query()
            ->whereHas('showtimes', function ($query) {
                $query->where('status', ShowtimeStatus::Scheduled->value)
                    ->where('start_time', '>', now());
            })
            ->orderBy('title')
            ->get();

        $selectedMovieId = isset($validated['movie_id'])
            ? (int) $validated['movie_id']
            : ($movies->first()?->id);

        $selectedMovie = $movies->firstWhere('id', $selectedMovieId);

        $upcomingDates = collect();
        $cinemas = collect();
        $selectedDate = $validated['date'] ?? null;
        $selectedCinemaId = isset($validated['cinema_id']) ? (int) $validated['cinema_id'] : null;

        if ($selectedMovie) {
            $movieShowtimeTimes = Showtime::query()
                ->where('movie_id', $selectedMovie->id)
                ->where('status', ShowtimeStatus::Scheduled->value)
                ->where('start_time', '>', now())
                ->orderBy('start_time')
                ->pluck('start_time');

            $upcomingDates = $movieShowtimeTimes
                ->map(fn (Carbon $dt) => $dt->toDateString())
                ->unique()
                ->values();

            $selectedDate = $selectedDate ?? ($upcomingDates->first() ?? now()->toDateString());

            $cinemas = Cinema::query()
                ->whereHas('rooms.showtimes', function ($query) use ($selectedMovie) {
                    $query->where('movie_id', $selectedMovie->id)
                        ->where('status', ShowtimeStatus::Scheduled->value)
                        ->where('start_time', '>', now());
                })
                ->orderBy('name')
                ->get();
        } else {
            $selectedDate = $selectedDate ?? now()->toDateString();
        }

        $dateOptions = collect(range(0, 6))->map(function (int $offset) use ($upcomingDates) {
            $date = now()->addDays($offset)->startOfDay();
            $dateStr = $date->toDateString();

            return [
                'date' => $dateStr,
                'dow' => $offset === 0 ? 'Hôm nay' : $this->vietnameseWeekday($date->dayOfWeekIso),
                'label' => $date->format('d/m'),
                'has_showtime' => $upcomingDates->contains($dateStr),
            ];
        });

        // If the first upcoming showtime is beyond the 7-day strip, include it in dateOptions
        foreach ($upcomingDates as $extraDate) {
            if (! $dateOptions->contains('date', $extraDate)) {
                $parsed = Carbon::parse($extraDate);
                $dateOptions->push([
                    'date' => $extraDate,
                    'dow' => $this->vietnameseWeekday($parsed->dayOfWeekIso),
                    'label' => $parsed->format('d/m'),
                    'has_showtime' => true,
                ]);
            }
        }
        $dateOptions = $dateOptions->sortBy('date')->values();

        $cinemaGroups = collect();
        if ($selectedMovie) {
            $showtimes = Showtime::query()
                ->with(['room.cinema', 'prices'])
                ->where('movie_id', $selectedMovie->id)
                ->where('status', ShowtimeStatus::Scheduled->value)
                ->where('start_time', '>', now())
                ->whereDate('start_time', $selectedDate)
                ->when($selectedCinemaId, fn ($query) => $query->whereHas('room', fn ($roomQuery) => $roomQuery->where('cinema_id', $selectedCinemaId)))
                ->orderBy('start_time')
                ->get();

            $cinemaGroups = $showtimes
                ->groupBy(fn (Showtime $showtime) => $showtime->room?->cinema_id ?? 0)
                ->map(function (Collection $group) {
                    /** @var Showtime $first */
                    $first = $group->first();

                    return [
                        'cinema' => $first->room?->cinema,
                        'showtimes' => $group->values(),
                    ];
                })
                ->values();
        }

        return view('booking.select-showtime', [
            'movies' => $movies,
            'selectedMovie' => $selectedMovie,
            'cinemas' => $cinemas,
            'selectedCinemaId' => $selectedCinemaId,
            'selectedDate' => $selectedDate,
            'dateOptions' => $dateOptions,
            'cinemaGroups' => $cinemaGroups,
        ]);
    }

    /**
     * UC-10: Lưu suất chiếu vào session và chuyển sang sơ đồ phòng chiếu (UC-11).
     */
    public function storeShowtimeSelection(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'showtime_id' => ['required', 'integer', 'exists:showtimes,id'],
        ], [
            'showtime_id.required' => 'Vui lòng chọn một suất chiếu.',
            'showtime_id.exists' => 'Suất chiếu không tồn tại.',
        ]);

        $showtime = Showtime::query()->findOrFail($data['showtime_id']);

        if ($showtime->status !== ShowtimeStatus::Scheduled || $showtime->start_time->lessThanOrEqualTo(now())) {
            return back()->with('error', 'Suất chiếu này đã bắt đầu hoặc không còn mở bán.');
        }

        $request->session()->put('booking.showtime_id', $showtime->id);

        return redirect()->route('bookings.seat-map', $showtime);
    }

    /**
     * UC-11: Xem sơ đồ phòng chiếu và trạng thái ghế theo thời gian thực.
     */
    public function showSeatMap(Request $request, Showtime $showtime): View|RedirectResponse
    {
        if ($showtime->status !== ShowtimeStatus::Scheduled || $showtime->start_time->lessThanOrEqualTo(now())) {
            return redirect()
                ->route('bookings.create', ['movie_id' => $showtime->movie_id])
                ->with('error', 'Suất chiếu này đã bắt đầu hoặc đã bị hủy. Vui lòng chọn suất chiếu khác.');
        }

        $request->session()->put('booking.showtime_id', $showtime->id);

        self::releaseExpiredHolds($showtime->id);

        $showtime->load(['movie', 'room.cinema', 'prices']);

        $seats = Seat::query()
            ->where('room_id', $showtime->room_id)
            ->orderBy('row_label')
            ->orderBy('col_number')
            ->get();

        $prices = $this->resolvePriceMap($showtime);

        if ($seats->isEmpty()) {
            return view('booking.seat-map', [
                'showtime' => $showtime,
                'roomNotReady' => true,
                'seatRows' => collect(),
                'prices' => $prices,
                'selectedSeatIds' => [],
                'availableCount' => 0,
                'holdMinutes' => self::HOLD_MINUTES,
                'maxSeats' => self::MAX_SEATS_PER_BOOKING,
                'activeBooking' => null,
                'remainingSeconds' => 0,
            ]);
        }

        $userId = $request->user()->id;

        $activeBooking = Booking::query()
            ->with('bookingSeats')
            ->where('user_id', $userId)
            ->where('showtime_id', $showtime->id)
            ->where('status', BookingStatus::Pending->value)
            ->where('hold_expires_at', '>', now())
            ->latest('id')
            ->first();

        $myHeldSeatIds = $activeBooking
            ? $activeBooking->bookingSeats->pluck('seat_id')->map(fn ($id) => (int) $id)->all()
            : [];

        $occupiedSeats = BookingSeat::query()
            ->where('showtime_id', $showtime->id)
            ->whereHas('booking', function ($query) use ($activeBooking) {
                $query->where('status', BookingStatus::Paid->value)
                    ->orWhere(function ($pendingQuery) use ($activeBooking) {
                        $pendingQuery->where('status', BookingStatus::Pending->value)
                            ->where('hold_expires_at', '>', now());
                        if ($activeBooking) {
                            $pendingQuery->where('id', '!=', $activeBooking->id);
                        }
                    });
            })
            ->with('booking:id,status')
            ->get()
            ->keyBy('seat_id');

        $availableCount = 0;

        $seatRows = $seats->groupBy('row_label')->map(function (Collection $rowSeats, string $rowLabel) use ($occupiedSeats, $myHeldSeatIds, $prices, &$availableCount) {
            $items = $rowSeats->values()->map(function (Seat $seat) use ($occupiedSeats, $myHeldSeatIds, $prices, &$availableCount) {
                $seatTypeValue = $seat->seat_type->value;
                $occupied = $occupiedSeats->get($seat->id);

                if ($seat->is_broken) {
                    $status = 'broken';
                } elseif ($occupied) {
                    $status = $occupied->booking?->status === BookingStatus::Paid ? 'booked' : 'holding';
                } else {
                    $status = 'available';
                    $availableCount++;
                }

                return [
                    'id' => $seat->id,
                    'seat_code' => $seat->seat_code,
                    'row_label' => $seat->row_label,
                    'col_number' => $seat->col_number,
                    'seat_type' => $seatTypeValue,
                    'pair_code' => $seat->pair_code,
                    'status' => $status,
                    'is_mine' => in_array($seat->id, $myHeldSeatIds, true),
                    'price' => $prices[$seatTypeValue] ?? 0,
                ];
            })->all();

            return [
                'row' => $rowLabel,
                'seats' => $items,
            ];
        })->values();

        $remainingSeconds = $activeBooking?->hold_expires_at
            ? max(0, (int) now()->diffInSeconds($activeBooking->hold_expires_at, false))
            : 0;

        return view('booking.seat-map', [
            'showtime' => $showtime,
            'roomNotReady' => false,
            'seatRows' => $seatRows,
            'prices' => $prices,
            'selectedSeatIds' => $myHeldSeatIds,
            'availableCount' => $availableCount,
            'holdMinutes' => self::HOLD_MINUTES,
            'maxSeats' => self::MAX_SEATS_PER_BOOKING,
            'activeBooking' => $activeBooking,
            'remainingSeconds' => $remainingSeconds,
        ]);
    }

    /**
     * UC-12: Chọn & giữ ghế tạm thời bằng DB::transaction + lockForUpdate().
     */
    public function holdSeats(HoldSeatRequest $request, Showtime $showtime): RedirectResponse
    {
        if ($showtime->status !== ShowtimeStatus::Scheduled || $showtime->start_time->lessThanOrEqualTo(now())) {
            return redirect()
                ->route('bookings.create', ['movie_id' => $showtime->movie_id])
                ->with('error', 'Suất chiếu này đã bắt đầu hoặc đã bị hủy.');
        }

        $requestedSeatIds = collect($request->validated('seat_ids'))
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        $userId = $request->user()->id;

        $result = DB::transaction(function () use ($showtime, $requestedSeatIds, $userId): array {
            /** @var Showtime $lockedShowtime */
            $lockedShowtime = Showtime::query()->lockForUpdate()->findOrFail($showtime->id);

            self::releaseExpiredHolds($lockedShowtime->id);

            $requestedSeats = Seat::query()
                ->where('room_id', $lockedShowtime->room_id)
                ->whereIn('id', $requestedSeatIds)
                ->get();

            if ($requestedSeats->count() !== $requestedSeatIds->count()) {
                return ['error' => 'Ghế được chọn không thuộc phòng chiếu của suất này.'];
            }

            // Expand couple seat pairs so both adjacent seats in a pair are reserved together
            $pairCodes = $requestedSeats
                ->filter(fn (Seat $seat) => $seat->seat_type === SeatType::Couple && filled($seat->pair_code))
                ->pluck('pair_code')
                ->unique()
                ->values();

            $selectedSeats = $requestedSeats->keyBy('id');

            if ($pairCodes->isNotEmpty()) {
                $partnerSeats = Seat::query()
                    ->where('room_id', $lockedShowtime->room_id)
                    ->whereIn('pair_code', $pairCodes)
                    ->get();

                foreach ($partnerSeats as $partner) {
                    $selectedSeats->put($partner->id, $partner);
                }
            }

            $selectedSeats = $selectedSeats->sortBy(fn (Seat $seat) => sprintf('%s%02d', $seat->row_label, $seat->col_number))->values();

            if ($selectedSeats->count() > self::MAX_SEATS_PER_BOOKING) {
                return ['error' => 'Mỗi lần đặt chỉ được chọn tối đa '.self::MAX_SEATS_PER_BOOKING.' ghế (ghế đôi tính là 2 vị trí).'];
            }

            $brokenSeats = $selectedSeats->filter(fn (Seat $seat) => $seat->is_broken);
            if ($brokenSeats->isNotEmpty()) {
                $codes = $brokenSeats->pluck('seat_code')->implode(', ');

                return ['error' => "Ghế {$codes} đang bảo trì / hỏng, không thể đặt."];
            }

            $existingBooking = Booking::query()
                ->where('user_id', $userId)
                ->where('showtime_id', $lockedShowtime->id)
                ->where('status', BookingStatus::Pending->value)
                ->where('hold_expires_at', '>', now())
                ->lockForUpdate()
                ->latest('id')
                ->first();

            $selectedIds = $selectedSeats->pluck('id')->all();

            $conflictSeatCodes = BookingSeat::query()
                ->where('showtime_id', $lockedShowtime->id)
                ->whereIn('seat_id', $selectedIds)
                ->whereHas('booking', function ($query) use ($existingBooking) {
                    $query->where('status', BookingStatus::Paid->value)
                        ->orWhere(function ($pendingQuery) use ($existingBooking) {
                            $pendingQuery->where('status', BookingStatus::Pending->value)
                                ->where('hold_expires_at', '>', now());
                            if ($existingBooking) {
                                $pendingQuery->where('id', '!=', $existingBooking->id);
                            }
                        });
                })
                ->with('seat:id,seat_code')
                ->get()
                ->pluck('seat.seat_code')
                ->filter()
                ->values();

            if ($conflictSeatCodes->isNotEmpty()) {
                $codes = $conflictSeatCodes->implode(', ');

                return ['error' => "Ghế {$codes} vừa có người đặt hoặc đang được giữ. Vui lòng chọn lại."];
            }

            $prices = $this->resolvePriceMap($lockedShowtime);
            $seatPrices = $this->calculateSeatPrices($selectedSeats, $prices);
            $ticketAmount = array_sum($seatPrices);

            $expiresAt = now()->addMinutes(self::HOLD_MINUTES);

            if ($existingBooking) {
                $existingBooking->bookingSeats()->delete();
                $existingBooking->update([
                    'ticket_amount' => $ticketAmount,
                    'hold_expires_at' => $expiresAt,
                ]);
                $booking = $existingBooking;
            } else {
                $booking = Booking::create([
                    'booking_code' => $this->generateBookingCode(),
                    'user_id' => $userId,
                    'showtime_id' => $lockedShowtime->id,
                    'ticket_amount' => $ticketAmount,
                    'combo_amount' => 0,
                    'discount_amount' => 0,
                    'total_amount' => $ticketAmount,
                    'status' => BookingStatus::Pending,
                    'hold_expires_at' => $expiresAt,
                ]);
            }

            foreach ($selectedSeats as $seat) {
                BookingSeat::create([
                    'booking_id' => $booking->id,
                    'showtime_id' => $lockedShowtime->id,
                    'seat_id' => $seat->id,
                    'price' => $seatPrices[$seat->id],
                ]);
            }

            self::recalculateTotals($booking);

            return ['booking' => $booking];
        });

        if (isset($result['error'])) {
            return redirect()
                ->route('bookings.seat-map', $showtime)
                ->with('error', $result['error']);
        }

        /** @var Booking $booking */
        $booking = $result['booking'];
        $request->session()->put('booking.active_id', $booking->id);

        return redirect()
            ->route('bookings.combos', $booking)
            ->with('success', 'Đã giữ ghế trong '.self::HOLD_MINUTES.' phút. Bạn có thể chọn thêm combo bắp nước.');
    }

    /**
     * UC-13: Hiển thị danh sách combo bắp nước đang bán.
     */
    public function showCombos(Request $request, Booking $booking): View|RedirectResponse
    {
        if ($redirect = $this->guardPendingBooking($request, $booking)) {
            return $redirect;
        }

        $booking->load(['showtime.movie', 'showtime.room.cinema', 'bookingSeats.seat', 'bookingCombos']);

        $combos = Combo::query()
            ->where('status', ComboStatus::Active->value)
            ->orderBy('price')
            ->get();

        $selectedCombos = $booking->bookingCombos
            ->mapWithKeys(fn (BookingCombo $item) => [$item->combo_id => $item->quantity])
            ->all();

        return view('booking.combos', [
            'booking' => $booking,
            'combos' => $combos,
            'selectedCombos' => $selectedCombos,
            'remainingSeconds' => $this->remainingHoldSeconds($booking),
        ]);
    }

    /**
     * UC-13: Lưu lựa chọn combo và cập nhật tổng tiền đơn đặt vé.
     */
    public function selectCombos(SelectComboRequest $request, Booking $booking): RedirectResponse
    {
        if ($redirect = $this->guardPendingBooking($request, $booking)) {
            return $redirect;
        }

        $comboInputs = collect($request->validated('combos', []))
            ->map(fn ($qty) => (int) ($qty ?? 0))
            ->filter(fn (int $qty) => $qty > 0);

        $error = DB::transaction(function () use ($booking, $comboInputs): ?string {
            /** @var Booking $lockedBooking */
            $lockedBooking = Booking::query()->lockForUpdate()->findOrFail($booking->id);

            if ($this->isBookingExpired($lockedBooking)) {
                $lockedBooking->update(['status' => BookingStatus::Expired]);

                return 'expired';
            }

            $lockedBooking->bookingCombos()->delete();

            $comboAmount = 0;

            if ($comboInputs->isNotEmpty()) {
                $activeCombos = Combo::query()
                    ->where('status', ComboStatus::Active->value)
                    ->whereIn('id', $comboInputs->keys())
                    ->get()
                    ->keyBy('id');

                if ($activeCombos->count() !== $comboInputs->count()) {
                    return 'Một hoặc nhiều combo đã ngừng bán hoặc không tồn tại.';
                }

                foreach ($comboInputs as $comboId => $qty) {
                    $combo = $activeCombos->get((int) $comboId);
                    $subtotal = $combo->price * $qty;
                    $comboAmount += $subtotal;

                    BookingCombo::create([
                        'booking_id' => $lockedBooking->id,
                        'combo_id' => $combo->id,
                        'quantity' => $qty,
                        'unit_price' => $combo->price,
                        'subtotal' => $subtotal,
                    ]);
                }
            }

            $lockedBooking->combo_amount = $comboAmount;
            self::recalculateTotals($lockedBooking);

            return null;
        });

        if ($error === 'expired') {
            return redirect()
                ->route('bookings.seat-map', $booking->showtime_id)
                ->with('error', 'Đã hết thời gian giữ ghế. Vui lòng chọn lại ghế.');
        }

        if ($error !== null) {
            return back()->with('error', $error);
        }

        return redirect()->route('bookings.summary', $booking);
    }

    /**
     * UC-14 & UC-15: Tóm tắt đơn đặt vé, nhập mã giảm giá và chọn phương thức thanh toán.
     */
    public function summary(Request $request, Booking $booking): View|RedirectResponse
    {
        if ($redirect = $this->guardPendingBooking($request, $booking)) {
            return $redirect;
        }

        $booking->load([
            'showtime.movie',
            'showtime.room.cinema',
            'bookingSeats.seat',
            'bookingCombos.combo',
            'promotion',
            'payment',
        ]);

        // Ensure displayed totals are always in sync with current promo validity
        self::recalculateTotals($booking);
        $booking->refresh()->load('promotion');

        $availablePromotions = Promotion::query()
            ->where('status', 'active')
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->where(function ($query) {
                $query->whereNull('usage_limit')
                    ->orWhereColumn('used_count', '<', 'usage_limit');
            })
            ->orderBy('min_order_amount')
            ->limit(6)
            ->get();

        return view('booking.summary', [
            'booking' => $booking,
            'paymentMethods' => PaymentMethod::cases(),
            'availablePromotions' => $availablePromotions,
            'remainingSeconds' => $this->remainingHoldSeconds($booking),
        ]);
    }

    /**
     * UC-14: Kiểm tra và áp dụng mã khuyến mãi cho đơn đặt vé.
     */
    public function applyPromotion(Request $request, Booking $booking): RedirectResponse|JsonResponse
    {
        if ($booking->user_id !== $request->user()->id) {
            abort(403);
        }

        if ($this->isBookingExpired($booking)) {
            $booking->update(['status' => BookingStatus::Expired]);
            $message = 'Đã hết thời gian giữ ghế. Vui lòng chọn lại ghế.';

            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $message, 'expired' => true], 410);
            }

            return redirect()->route('bookings.seat-map', $booking->showtime_id)->with('error', $message);
        }

        if ($booking->status !== BookingStatus::Pending) {
            $message = 'Đơn đặt vé này không thể áp dụng mã giảm giá.';

            return $request->expectsJson()
                ? response()->json(['success' => false, 'message' => $message], 422)
                : back()->with('error', $message);
        }

        $validator = Validator::make($request->all(), [
            'code' => ['required', 'string', 'max:50'],
        ], [
            'code.required' => 'Vui lòng nhập mã giảm giá.',
        ]);

        if ($validator->fails()) {
            $message = $validator->errors()->first('code');

            return $request->expectsJson()
                ? response()->json(['success' => false, 'message' => $message], 422)
                : back()->withErrors($validator)->with('promo_error', $message);
        }

        $code = mb_strtoupper(trim((string) $validator->validated()['code']));

        $result = DB::transaction(function () use ($booking, $code): array {
            /** @var Booking $lockedBooking */
            $lockedBooking = Booking::query()->lockForUpdate()->findOrFail($booking->id);

            $promotion = Promotion::query()
                ->whereRaw('UPPER(code) = ?', [$code])
                ->first();

            $subTotal = $lockedBooking->ticket_amount + $lockedBooking->combo_amount;
            $validationError = self::validatePromotionForOrder($promotion, $subTotal);

            if ($validationError !== null) {
                return ['error' => $validationError];
            }

            $discountAmount = self::calculateDiscount($promotion, $subTotal);
            $totalAmount = max(0, $subTotal - $discountAmount);

            $lockedBooking->update([
                'promotion_id' => $promotion->id,
                'discount_amount' => $discountAmount,
                'total_amount' => $totalAmount,
            ]);

            return [
                'promotion' => $promotion,
                'discount_amount' => $discountAmount,
                'total_amount' => $totalAmount,
            ];
        });

        if (isset($result['error'])) {
            return $request->expectsJson()
                ? response()->json(['success' => false, 'message' => $result['error']], 422)
                : back()->withInput()->with('promo_error', $result['error']);
        }

        /** @var Promotion $promo */
        $promo = $result['promotion'];
        $message = "Đã áp dụng mã {$promo->code}: giảm ".number_format($result['discount_amount'], 0, ',', '.').'đ.';

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => [
                    'code' => $promo->code,
                    'title' => $promo->title,
                    'discount_amount' => $result['discount_amount'],
                    'total_amount' => $result['total_amount'],
                ],
            ]);
        }

        return redirect()
            ->route('bookings.summary', $booking)
            ->with('success', $message);
    }

    /**
     * UC-14: Gỡ mã khuyến mãi đang áp dụng khỏi đơn đặt vé.
     */
    public function removePromotion(Request $request, Booking $booking): RedirectResponse|JsonResponse
    {
        if ($booking->user_id !== $request->user()->id) {
            abort(403);
        }

        if ($booking->status !== BookingStatus::Pending) {
            $message = 'Không thể thay đổi mã giảm giá cho đơn đặt vé này.';

            return $request->expectsJson()
                ? response()->json(['success' => false, 'message' => $message], 422)
                : back()->with('error', $message);
        }

        $totalAmount = $booking->ticket_amount + $booking->combo_amount;
        $booking->update([
            'promotion_id' => null,
            'discount_amount' => 0,
            'total_amount' => $totalAmount,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Đã gỡ mã giảm giá.',
                'data' => [
                    'discount_amount' => 0,
                    'total_amount' => $totalAmount,
                ],
            ]);
        }

        return redirect()
            ->route('bookings.summary', $booking)
            ->with('success', 'Đã gỡ mã giảm giá.');
    }

    /**
     * Giải phóng các đơn đặt vé giữ ghế đã quá hạn hold_expires_at.
     */
    public static function releaseExpiredHolds(?int $showtimeId = null): int
    {
        return Booking::query()
            ->where('status', BookingStatus::Pending->value)
            ->whereNotNull('hold_expires_at')
            ->where('hold_expires_at', '<=', now())
            ->when($showtimeId !== null, fn ($query) => $query->where('showtime_id', $showtimeId))
            ->update(['status' => BookingStatus::Expired->value]);
    }

    /**
     * Kiểm tra điều kiện áp dụng mã khuyến mãi cho tổng tiền đơn hàng.
     */
    public static function validatePromotionForOrder(?Promotion $promotion, int $subTotal): ?string
    {
        if (! $promotion || $promotion->status !== 'active') {
            return 'Mã giảm giá không hợp lệ.';
        }

        if ($promotion->start_date && $promotion->start_date->isFuture()) {
            return 'Mã giảm giá chưa đến thời gian áp dụng.';
        }

        if ($promotion->end_date && $promotion->end_date->isPast()) {
            return 'Mã giảm giá đã hết hạn.';
        }

        if ($promotion->usage_limit !== null && $promotion->used_count >= $promotion->usage_limit) {
            return 'Mã giảm giá đã hết lượt sử dụng.';
        }

        if ($subTotal < $promotion->min_order_amount) {
            return 'Đơn hàng tối thiểu '.number_format($promotion->min_order_amount, 0, ',', '.').'đ để áp dụng mã '.$promotion->code.'.';
        }

        return null;
    }

    /**
     * Tính số tiền được giảm của mã khuyến mãi.
     */
    public static function calculateDiscount(Promotion $promotion, int $subTotal): int
    {
        if ($promotion->discount_type === DiscountType::Percent) {
            $discount = (int) round($subTotal * $promotion->discount_value / 100);
            if ($promotion->max_discount_amount !== null) {
                $discount = min($discount, $promotion->max_discount_amount);
            }
        } else {
            $discount = $promotion->discount_value;
        }

        return max(0, min($discount, $subTotal));
    }

    /**
     * Đồng bộ lại tiền giảm giá và tổng thanh toán cho đơn hàng.
     */
    public static function recalculateTotals(Booking $booking): void
    {
        $subTotal = $booking->ticket_amount + $booking->combo_amount;
        $discountAmount = 0;
        $promotionId = $booking->promotion_id;

        if ($promotionId !== null) {
            $promotion = Promotion::query()->find($promotionId);
            if (self::validatePromotionForOrder($promotion, $subTotal) === null) {
                $discountAmount = self::calculateDiscount($promotion, $subTotal);
            } else {
                $promotionId = null;
            }
        }

        $booking->update([
            'promotion_id' => $promotionId,
            'discount_amount' => $discountAmount,
            'total_amount' => max(0, $subTotal - $discountAmount),
        ]);
    }

    private function guardPendingBooking(Request $request, Booking $booking): ?RedirectResponse
    {
        if ($booking->user_id !== $request->user()->id) {
            abort(403);
        }

        if ($booking->status === BookingStatus::Paid) {
            return redirect()->route('payment.success', $booking);
        }

        if ($this->isBookingExpired($booking)) {
            $booking->update(['status' => BookingStatus::Expired]);

            return redirect()
                ->route('bookings.seat-map', $booking->showtime_id)
                ->with('error', 'Đã hết thời gian giữ ghế. Vui lòng chọn lại ghế.');
        }

        if ($booking->status !== BookingStatus::Pending) {
            return redirect()
                ->route('bookings.seat-map', $booking->showtime_id)
                ->with('error', 'Đơn đặt vé này không còn hiệu lực. Vui lòng đặt lại.');
        }

        return null;
    }

    private function isBookingExpired(Booking $booking): bool
    {
        return $booking->status === BookingStatus::Pending
            && $booking->hold_expires_at !== null
            && $booking->hold_expires_at->lessThanOrEqualTo(now());
    }

    private function remainingHoldSeconds(Booking $booking): int
    {
        if (! $booking->hold_expires_at) {
            return 0;
        }

        return max(0, (int) now()->diffInSeconds($booking->hold_expires_at, false));
    }

    /**
     * @return array<string, int>
     */
    private function resolvePriceMap(Showtime $showtime): array
    {
        $showtime->loadMissing('prices');

        $prices = [
            SeatType::Standard->value => 0,
            SeatType::Vip->value => 0,
            SeatType::Couple->value => 0,
        ];

        foreach ($showtime->prices as $priceRow) {
            $prices[$priceRow->seat_type->value] = $priceRow->price;
        }

        return $prices;
    }

    /**
     * Calculate exact integer prices for each selected seat, splitting couple pair price across both rows.
     *
     * @param  Collection<int, Seat>  $selectedSeats
     * @param  array<string, int>  $prices
     * @return array<int, int>
     */
    private function calculateSeatPrices(Collection $selectedSeats, array $prices): array
    {
        $seatPrices = [];
        $handledPairCodes = [];

        foreach ($selectedSeats as $seat) {
            if ($seat->seat_type === SeatType::Couple && filled($seat->pair_code)) {
                if (in_array($seat->pair_code, $handledPairCodes, true)) {
                    continue;
                }

                $pairSeats = $selectedSeats
                    ->filter(fn (Seat $s) => $s->pair_code === $seat->pair_code)
                    ->values();

                $pairPrice = $prices[SeatType::Couple->value] ?? 0;

                if ($pairSeats->count() === 2) {
                    $half = intdiv($pairPrice, 2);
                    $remainder = $pairPrice % 2;
                    $seatPrices[$pairSeats[0]->id] = $half + $remainder;
                    $seatPrices[$pairSeats[1]->id] = $half;
                } else {
                    foreach ($pairSeats as $pSeat) {
                        $seatPrices[$pSeat->id] = $pairPrice;
                    }
                }

                $handledPairCodes[] = $seat->pair_code;
            } else {
                $seatPrices[$seat->id] = $prices[$seat->seat_type->value] ?? 0;
            }
        }

        return $seatPrices;
    }

    private function generateBookingCode(): string
    {
        do {
            $code = 'PTF-'.now()->format('ymd').'-'.Str::upper(Str::random(4));
        } while (Booking::query()->where('booking_code', $code)->exists());

        return $code;
    }

    private function vietnameseWeekday(int $dayOfWeekIso): string
    {
        return match ($dayOfWeekIso) {
            1 => 'Thứ 2',
            2 => 'Thứ 3',
            3 => 'Thứ 4',
            4 => 'Thứ 5',
            5 => 'Thứ 6',
            6 => 'Thứ 7',
            default => 'CN',
        };
    }
}
