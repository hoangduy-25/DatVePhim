@extends('layouts.app')

@section('title', ($isExpired ? 'Hết thời gian giữ ghế' : 'Thanh toán thất bại').' — PTFilm')

@section('content')
<div class="max-w-md mx-auto px-4 py-12">
    <div class="glass-panel rounded-3xl p-6 sm:p-8 text-center space-y-5">
        <div class="w-12 h-12 rounded-full bg-red-500/15 border border-red-500/30 text-red-400 flex items-center justify-center mx-auto">
            <i data-lucide="{{ $isExpired ? 'clock-alert' : 'x-circle' }}" class="w-6 h-6"></i>
        </div>

        <div class="space-y-1.5">
            <h1 class="text-xl font-bold text-white">
                {{ $isExpired ? 'Hết thời gian giữ ghế' : 'Thanh toán thất bại' }}
            </h1>
            <p class="text-xs text-neutral-400 leading-relaxed">
                @if ($isExpired)
                    Đơn đặt vé <strong class="text-white">{{ $booking->booking_code }}</strong> đã quá thời gian giữ ghế nên hệ thống đã tự động hủy đơn và giải phóng ghế.
                @else
                    Giao dịch cho đơn <strong class="text-white">{{ $booking->booking_code }}</strong> chưa hoàn tất. Bạn có thể thử thanh toán lại trong thời gian ghế vẫn đang được giữ.
                @endif
            </p>
        </div>

        @if ($booking->showtime)
            <div class="rounded-2xl bg-[#0d0e10] border border-white/8 p-4 text-left space-y-1.5 text-xs">
                <div class="font-semibold text-white">{{ $booking->showtime->movie->title }}</div>
                <div class="text-neutral-400">
                    {{ $booking->showtime->room->cinema->name }} · {{ $booking->showtime->start_time->format('H:i d/m/Y') }}
                </div>
                <div class="text-neutral-300 font-semibold tabular-nums">
                    Tổng tiền: {{ number_format($booking->total_amount, 0, ',', '.') }}đ
                </div>
            </div>
        @endif

        <div class="flex flex-col sm:flex-row gap-2.5 pt-1">
            @if ($canRetry)
                <a href="{{ route('bookings.summary', $booking) }}"
                   class="btn-white-pill flex-1 h-11 inline-flex items-center justify-center text-xs">
                    Thử thanh toán lại
                </a>
            @else
                <a href="{{ route('bookings.seat-map', $booking->showtime_id) }}"
                   class="btn-white-pill flex-1 h-11 inline-flex items-center justify-center text-xs">
                    Chọn lại ghế
                </a>
            @endif

            <a href="{{ route('home') }}"
               class="btn-glass-pill flex-1 h-11 inline-flex items-center justify-center text-xs">
                Về trang chủ
            </a>
        </div>
    </div>
</div>
@endsection
