@extends('layouts.app')

@section('title', 'Xác nhận & Thanh toán — PTFilm')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 py-6 sm:py-8"
     x-data="{
        remainingSeconds: {{ $remainingSeconds }},
        paymentMethod: '{{ old('method', $booking->payment?->method?->value ?? $paymentMethods[0]->value) }}',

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

    <!-- Top Back + Step Dots + Hold Timer -->
    <div class="flex items-center justify-between mb-6 gap-3">
        <a href="{{ route('bookings.combos', $booking) }}"
           class="w-10 h-10 rounded-full bg-white/[0.06] border border-white/10 hover:bg-white/12 flex items-center justify-center text-neutral-200 transition">
            <i data-lucide="chevron-left" class="w-5 h-5"></i>
        </a>

        <div class="flex items-center gap-2 text-xs text-neutral-500">
            <span>Suất chiếu</span>
            <span>·</span>
            <span>Ghế</span>
            <span>·</span>
            <span>Combo</span>
            <span>·</span>
            <span class="text-white font-semibold">Thanh toán</span>
        </div>

        <div class="px-3.5 py-1.5 rounded-full bg-amber-500/10 border border-amber-400/30 text-xs font-semibold text-amber-300 tabular-nums shrink-0"
             x-text="'Giữ ghế ' + formattedTimer"></div>
    </div>

    <div class="mb-5">
        <h1 class="text-xl sm:text-2xl font-bold text-white tracking-tight">Tóm tắt đơn & Thanh toán</h1>
        <p class="text-xs text-neutral-400 mt-1">Mã đơn tạm: <span class="text-white font-semibold">{{ $booking->booking_code }}</span></p>
    </div>

    <div class="space-y-5">
        <!-- Order Details Card -->
        <div class="glass-panel rounded-3xl p-5 sm:p-6 space-y-4">
            <div class="flex items-start gap-4 border-b border-white/8 pb-4">
                @if ($booking->showtime->movie->poster_url)
                    <img src="{{ $booking->showtime->movie->poster_url }}" alt="{{ $booking->showtime->movie->title }}"
                         class="w-16 h-24 rounded-xl object-cover shrink-0 bg-white/10">
                @endif
                <div class="min-w-0 space-y-1">
                    <h2 class="text-base font-bold text-white">{{ $booking->showtime->movie->title }}</h2>
                    <div class="text-xs text-neutral-400">{{ $booking->showtime->room->cinema->name }} · {{ $booking->showtime->room->name }}</div>
                    <div class="text-xs text-neutral-300 tabular-nums">
                        {{ $booking->showtime->start_time->format('H:i') }} - {{ $booking->showtime->end_time->format('H:i') }} · {{ $booking->showtime->start_time->format('d/m/Y') }}
                    </div>
                    <div class="inline-block px-2 py-0.5 rounded bg-white/10 text-[11px] font-semibold text-white">
                        {{ $booking->showtime->format?->value ?? $booking->showtime->format }}
                    </div>
                </div>
            </div>

            <div class="space-y-2.5 text-xs sm:text-sm">
                <div class="flex items-center justify-between gap-4">
                    <span class="text-neutral-400">Ghế ({{ $booking->bookingSeats->count() }})</span>
                    <span class="text-white font-semibold text-right">{{ $booking->bookingSeats->pluck('seat.seat_code')->implode(', ') }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-neutral-400">Tiền vé</span>
                    <span class="text-neutral-200 tabular-nums">{{ number_format($booking->ticket_amount, 0, ',', '.') }}đ</span>
                </div>

                @if ($booking->bookingCombos->isNotEmpty())
                    <div class="pt-2 border-t border-white/6 space-y-1.5">
                        @foreach ($booking->bookingCombos as $item)
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-neutral-400">{{ $item->combo->name }} × {{ $item->quantity }}</span>
                                <span class="text-neutral-200 tabular-nums">{{ number_format($item->subtotal, 0, ',', '.') }}đ</span>
                            </div>
                        @endforeach
                    </div>
                @endif

                @if ($booking->discount_amount > 0 && $booking->promotion)
                    <div class="flex items-center justify-between pt-2 border-t border-white/6">
                        <span class="text-emerald-400">Giảm giá ({{ $booking->promotion->code }})</span>
                        <span class="text-emerald-400 font-semibold tabular-nums">-{{ number_format($booking->discount_amount, 0, ',', '.') }}đ</span>
                    </div>
                @endif

                <div class="flex items-center justify-between pt-3 border-t border-white/10">
                    <span class="text-sm font-semibold text-white">Tổng thanh toán</span>
                    <span class="text-xl font-bold text-white tabular-nums">{{ number_format($booking->total_amount, 0, ',', '.') }}đ</span>
                </div>
            </div>
        </div>

        <!-- UC-14: Promotion Code -->
        <div class="glass-panel rounded-3xl p-5 sm:p-6 space-y-3">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-bold text-white flex items-center gap-2">
                    <i data-lucide="ticket-percent" class="w-4 h-4 text-emerald-400"></i>
                    <span>Mã khuyến mãi</span>
                </h2>
                @if ($booking->promotion)
                    <form method="POST" action="{{ route('bookings.promotion.remove', $booking) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs text-red-400 hover:underline cursor-pointer">Gỡ mã</button>
                    </form>
                @endif
            </div>

            <form method="POST" action="{{ route('bookings.promotion.apply', $booking) }}" class="flex gap-2">
                @csrf
                <input type="text"
                       name="code"
                       value="{{ old('code', $booking->promotion?->code) }}"
                       placeholder="Nhập mã giảm giá (ví dụ: PTFILM20)"
                       class="input input-sm flex-1 h-11 bg-[#0d0e10] border-white/10 text-white text-xs uppercase rounded-xl">
                <button type="submit" class="btn-glass-pill px-5 h-11 text-xs font-semibold cursor-pointer shrink-0">
                    Áp dụng
                </button>
            </form>

            @if (session('promo_error'))
                <p class="text-xs text-red-400">{{ session('promo_error') }}</p>
            @elseif ($booking->promotion)
                <p class="text-xs text-emerald-400">
                    Đang áp dụng: <strong>{{ $booking->promotion->code }}</strong> — {{ $booking->promotion->title }}
                    (giảm {{ number_format($booking->discount_amount, 0, ',', '.') }}đ)
                </p>
            @endif

            @if ($availablePromotions->isNotEmpty() && ! $booking->promotion)
                <div class="flex flex-wrap gap-2 pt-1">
                    @foreach ($availablePromotions as $promo)
                        <form method="POST" action="{{ route('bookings.promotion.apply', $booking) }}">
                            @csrf
                            <input type="hidden" name="code" value="{{ $promo->code }}">
                            <button type="submit"
                                    class="px-3 py-1.5 rounded-full bg-white/[0.06] hover:bg-white/14 border border-dashed border-white/20 text-[11px] text-neutral-300 cursor-pointer transition">
                                <span class="font-bold text-emerald-400">{{ $promo->code }}</span>
                                <span class="text-neutral-500 mx-1">·</span>
                                <span>Đơn từ {{ number_format($promo->min_order_amount, 0, ',', '.') }}đ</span>
                            </button>
                        </form>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- UC-15: Payment Method Selection -->
        <form method="POST" action="{{ route('payment.pay', $booking) }}" class="space-y-5">
            @csrf
            <div class="glass-panel rounded-3xl p-5 sm:p-6 space-y-3">
                <h2 class="text-sm font-bold text-white flex items-center gap-2">
                    <i data-lucide="wallet" class="w-4 h-4 text-[#2496ff]"></i>
                    <span>Phương thức thanh toán</span>
                </h2>

                @error('method')
                    <p class="text-xs text-red-400">{{ $message }}</p>
                @enderror

                <div class="space-y-2.5">
                    @foreach ($paymentMethods as $pm)
                        @php
                            $desc = match ($pm->value) {
                                'vnpay' => 'Thẻ ATM nội địa / Visa / Mastercard / QR VNPay',
                                'momo' => 'Thanh toán nhanh bằng ví điện tử MoMo',
                                'zalopay' => 'Thanh toán qua ví điện tử ZaloPay',
                                'cash' => 'Xác nhận giữ vé và thanh toán trực tiếp tại quầy',
                            };
                        @endphp
                        <label class="w-full p-4 rounded-2xl flex items-center justify-between gap-3 transition cursor-pointer"
                               :class="paymentMethod === '{{ $pm->value }}' ? 'ring-1 ring-white bg-white/12' : 'bg-white/[0.04] border border-white/8 hover:bg-white/[0.08]'">
                            <div class="flex items-center gap-3">
                                <input type="radio" name="method" value="{{ $pm->value }}"
                                       x-model="paymentMethod"
                                       class="sr-only">
                                <div>
                                    <div class="text-sm font-semibold text-white">{{ $pm->label() }}</div>
                                    <div class="text-xs text-neutral-400 mt-0.5">{{ $desc }}</div>
                                </div>
                            </div>
                            <span class="w-4 h-4 rounded-full border-2 flex items-center justify-center shrink-0"
                                  :class="paymentMethod === '{{ $pm->value }}' ? 'border-white' : 'border-neutral-600'">
                                <span x-show="paymentMethod === '{{ $pm->value }}'" class="w-2 h-2 rounded-full bg-white"></span>
                            </span>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Sticky CTA -->
            <div class="pt-4 border-t border-white/8 flex items-center justify-between gap-4">
                <div>
                    <div class="text-xs text-neutral-400">Tổng thanh toán</div>
                    <div class="text-2xl font-bold text-white tabular-nums">{{ number_format($booking->total_amount, 0, ',', '.') }}đ</div>
                </div>
                <button type="submit" class="btn-white-pill px-10 h-12 text-sm cursor-pointer inline-flex items-center gap-2">
                    <span>Thanh toán</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
