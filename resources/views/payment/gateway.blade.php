@extends('layouts.app')

@section('title', 'Cổng thanh toán — '.$payment->method->label().' | PTFilm')

@section('content')
<div class="max-w-md mx-auto px-4 py-8 sm:py-12"
     x-data="{
        remainingSeconds: {{ $remainingSeconds }},
        init() {
            const timer = setInterval(() => {
                if (this.remainingSeconds > 0) {
                    this.remainingSeconds--;
                } else {
                    clearInterval(timer);
                    window.location.href = '{{ route('payment.failed', ['booking' => $booking, 'reason' => 'expired']) }}';
                }
            }, 1000);
        },
        get formattedTimer() {
            const m = String(Math.floor(this.remainingSeconds / 60)).padStart(2, '0');
            const s = String(this.remainingSeconds % 60).padStart(2, '0');
            return m + ':' + s;
        }
     }">

    <div class="glass-panel rounded-3xl p-6 sm:p-7 space-y-6">
        <div class="flex items-center justify-between gap-3">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-xs font-semibold text-white">
                <i data-lucide="shield-check" class="w-3.5 h-3.5 text-emerald-400"></i>
                <span>{{ $payment->method->label() }}</span>
            </div>
            <div class="px-3 py-1 rounded-full bg-amber-500/12 border border-amber-400/30 text-xs font-semibold text-amber-300 tabular-nums"
                 x-text="formattedTimer"></div>
        </div>

        <div class="text-center space-y-1">
            <p class="text-xs text-neutral-400">Cổng thanh toán mô phỏng</p>
            <div class="text-3xl font-bold text-white tabular-nums">{{ number_format($payment->amount, 0, ',', '.') }}đ</div>
            <p class="text-xs text-neutral-500">Mã giao dịch: <span class="text-neutral-300 font-medium">{{ $payment->transaction_code }}</span></p>
        </div>

        <div class="rounded-2xl bg-[#0d0e10] border border-white/8 p-4 space-y-2 text-xs">
            <div class="flex justify-between gap-2">
                <span class="text-neutral-500">Mã đặt vé</span>
                <span class="text-white font-semibold">{{ $booking->booking_code }}</span>
            </div>
            <div class="flex justify-between gap-2">
                <span class="text-neutral-500">Phim</span>
                <span class="text-white font-medium text-right">{{ $booking->showtime->movie->title }}</span>
            </div>
            <div class="flex justify-between gap-2">
                <span class="text-neutral-500">Suất chiếu</span>
                <span class="text-neutral-200 tabular-nums">{{ $booking->showtime->start_time->format('H:i d/m/Y') }}</span>
            </div>
            <div class="flex justify-between gap-2">
                <span class="text-neutral-500">Ghế</span>
                <span class="text-neutral-200 font-medium">{{ $booking->bookingSeats->pluck('seat.seat_code')->implode(', ') }}</span>
            </div>
        </div>

        <div class="space-y-2.5">
            <form method="POST" action="{{ route('payment.callback', $payment) }}">
                @csrf
                <input type="hidden" name="result" value="success">
                <button type="submit" class="btn-white-pill w-full h-12 text-sm cursor-pointer inline-flex items-center justify-center gap-2">
                    <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                    <span>Xác nhận thanh toán thành công</span>
                </button>
            </form>

            <form method="POST" action="{{ route('payment.callback', $payment) }}">
                @csrf
                <input type="hidden" name="result" value="cancelled">
                <button type="submit" class="btn-glass-pill w-full h-11 text-xs cursor-pointer">
                    Hủy giao dịch & quay lại đơn hàng
                </button>
            </form>

            <form method="POST" action="{{ route('payment.callback', $payment) }}">
                @csrf
                <input type="hidden" name="result" value="failed">
                <button type="submit" class="w-full h-10 rounded-full border border-red-500/30 bg-red-500/10 hover:bg-red-500/20 text-red-300 text-xs font-medium transition cursor-pointer">
                    Mô phỏng thanh toán thất bại
                </button>
            </form>
        </div>

        <p class="text-[11px] text-center text-neutral-500">
            Môi trường đồ án sử dụng cổng thanh toán mô phỏng để kiểm thử luồng thành công, hủy và thất bại.
        </p>
    </div>
</div>
@endsection
