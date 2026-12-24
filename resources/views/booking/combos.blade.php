@extends('layouts.app')

@section('title', 'Chọn combo bắp nước — PTFilm')

@section('content')
@php
    $combosData = $combos->map(fn ($combo) => [
        'id' => $combo->id,
        'name' => $combo->name,
        'description' => $combo->description,
        'price' => $combo->price,
        'image_url' => $combo->image_url,
        'qty' => (int) ($selectedCombos[$combo->id] ?? 0),
    ])->values();
@endphp

<div class="max-w-3xl mx-auto px-4 sm:px-6 py-6 sm:py-8"
     x-data="{
        ticketAmount: {{ $booking->ticket_amount }},
        combos: @js($combosData),
        remainingSeconds: {{ $remainingSeconds }},
        maxQty: 10,

        init() {
            const timer = setInterval(() => {
                if (this.remainingSeconds > 0) {
                    this.remainingSeconds--;
                } else {
                    clearInterval(timer);
                    window.location.href = '{{ route('bookings.seat-map', $booking->showtime_id) }}';
                }
            }, 1000);
        },
        get formattedTimer() {
            const m = String(Math.floor(this.remainingSeconds / 60)).padStart(2, '0');
            const s = String(this.remainingSeconds % 60).padStart(2, '0');
            return m + ':' + s;
        },
        get comboTotal() {
            return this.combos.reduce((sum, c) => sum + (c.qty * c.price), 0);
        },
        get subTotal() {
            return this.ticketAmount + this.comboTotal;
        },
        inc(combo) {
            if (combo.qty >= this.maxQty) {
                showToast('Tối đa ' + this.maxQty + ' phần mỗi loại combo.', 'error');
                return;
            }
            combo.qty++;
        },
        dec(combo) {
            if (combo.qty > 0) combo.qty--;
        }
     }">

    <!-- Top Back + Step Dots + Hold Timer -->
    <div class="flex items-center justify-between mb-6 gap-3">
        <a href="{{ route('bookings.seat-map', $booking->showtime_id) }}"
           class="w-10 h-10 rounded-full bg-white/[0.06] border border-white/10 hover:bg-white/12 flex items-center justify-center text-neutral-200 transition">
            <i data-lucide="chevron-left" class="w-5 h-5"></i>
        </a>

        <div class="flex items-center gap-2 text-xs text-neutral-500">
            <span>Suất chiếu</span>
            <span>·</span>
            <span>Ghế</span>
            <span>·</span>
            <span class="text-white font-semibold">Combo</span>
            <span>·</span>
            <span>Thanh toán</span>
        </div>

        <div class="px-3.5 py-1.5 rounded-full bg-amber-500/10 border border-amber-400/30 text-xs font-semibold text-amber-300 tabular-nums shrink-0"
             x-text="'Giữ ghế ' + formattedTimer"></div>
    </div>

    <!-- Booking Mini Summary -->
    <div class="glass-panel rounded-2xl p-4 mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
        <div>
            <div class="text-sm font-bold text-white">{{ $booking->showtime->movie->title }}</div>
            <div class="text-neutral-400 mt-0.5">
                {{ $booking->showtime->room->cinema->name }} · {{ $booking->showtime->room->name }} ·
                {{ $booking->showtime->start_time->format('H:i d/m/Y') }}
            </div>
        </div>
        <div class="sm:text-right">
            <div class="text-neutral-400">Ghế: <span class="text-white font-semibold">{{ $booking->bookingSeats->pluck('seat.seat_code')->implode(', ') }}</span></div>
            <div class="text-white font-bold tabular-nums mt-0.5">{{ number_format($booking->ticket_amount, 0, ',', '.') }}đ</div>
        </div>
    </div>

    <div class="mb-4">
        <h1 class="text-xl font-bold text-white tracking-tight">Combo bắp & nước</h1>
        <p class="text-xs text-neutral-400 mt-1">Tùy chọn thêm bắp nước cho buổi xem phim trọn vẹn hơn (không bắt buộc).</p>
    </div>

    @if ($errors->any())
        <div class="mb-4 rounded-2xl bg-red-500/12 border border-red-500/30 px-4 py-3 text-xs text-red-200">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('bookings.combos.store', $booking) }}" class="space-y-6">
        @csrf

        @if ($combos->isEmpty())
            <div class="glass-panel rounded-2xl p-8 text-center text-xs text-neutral-400">
                Hiện chưa có combo bắp nước nào đang bán. Bạn có thể nhấn <strong class="text-white">Tiếp tục</strong> để sang bước thanh toán.
            </div>
        @else
            <div class="space-y-3">
                <template x-for="combo in combos" :key="combo.id">
                    <div class="glass-panel rounded-2xl p-4 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-4 min-w-0">
                            <template x-if="combo.image_url">
                                <img :src="combo.image_url" :alt="combo.name"
                                     class="w-16 h-16 rounded-xl object-cover shrink-0 bg-white/10">
                            </template>
                            <template x-if="!combo.image_url">
                                <div class="w-16 h-16 rounded-xl bg-amber-500/15 text-amber-300 flex items-center justify-center shrink-0">
                                    <i data-lucide="popcorn" class="w-7 h-7"></i>
                                </div>
                            </template>
                            <div class="min-w-0">
                                <div class="text-sm font-bold text-white" x-text="combo.name"></div>
                                <div class="text-xs text-neutral-400 mt-0.5 line-clamp-2" x-text="combo.description"></div>
                                <div class="text-xs font-bold text-emerald-400 mt-1 tabular-nums" x-text="formatVnd(combo.price)"></div>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            <input type="hidden" :name="'combos[' + combo.id + ']'" :value="combo.qty">
                            <button type="button" @click="dec(combo)"
                                    class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white font-bold flex items-center justify-center cursor-pointer transition">−</button>
                            <span class="w-6 text-center text-sm font-bold text-white tabular-nums" x-text="combo.qty"></span>
                            <button type="button" @click="inc(combo)"
                                    class="w-8 h-8 rounded-full bg-white text-black hover:bg-neutral-200 font-bold flex items-center justify-center cursor-pointer transition">+</button>
                        </div>
                    </div>
                </template>
            </div>
        @endif

        <!-- Bottom Action Bar -->
        <div class="pt-5 border-t border-white/8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="text-xs text-neutral-400">
                    Tiền vé: <span class="text-neutral-200 tabular-nums">{{ number_format($booking->ticket_amount, 0, ',', '.') }}đ</span>
                    · Combo: <span class="text-neutral-200 tabular-nums" x-text="formatVnd(comboTotal)"></span>
                </div>
                <div class="text-2xl font-bold text-white tabular-nums mt-0.5" x-text="formatVnd(subTotal)"></div>
            </div>

            <div class="flex items-center gap-2.5">
                <a href="{{ route('bookings.summary', $booking) }}"
                   class="btn-glass-pill px-5 h-12 text-xs inline-flex items-center justify-center">
                    Bỏ qua
                </a>
                <button type="submit"
                        class="btn-white-pill px-10 h-12 text-sm cursor-pointer inline-flex items-center justify-center gap-2">
                    <span>Tiếp tục</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
