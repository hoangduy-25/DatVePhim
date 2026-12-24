<?php

namespace App\Http\Controllers;

use App\Enums\BookingStatus;
use App\Enums\PaymentMethod;
use App\Http\Requests\Booking\PaymentRequest;
use App\Mail\BookingConfirmationMail;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Promotion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class PaymentController extends Controller
{
    /**
     * UC-15: Khởi tạo giao dịch thanh toán và chuyển sang cổng thanh toán.
     */
    public function pay(PaymentRequest $request, Booking $booking): RedirectResponse
    {
        if ($booking->user_id !== $request->user()->id) {
            abort(403);
        }

        if ($booking->status === BookingStatus::Paid) {
            return redirect()->route('payment.success', $booking);
        }

        $method = PaymentMethod::from($request->validated('method'));

        $result = DB::transaction(function () use ($booking, $method): array {
            /** @var Booking $lockedBooking */
            $lockedBooking = Booking::query()->lockForUpdate()->findOrFail($booking->id);

            if ($lockedBooking->status === BookingStatus::Paid) {
                return ['already_paid' => true];
            }

            if ($lockedBooking->status === BookingStatus::Pending
                && $lockedBooking->hold_expires_at !== null
                && $lockedBooking->hold_expires_at->lessThanOrEqualTo(now())
            ) {
                $lockedBooking->update(['status' => BookingStatus::Expired]);

                return ['expired' => true];
            }

            if ($lockedBooking->status !== BookingStatus::Pending) {
                return ['invalid' => true];
            }

            // Re-validate applied promo before creating payment transaction
            $previousPromoId = $lockedBooking->promotion_id;
            BookingController::recalculateTotals($lockedBooking);
            $lockedBooking->refresh();

            if ($previousPromoId !== null && $lockedBooking->promotion_id === null) {
                return ['promo_invalid' => true];
            }

            $transactionCode = strtoupper($method->value).'-'.now()->format('YmdHis').'-'.Str::upper(Str::random(4));

            $payment = Payment::query()->updateOrCreate(
                ['booking_id' => $lockedBooking->id],
                [
                    'transaction_code' => $transactionCode,
                    'method' => $method,
                    'amount' => $lockedBooking->total_amount,
                    'status' => 'pending',
                    'paid_at' => null,
                    'gateway_response' => null,
                ]
            );

            return ['payment' => $payment];
        });

        if (! empty($result['already_paid'])) {
            return redirect()->route('payment.success', $booking);
        }

        if (! empty($result['expired'])) {
            return redirect()
                ->route('payment.failed', ['booking' => $booking, 'reason' => 'expired'])
                ->with('error', 'Đã hết thời gian giữ ghế trước khi thanh toán.');
        }

        if (! empty($result['invalid'])) {
            return redirect()
                ->route('bookings.seat-map', $booking->showtime_id)
                ->with('error', 'Đơn đặt vé không còn hiệu lực. Vui lòng đặt lại.');
        }

        if (! empty($result['promo_invalid'])) {
            return redirect()
                ->route('bookings.summary', $booking)
                ->with('promo_error', 'Mã giảm giá đã hết hạn hoặc hết lượt sử dụng. Tổng tiền đã được cập nhật.');
        }

        return redirect()->route('payment.gateway', $result['payment']);
    }

    /**
     * Cổng thanh toán trực tuyến mô phỏng (VNPay / MoMo / ZaloPay / Tiền mặt tại quầy).
     */
    public function gateway(Request $request, Payment $payment): View|RedirectResponse
    {
        $payment->load(['booking.showtime.movie', 'booking.showtime.room.cinema', 'booking.bookingSeats.seat']);
        $booking = $payment->booking;

        if ($booking->user_id !== $request->user()->id) {
            abort(403);
        }

        if ($booking->status === BookingStatus::Paid) {
            return redirect()->route('payment.success', $booking);
        }

        if ($booking->status === BookingStatus::Pending
            && $booking->hold_expires_at !== null
            && $booking->hold_expires_at->lessThanOrEqualTo(now())
        ) {
            $booking->update(['status' => BookingStatus::Expired]);
            $payment->update([
                'status' => 'failed',
                'gateway_response' => ['response_code' => 'EXPIRED', 'message' => 'Hết thời gian giữ ghế'],
            ]);

            return redirect()->route('payment.failed', ['booking' => $booking, 'reason' => 'expired']);
        }

        if ($booking->status !== BookingStatus::Pending) {
            return redirect()->route('bookings.seat-map', $booking->showtime_id)
                ->with('error', 'Đơn đặt vé không còn hiệu lực.');
        }

        $remainingSeconds = $booking->hold_expires_at
            ? max(0, (int) now()->diffInSeconds($booking->hold_expires_at, false))
            : 0;

        return view('payment.gateway', [
            'payment' => $payment,
            'booking' => $booking,
            'remainingSeconds' => $remainingSeconds,
        ]);
    }

    /**
     * UC-15: Xử lý phản hồi từ cổng thanh toán (thành công, hủy, thất bại, quá hạn).
     */
    public function callback(Request $request, Payment $payment): RedirectResponse
    {
        $payment->load('booking');
        $booking = $payment->booking;

        if ($booking->user_id !== $request->user()->id) {
            abort(403);
        }

        $validated = $request->validate([
            'result' => ['required', 'string', 'in:success,failed,cancelled'],
        ]);

        $outcome = $validated['result'];

        $txResult = DB::transaction(function () use ($payment, $booking, $outcome): array {
            /** @var Booking $lockedBooking */
            $lockedBooking = Booking::query()->lockForUpdate()->findOrFail($booking->id);
            /** @var Payment $lockedPayment */
            $lockedPayment = Payment::query()->lockForUpdate()->findOrFail($payment->id);

            if ($lockedBooking->status === BookingStatus::Paid) {
                return ['state' => 'paid', 'booking' => $lockedBooking];
            }

            // UC-15 alt 6b: Hold expired before payment finished
            if ($lockedBooking->status === BookingStatus::Expired
                || ($lockedBooking->hold_expires_at !== null && $lockedBooking->hold_expires_at->lessThanOrEqualTo(now()))
            ) {
                $lockedBooking->update(['status' => BookingStatus::Expired]);
                $lockedPayment->update([
                    'status' => 'failed',
                    'gateway_response' => [
                        'response_code' => 'EXPIRED',
                        'message' => 'Hết thời gian giữ ghế trước khi hoàn tất thanh toán.',
                        'processed_at' => now()->toIso8601String(),
                    ],
                ]);

                return ['state' => 'expired', 'booking' => $lockedBooking];
            }

            // UC-15 alt 5a: Customer cancelled transaction — seats stay held
            if ($outcome === 'cancelled') {
                $lockedPayment->update([
                    'status' => 'cancelled',
                    'gateway_response' => [
                        'response_code' => '24',
                        'message' => 'Khách hàng hủy giao dịch.',
                        'processed_at' => now()->toIso8601String(),
                    ],
                ]);

                return ['state' => 'cancelled', 'booking' => $lockedBooking];
            }

            // UC-15 alt 6a: Payment failed
            if ($outcome === 'failed') {
                $lockedPayment->update([
                    'status' => 'failed',
                    'gateway_response' => [
                        'response_code' => '99',
                        'message' => 'Thanh toán thất bại hoặc bị từ chối bởi ngân hàng.',
                        'processed_at' => now()->toIso8601String(),
                    ],
                ]);

                return ['state' => 'failed', 'booking' => $lockedBooking];
            }

            // Atomically check & increment promotion usage count
            if ($lockedBooking->promotion_id !== null) {
                $promotion = Promotion::query()->lockForUpdate()->find($lockedBooking->promotion_id);
                $subTotal = $lockedBooking->ticket_amount + $lockedBooking->combo_amount;
                if (BookingController::validatePromotionForOrder($promotion, $subTotal) !== null) {
                    $lockedBooking->update([
                        'promotion_id' => null,
                        'discount_amount' => 0,
                        'total_amount' => $subTotal,
                    ]);
                    $lockedPayment->update([
                        'status' => 'failed',
                        'gateway_response' => [
                            'response_code' => 'PROMO_EXHAUSTED',
                            'message' => 'Mã giảm giá đã hết lượt hoặc hết hạn trước khi xác nhận thanh toán.',
                        ],
                    ]);

                    return ['state' => 'promo_exhausted', 'booking' => $lockedBooking];
                }

                $promotion->increment('used_count');
            }

            $lockedPayment->update([
                'status' => 'success',
                'paid_at' => now(),
                'gateway_response' => [
                    'response_code' => '00',
                    'message' => 'Giao dịch thành công',
                    'method' => $lockedPayment->method->value,
                    'processed_at' => now()->toIso8601String(),
                ],
            ]);

            $lockedBooking->update([
                'status' => BookingStatus::Paid,
                'qr_token' => $lockedBooking->qr_token ?: Str::uuid()->toString(),
                'hold_expires_at' => null,
            ]);

            return ['state' => 'paid', 'booking' => $lockedBooking, 'send_email' => true];
        });

        /** @var Booking $resolvedBooking */
        $resolvedBooking = $txResult['booking'];

        if (! empty($txResult['send_email'])) {
            $resolvedBooking->load([
                'user',
                'showtime.movie',
                'showtime.room.cinema',
                'bookingSeats.seat',
                'bookingCombos.combo',
                'promotion',
                'payment',
            ]);

            try {
                if ($resolvedBooking->user?->email) {
                    Mail::to($resolvedBooking->user->email)
                        ->send(new BookingConfirmationMail($resolvedBooking));
                }
            } catch (Throwable $exception) {
                report($exception);
            }
        }

        return match ($txResult['state']) {
            'paid' => redirect()
                ->route('payment.success', $resolvedBooking)
                ->with('success', 'Thanh toán thành công! Mã vé QR của bạn đã sẵn sàng.'),
            'cancelled' => redirect()
                ->route('bookings.summary', $resolvedBooking)
                ->with('error', 'Bạn đã hủy giao dịch thanh toán. Ghế vẫn được giữ đến khi hết thời gian.'),
            'promo_exhausted' => redirect()
                ->route('bookings.summary', $resolvedBooking)
                ->with('promo_error', 'Mã giảm giá vừa hết lượt sử dụng hoặc hết hạn. Vui lòng kiểm tra lại tổng tiền trước khi thanh toán.'),
            'expired' => redirect()
                ->route('payment.failed', ['booking' => $resolvedBooking, 'reason' => 'expired'])
                ->with('error', 'Đã hết thời gian giữ ghế. Đơn đặt vé đã bị hủy và ghế đã được giải phóng.'),
            default => redirect()
                ->route('payment.failed', ['booking' => $resolvedBooking, 'reason' => 'failed'])
                ->with('error', 'Thanh toán thất bại. Vui lòng thử lại hoặc chọn phương thức khác.'),
        };
    }

    /**
     * UC-15: Trang đặt vé thành công kèm mã QR vé điện tử.
     */
    public function success(Request $request, Booking $booking): View|RedirectResponse
    {
        if ($booking->user_id !== $request->user()->id) {
            abort(403);
        }

        if ($booking->status !== BookingStatus::Paid) {
            return redirect()->route('bookings.summary', $booking);
        }

        $booking->load([
            'showtime.movie',
            'showtime.room.cinema',
            'bookingSeats.seat',
            'bookingCombos.combo',
            'promotion',
            'payment',
        ]);

        return view('payment.success', [
            'booking' => $booking,
        ]);
    }

    /**
     * UC-15: Trang thanh toán thất bại hoặc hết thời gian giữ ghế.
     */
    public function failed(Request $request, Booking $booking): View|RedirectResponse
    {
        if ($booking->user_id !== $request->user()->id) {
            abort(403);
        }

        if ($booking->status === BookingStatus::Paid) {
            return redirect()->route('payment.success', $booking);
        }

        $booking->load(['showtime.movie', 'showtime.room.cinema', 'payment']);

        $isExpired = $booking->status === BookingStatus::Expired
            || $request->query('reason') === 'expired'
            || ($booking->hold_expires_at !== null && $booking->hold_expires_at->lessThanOrEqualTo(now()));

        return view('payment.failed', [
            'booking' => $booking,
            'isExpired' => $isExpired,
            'canRetry' => ! $isExpired && $booking->status === BookingStatus::Pending,
        ]);
    }
}
