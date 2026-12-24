@extends('layouts.app')

@section('title', 'Đặt vé thành công — '.$booking->booking_code.' | PTFilm')

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/qrcode-generator@1.4.4/qrcode.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const container = document.getElementById('ticket-qr');
        if (!container || typeof window.qrcode !== 'function') return;
        const token = @js($booking->qr_token ?? $booking->booking_code);
        const qr = window.qrcode(0, 'M');
        qr.addData(token);
        qr.make();
        container.innerHTML = qr.createSvgTag({ scalable: true, margin: 2 });
        const svg = container.querySelector('svg');
        if (svg) {
            svg.setAttribute('class', 'w-40 h-40');
        }
    });
</script>
@endpush

@section('content')
<div class="max-w-md mx-auto px-4 py-8 sm:py-12">
    <div class="glass-panel rounded-3xl p-6 sm:p-7 space-y-6">
        <div class="text-center space-y-2">
            <div class="w-12 h-12 rounded-full bg-[#a3e635] text-black flex items-center justify-center mx-auto">
                <i data-lucide="check" class="w-6 h-6"></i>
            </div>
            <h1 class="text-xl font-bold text-white">Đặt vé thành công!</h1>
            <p class="text-xs text-neutral-400">
                Xuất trình mã QR bên dưới tại quầy soát vé. Hóa đơn cũng đã được gửi tới email
                <span class="text-neutral-200">{{ auth()->user()?->email }}</span>.
            </p>
        </div>

        <!-- QR Code -->
        <div class="flex flex-col items-center gap-2">
            <div id="ticket-qr" class="p-3.5 bg-white rounded-2xl shadow-lg flex items-center justify-center min-w-[168px] min-h-[168px]">
                <span class="text-[11px] font-mono text-black break-all text-center max-w-[140px]">{{ $booking->qr_token }}</span>
            </div>
            <div class="text-[11px] font-mono text-neutral-500 break-all text-center max-w-xs">
                {{ $booking->qr_token }}
            </div>
        </div>

        <!-- Ticket Info -->
        <div class="space-y-2.5 text-xs pt-4 border-t border-dashed border-white/15">
            <div class="flex justify-between gap-3">
                <span class="text-neutral-500">Mã đặt vé</span>
                <span class="font-bold text-[#a3e635]">{{ $booking->booking_code }}</span>
            </div>
            <div class="flex justify-between gap-3">
                <span class="text-neutral-500">Phim</span>
                <span class="font-semibold text-white text-right">{{ $booking->showtime->movie->title }}</span>
            </div>
            <div class="flex justify-between gap-3">
                <span class="text-neutral-500">Rạp / Phòng</span>
                <span class="text-neutral-200 text-right">{{ $booking->showtime->room->cinema->name }} · {{ $booking->showtime->room->name }}</span>
            </div>
            <div class="flex justify-between gap-3">
                <span class="text-neutral-500">Suất chiếu</span>
                <span class="text-neutral-200 tabular-nums">{{ $booking->showtime->start_time->format('H:i') }} · {{ $booking->showtime->start_time->format('d/m/Y') }}</span>
            </div>
            <div class="flex justify-between gap-3">
                <span class="text-neutral-500">Ghế</span>
                <span class="font-semibold text-white text-right">{{ $booking->bookingSeats->pluck('seat.seat_code')->implode(', ') }}</span>
            </div>

            @if ($booking->bookingCombos->isNotEmpty())
                <div class="flex justify-between gap-3">
                    <span class="text-neutral-500">Combo</span>
                    <span class="text-neutral-200 text-right">
                        {{ $booking->bookingCombos->map(fn ($c) => $c->combo->name.' ×'.$c->quantity)->implode(', ') }}
                    </span>
                </div>
            @endif

            @if ($booking->payment)
                <div class="flex justify-between gap-3">
                    <span class="text-neutral-500">Thanh toán</span>
                    <span class="text-neutral-200">{{ $booking->payment->method->label() }} ({{ $booking->payment->transaction_code }})</span>
                </div>
            @endif

            @if ($booking->discount_amount > 0 && $booking->promotion)
                <div class="flex justify-between gap-3">
                    <span class="text-neutral-500">Giảm giá ({{ $booking->promotion->code }})</span>
                    <span class="text-emerald-400 font-semibold tabular-nums">-{{ number_format($booking->discount_amount, 0, ',', '.') }}đ</span>
                </div>
            @endif

            <div class="flex justify-between gap-3 pt-2.5 border-t border-white/10">
                <span class="text-neutral-400 font-medium">Tổng đã thanh toán</span>
                <span class="text-sm font-bold text-white tabular-nums">{{ number_format($booking->total_amount, 0, ',', '.') }}đ</span>
            </div>
        </div>

        <div class="flex gap-2.5 pt-1">
            @if (Route::has('bookings.index'))
                <a href="{{ route('bookings.index') }}" class="btn-white-pill flex-1 h-11 inline-flex items-center justify-center text-xs">
                    Vé của tôi
                </a>
            @endif
            <a href="{{ route('home') }}" class="btn-glass-pill flex-1 h-11 inline-flex items-center justify-center text-xs">
                Trang chủ
            </a>
        </div>
    </div>
</div>
@endsection
