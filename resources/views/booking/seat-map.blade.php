@extends('layouts.app')

@section('title', 'Chọn ghế — '.$showtime->movie->title.' | PTFilm')

@push('styles')
<style>
    .cinema-screen-arc {
        height: 30px;
        border-top: 3px solid rgba(56, 189, 248, 0.85);
        border-radius: 50% 50% 0 0 / 100% 100% 0 0;
        background: linear-gradient(180deg, rgba(56, 189, 248, 0.18) 0%, rgba(56, 189, 248, 0) 100%);
    }
</style>
@endpush

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 py-6 sm:py-8"
     x-data="{
        seatRows: @js($seatRows),
        prices: @js($prices),
        maxSeats: {{ $maxSeats }},
        selectedIds: @js($selectedSeatIds).map(Number),
        remainingSeconds: {{ $remainingSeconds }},
        timerInterval: null,

        init() {
            if (this.remainingSeconds > 0) {
                this.timerInterval = setInterval(() => {
                    if (this.remainingSeconds > 0) {
                        this.remainingSeconds--;
                    } else {
                        clearInterval(this.timerInterval);
                        showToast('Đã hết thời gian giữ ghế cũ, vui lòng chọn lại.', 'error');
                    }
                }, 1000);
            }
        },
        get formattedTimer() {
            const m = String(Math.floor(this.remainingSeconds / 60)).padStart(2, '0');
            const s = String(this.remainingSeconds % 60).padStart(2, '0');
            return m + ':' + s;
        },
        get flatSeats() {
            return this.seatRows.flatMap(r => r.seats);
        },
        get selectedSeats() {
            return this.flatSeats.filter(s => this.selectedIds.includes(s.id));
        },
        get availableCount() {
            return this.flatSeats.filter(s => s.status === 'available').length;
        },
        isSelected(id) {
            return this.selectedIds.includes(id);
        },
        get totalAmount() {
            const handledPairs = new Set();
            let total = 0;
            for (const seat of this.selectedSeats) {
                if (seat.seat_type === 'couple' && seat.pair_code) {
                    if (handledPairs.has(seat.pair_code)) continue;
                    handledPairs.add(seat.pair_code);
                    total += Number(this.prices.couple || seat.price || 0);
                } else {
                    total += Number(this.prices[seat.seat_type] || seat.price || 0);
                }
            }
            return total;
        },
        toggleSeat(seat) {
            if (seat.status === 'broken') {
                showToast('Ghế ' + seat.seat_code + ' đang hỏng / bảo trì, không thể chọn.', 'error');
                return;
            }
            if (seat.status === 'booked') {
                showToast('Ghế ' + seat.seat_code + ' đã có người đặt.', 'error');
                return;
            }
            if (seat.status === 'holding') {
                showToast('Ghế ' + seat.seat_code + ' đang được khách hàng khác giữ.', 'error');
                return;
            }

            let targetSeats = [seat];
            if (seat.seat_type === 'couple' && seat.pair_code) {
                const pair = this.flatSeats.filter(s => s.pair_code === seat.pair_code);
                if (pair.some(s => s.status !== 'available')) {
                    showToast('Cặp ghế đôi ' + seat.pair_code + ' không khả dụng.', 'error');
                    return;
                }
                targetSeats = pair;
            }

            const alreadySelected = targetSeats.every(s => this.isSelected(s.id));
            if (alreadySelected) {
                const removeIds = targetSeats.map(s => s.id);
                this.selectedIds = this.selectedIds.filter(id => !removeIds.includes(id));
                return;
            }

            const toAdd = targetSeats.filter(s => !this.isSelected(s.id)).map(s => s.id);
            if (this.selectedIds.length + toAdd.length > this.maxSeats) {
                showToast('Mỗi lần đặt chỉ được chọn tối đa ' + this.maxSeats + ' ghế.', 'error');
                return;
            }

            this.selectedIds = [...this.selectedIds, ...toAdd];
        },
        seatClass(seat) {
            if (seat.status === 'broken') {
                return 'bg-red-500/15 border border-red-500/40 text-red-400 cursor-not-allowed line-through';
            }
            if (seat.status === 'booked') {
                return 'bg-[#27292e] text-white/25 cursor-not-allowed';
            }
            if (seat.status === 'holding') {
                return 'bg-violet-500/25 border border-violet-400/50 text-violet-200 cursor-not-allowed';
            }
            if (this.isSelected(seat.id)) {
                return 'bg-[#a3e635] text-black shadow-sm ring-1 ring-lime-200 cursor-pointer';
            }
            if (seat.seat_type === 'vip') {
                return 'bg-amber-500/85 hover:bg-amber-400 text-black cursor-pointer';
            }
            if (seat.seat_type === 'couple') {
                return 'bg-rose-500/85 hover:bg-rose-400 text-white cursor-pointer';
            }
            return 'bg-[#2496ff] hover:bg-[#45a8ff] text-black/85 cursor-pointer';
        },
        submitSeats(e) {
            if (this.selectedIds.length === 0) {
                e.preventDefault();
                showToast('Vui lòng chọn ít nhất một ghế.', 'error');
            }
        }
     }">

    <!-- Top Back + Step Dots + Hold Timer -->
    <div class="flex items-center justify-between mb-6 gap-3">
        <a href="{{ route('bookings.create', ['movie_id' => $showtime->movie_id, 'date' => $showtime->start_time->toDateString()]) }}"
           class="w-10 h-10 rounded-full bg-white/[0.06] border border-white/10 hover:bg-white/12 flex items-center justify-center text-neutral-200 transition">
            <i data-lucide="chevron-left" class="w-5 h-5"></i>
        </a>

        <div class="flex items-center gap-2 text-xs text-neutral-500">
            <span>Suất chiếu</span>
            <span>·</span>
            <span class="text-white font-semibold">Ghế</span>
            <span>·</span>
            <span>Combo</span>
            <span>·</span>
            <span>Thanh toán</span>
        </div>

        <div class="px-3.5 py-1.5 rounded-full bg-white/[0.06] border border-white/10 text-xs font-medium tabular-nums shrink-0"
             :class="remainingSeconds > 0 ? 'text-amber-300 border-amber-400/30' : 'text-neutral-300'">
            <span x-show="remainingSeconds > 0" x-text="'Giữ ghế ' + formattedTimer"></span>
            <span x-show="remainingSeconds === 0">Giữ tối đa {{ $holdMinutes }} phút</span>
        </div>
    </div>

    <!-- Movie & Showtime Header -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-7">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-white tracking-tight">{{ $showtime->movie->title }}</h1>
            <div class="flex flex-wrap items-center gap-2 text-xs text-neutral-400 mt-1.5">
                <span class="inline-flex items-center gap-1">
                    <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                    {{ $showtime->room->cinema->name }} · {{ $showtime->room->name }}
                </span>
                <span>•</span>
                <span class="inline-flex items-center gap-1 tabular-nums">
                    <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                    {{ $showtime->start_time->format('H:i') }} - {{ $showtime->end_time->format('H:i') }}, {{ $showtime->start_time->format('d/m/Y') }}
                </span>
                <span>•</span>
                <span>{{ $showtime->format?->value ?? $showtime->format }}</span>
            </div>
        </div>

        @if (! $roomNotReady)
            <div class="text-xs text-neutral-400 shrink-0">
                Còn <span class="text-white font-semibold tabular-nums" x-text="availableCount"></span> ghế trống
            </div>
        @endif
    </div>

    @if ($errors->any())
        <div class="mb-5 rounded-2xl bg-red-500/12 border border-red-500/30 px-4 py-3 text-xs text-red-200">
            {{ $errors->first() }}
        </div>
    @endif

    @if ($roomNotReady)
        <!-- UC-11 alt 1a: Phòng chiếu chưa có sơ đồ ghế -->
        <div class="glass-panel rounded-3xl p-10 text-center space-y-3">
            <div class="w-12 h-12 rounded-2xl bg-amber-500/15 text-amber-300 flex items-center justify-center mx-auto">
                <i data-lucide="layout-grid" class="w-6 h-6"></i>
            </div>
            <h2 class="text-base font-bold text-white">Phòng chiếu chưa sẵn sàng</h2>
            <p class="text-xs text-neutral-400">Phòng chiếu này chưa được thiết lập sơ đồ ghế. Vui lòng chọn suất chiếu khác.</p>
            <div class="pt-2">
                <a href="{{ route('bookings.create', ['movie_id' => $showtime->movie_id]) }}"
                   class="btn-white-pill px-6 h-10 inline-flex items-center text-xs">
                    Chọn suất chiếu khác
                </a>
            </div>
        </div>
    @else
        <!-- Screen Arc -->
        <div class="max-w-lg mx-auto px-6 pt-1 mb-6 text-center">
            <div class="cinema-screen-arc"></div>
            <div class="text-[10px] tracking-[0.25em] uppercase text-sky-300/70 -mt-3">Màn hình</div>
        </div>

        <!-- Seat Grid -->
        <div class="overflow-x-auto no-scrollbar pb-3">
            <div class="min-w-[440px] flex flex-col items-center space-y-2">
                <template x-for="rowObj in seatRows" :key="rowObj.row">
                    <div class="flex items-center gap-2">
                        <span class="w-5 text-[11px] font-semibold text-neutral-500 text-center" x-text="rowObj.row"></span>

                        <div class="flex items-center gap-1.5">
                            <template x-for="seat in rowObj.seats" :key="seat.id">
                                <button type="button"
                                        @click="toggleSeat(seat)"
                                        :aria-disabled="seat.status !== 'available'"
                                        :class="[seatClass(seat), seat.seat_type === 'couple' ? 'w-11 sm:w-12' : 'w-8 sm:w-9']"
                                        class="h-8 sm:h-9 rounded-[7px] text-[10px] font-bold transition flex items-center justify-center relative"
                                        :title="seat.seat_code + ' · ' + (seat.seat_type === 'vip' ? 'VIP' : (seat.seat_type === 'couple' ? 'Ghế đôi (' + (seat.pair_code || '') + ')' : 'Ghế thường')) + ' · ' + formatVnd(seat.price)">
                                    <span x-show="seat.status === 'broken'" class="text-[11px]">✕</span>
                                    <span x-show="seat.status !== 'broken'" x-text="seat.seat_code"></span>
                                </button>
                            </template>
                        </div>

                        <span class="w-5 text-[11px] font-semibold text-neutral-500 text-center" x-text="rowObj.row"></span>
                    </div>
                </template>
            </div>
        </div>

        <!-- Legend -->
        <div class="flex flex-wrap items-center justify-center gap-x-5 gap-y-2.5 text-xs text-neutral-400 pt-4">
            <span class="flex items-center gap-1.5"><span class="w-3.5 h-3.5 rounded-[4px] bg-[#2496ff]"></span> Thường</span>
            <span class="flex items-center gap-1.5"><span class="w-3.5 h-3.5 rounded-[4px] bg-amber-500/85"></span> VIP</span>
            <span class="flex items-center gap-1.5"><span class="w-3.5 h-3.5 rounded-[4px] bg-rose-500/85"></span> Ghế đôi</span>
            <span class="flex items-center gap-1.5"><span class="w-3.5 h-3.5 rounded-[4px] bg-[#a3e635]"></span> Đang chọn</span>
            <span class="flex items-center gap-1.5"><span class="w-3.5 h-3.5 rounded-[4px] bg-violet-500/40 border border-violet-400/50"></span> Đang giữ</span>
            <span class="flex items-center gap-1.5"><span class="w-3.5 h-3.5 rounded-[4px] bg-[#27292e]"></span> Đã đặt</span>
            <span class="flex items-center gap-1.5"><span class="w-3.5 h-3.5 rounded-[4px] bg-red-500/20 border border-red-500/40"></span> Ghế hỏng</span>
        </div>

        <!-- Ticket Price Table -->
        <div class="mt-6 grid grid-cols-3 gap-2.5 text-center">
            <div class="glass-panel rounded-2xl p-3">
                <div class="text-[11px] text-neutral-400">Ghế thường</div>
                <div class="text-xs sm:text-sm font-bold text-[#2496ff] mt-0.5 tabular-nums">{{ number_format($prices['standard'], 0, ',', '.') }}đ</div>
            </div>
            <div class="glass-panel rounded-2xl p-3">
                <div class="text-[11px] text-neutral-400">Ghế VIP</div>
                <div class="text-xs sm:text-sm font-bold text-amber-400 mt-0.5 tabular-nums">{{ number_format($prices['vip'], 0, ',', '.') }}đ</div>
            </div>
            <div class="glass-panel rounded-2xl p-3">
                <div class="text-[11px] text-neutral-400">Ghế đôi (1 cặp)</div>
                <div class="text-xs sm:text-sm font-bold text-rose-400 mt-0.5 tabular-nums">{{ number_format($prices['couple'], 0, ',', '.') }}đ</div>
            </div>
        </div>

        <!-- Form Hold Seats -->
        <form method="POST" action="{{ route('bookings.hold-seats', $showtime) }}" @submit="submitSeats" class="mt-7 pt-5 border-t border-white/8">
            @csrf
            <template x-for="id in selectedIds" :key="id">
                <input type="hidden" name="seat_ids[]" :value="id">
            </template>

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="space-y-1">
                    <div class="text-xs text-neutral-400">
                        Ghế đã chọn:
                        <span class="text-white font-semibold"
                              x-text="selectedSeats.length > 0 ? selectedSeats.map(s => s.seat_code).join(', ') : 'Chưa chọn ghế nào'"></span>
                    </div>
                    <div class="text-2xl font-bold text-white tabular-nums" x-text="formatVnd(totalAmount)"></div>
                    <div class="text-[11px] text-neutral-500">Tối đa {{ $maxSeats }} ghế / đơn · Ghế được giữ {{ $holdMinutes }} phút sau khi nhấn Tiếp tục</div>
                </div>

                <button type="submit"
                        class="btn-white-pill px-10 h-12 text-sm cursor-pointer shrink-0 inline-flex items-center justify-center gap-2">
                    <span>Tiếp tục</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>
            </div>
        </form>
    @endif
</div>
@endsection
