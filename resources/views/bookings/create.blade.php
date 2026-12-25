@extends('layouts.app')

@section('title', 'Chọn ghế — PTFilm')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 py-6"
     x-data="{
        step: 1,
        holdSeconds: 600,
        prices: @js($showtime['prices']),
        seatRows: @js($seatMap),
        combos: @js($combos).map(c => ({ ...c, qty: 0 })),
        promotions: @js($promotions),
        selectedSeats: [],
        promoCode: '',
        appliedPromo: null,
        promoMessage: '',
        promoError: false,
        paymentMethod: 'qr_bank',
        bookingCode: 'PTF-261210-' + Math.floor(1000 + Math.random() * 9000),

        init() {
            setInterval(() => {
                if (this.step < 4 && this.holdSeconds > 0) this.holdSeconds--;
            }, 1000);
        },
        get formattedTimer() {
            const m = String(Math.floor(this.holdSeconds / 60)).padStart(2, '0');
            const s = String(this.holdSeconds % 60).padStart(2, '0');
            return m + ':' + s;
        },
        get availableCount() {
            let count = 0;
            this.seatRows.forEach(r => r.seats.forEach(s => { if (s.status === 'available') count++; }));
            return count - this.selectedSeats.length;
        },
        toggleSeat(seat) {
            if (seat.status !== 'available') return;
            const idx = this.selectedSeats.findIndex(s => s.code === seat.code);
            if (idx !== -1) {
                this.selectedSeats.splice(idx, 1);
            } else {
                if (this.selectedSeats.length >= 8) {
                    showToast('Tối đa 8 ghế mỗi lần đặt', 'error');
                    return;
                }
                this.selectedSeats.push({
                    code: seat.code,
                    seat_type: seat.seat_type,
                    price: this.prices[seat.seat_type]
                });
            }
        },
        isSelected(code) {
            return this.selectedSeats.some(s => s.code === code);
        },
        get seatTotal() {
            return this.selectedSeats.reduce((sum, s) => sum + s.price, 0);
        },
        get comboTotal() {
            return this.combos.reduce((sum, c) => sum + (c.qty * c.price), 0);
        },
        get subTotal() {
            return this.seatTotal + this.comboTotal;
        },
        get discountAmount() {
            if (!this.appliedPromo || this.subTotal < this.appliedPromo.min_order_amount) return 0;
            if (this.appliedPromo.discount_type === 'percent') {
                return Math.round(this.subTotal * this.appliedPromo.discount_value / 100);
            }
            return Math.min(this.appliedPromo.discount_value, this.subTotal);
        },
        get finalAmount() {
            return Math.max(0, this.subTotal - this.discountAmount);
        },
        applyPromo() {
            const code = this.promoCode.trim().toUpperCase();
            if (!code) return;
            const found = this.promotions.find(p => p.code === code);
            if (!found) {
                this.appliedPromo = null;
                this.promoError = true;
                this.promoMessage = 'Mã không tồn tại hoặc đã hết hạn.';
                return;
            }
            if (this.subTotal < found.min_order_amount) {
                this.appliedPromo = null;
                this.promoError = true;
                this.promoMessage = 'Đơn tối thiểu ' + formatVnd(found.min_order_amount) + '.';
                return;
            }
            this.appliedPromo = found;
            this.promoError = false;
            this.promoMessage = 'Đã áp dụng: ' + found.name;
            showToast('Áp dụng mã ' + found.code, 'success');
        },
        goStep(next) {
            if (next > 1 && this.selectedSeats.length === 0) {
                showToast('Vui lòng chọn ít nhất 1 ghế', 'error');
                return;
            }
            this.step = next;
            window.scrollTo({ top: 0, behavior: 'smooth' });
        },
        confirmPayment() {
            this.step = 4;
            showToast('Đặt vé thành công', 'success');
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
     }">

    <!-- Top Back + Hold Timer -->
    <div x-show="step < 4" class="flex items-center justify-between mb-6">
        <button @click="step > 1 ? goStep(step - 1) : window.history.back()"
                class="w-10 h-10 rounded-full bg-white/[0.06] border border-white/10 hover:bg-[#23252a] flex items-center justify-center text-neutral-200 transition cursor-pointer">
            <i data-lucide="chevron-left" class="w-5 h-5"></i>
        </button>

        <!-- Minimal Step Dots -->
        <div class="flex items-center gap-2 text-xs text-neutral-500">
            <span :class="step === 1 ? 'text-white font-semibold' : ''">Ghế</span>
            <span>·</span>
            <span :class="step === 2 ? 'text-white font-semibold' : ''">Combo</span>
            <span>·</span>
            <span :class="step === 3 ? 'text-white font-semibold' : ''">Thanh toán</span>
        </div>

        <div class="px-3.5 py-1.5 rounded-full bg-white/[0.06] border border-white/10 text-xs font-medium text-neutral-300 tabular-nums" x-text="formattedTimer"></div>
    </div>

    <!-- Movie Header Row -->
    <div x-show="step < 4" class="flex items-end justify-between gap-4 mb-8">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-white tracking-tight">{{ $showtime['movie_title'] }}</h1>
            <div class="flex items-center gap-2 text-xs text-neutral-500 mt-1">
                <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                <span>{{ $showtime['duration_minutes'] ?? 120 }} phút</span>
                <span>|</span>
                <span>{{ $showtime['age_rating'] }}</span>
            </div>
        </div>
        <div x-show="step === 1" class="text-xs text-neutral-400">
            Còn <span class="text-white font-medium" x-text="availableCount"></span> ghế trống
        </div>
    </div>

    <!-- STEP 1: Seat Selection (Matches Reference Screen 3) -->
    <div x-show="step === 1" class="space-y-8">
        <!-- Seat Grid -->
        <div class="overflow-x-auto no-scrollbar pb-2">
            <div class="min-w-[460px] flex flex-col items-center space-y-2">
                <template x-for="rowObj in seatRows" :key="rowObj.row">
                    <div class="flex items-center gap-1.5">
                        <template x-for="(seat, sIdx) in rowObj.seats" :key="seat.code">
                            <div class="flex items-center">
                                <!-- Left / Right Aisle Spacing for 12-seat rows -->
                                <div x-show="rowObj.seats.length === 12 && (sIdx === 2 || sIdx === 10)" class="w-3 sm:w-4"></div>

                                <button type="button"
                                        @click="toggleSeat(seat)"
                                        :disabled="seat.status !== 'available'"
                                        class="h-7 sm:h-8 rounded-[6px] text-[10px] font-bold transition flex items-center justify-center"
                                        :class="[
                                            seat.seat_type === 'couple' ? 'w-14 sm:w-16' : 'w-7 sm:w-8',
                                            seat.status !== 'available' ? 'bg-[#27292e] text-transparent cursor-not-allowed' :
                                            isSelected(seat.code) ? 'bg-[#a3e635] text-black shadow-sm cursor-pointer' :
                                            'bg-[#2496ff] hover:bg-[#40a5ff] text-black/80 cursor-pointer'
                                        ]"
                                        :title="seat.code + ' · ' + (seat.seat_type === 'vip' ? 'VIP' : (seat.seat_type === 'couple' ? 'Ghế đôi' : 'Thường'))"
                                        x-text="seat.status === 'available' ? seat.code : ''">
                                </button>
                            </div>
                        </template>
                    </div>
                </template>
            </div>
        </div>

        <!-- Glowing Blue Curved Screen -->
        <div class="max-w-lg mx-auto px-6 pt-2">
            <div class="cinema-screen-arc"></div>
        </div>

        <!-- Clean 3-Item Legend -->
        <div class="flex items-center justify-center gap-6 text-xs text-neutral-400 pt-1">
            <span class="flex items-center gap-2"><span class="w-3.5 h-3.5 rounded-[4px] bg-[#27292e]"></span> Đã đặt</span>
            <span class="flex items-center gap-2"><span class="w-3.5 h-3.5 rounded-[4px] bg-[#2496ff]"></span> Còn trống</span>
            <span class="flex items-center gap-2"><span class="w-3.5 h-3.5 rounded-[4px] bg-[#a3e635]"></span> Đang chọn</span>
        </div>

        <!-- Summary Rows -->
        <div class="pt-4 border-t border-white/6 space-y-3 text-xs sm:text-sm">
            <div class="text-sm font-semibold text-white mb-2">Tóm tắt</div>
            <div class="flex items-center justify-between">
                <span class="text-neutral-500">Ngày chiếu</span>
                <span class="text-neutral-200 font-medium">{{ \Carbon\Carbon::parse($showtime['show_date'])->format('d/m/Y') }} · {{ $showtime['start_time'] }}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-neutral-500">Ghế đã chọn</span>
                <span class="text-white font-semibold" x-text="selectedSeats.length ? selectedSeats.map(s => s.code).join(', ') : 'Chưa chọn'"></span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-neutral-500">Rạp chiếu</span>
                <span class="text-neutral-200 font-medium">{{ $showtime['cinema_name'] }} · {{ $showtime['room_name'] }}</span>
            </div>
        </div>
    </div>

    <!-- STEP 2: Combos -->
    <div x-show="step === 2" x-cloak class="space-y-4">
        <div class="text-sm font-semibold text-white">Thêm combo bắp nước (tùy chọn)</div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
            <template x-for="combo in combos" :key="combo.id">
                <div class="rounded-2xl bg-white/[0.06] border border-white/10 p-3.5 flex items-center gap-3.5">
                    <img :src="combo.image_url" :alt="combo.name" class="w-16 h-16 rounded-xl object-cover shrink-0">
                    <div class="flex-1 min-w-0">
                        <div class="text-sm font-semibold text-white" x-text="combo.name"></div>
                        <div class="text-xs text-neutral-500 line-clamp-1 mt-0.5" x-text="combo.description"></div>
                        <div class="mt-2 flex items-center justify-between">
                            <span class="text-xs font-semibold text-neutral-200" x-text="formatVnd(combo.price)"></span>
                            <div class="flex items-center gap-2">
                                <button type="button" @click="if (combo.qty > 0) combo.qty--" class="w-7 h-7 rounded-full bg-white/10 hover:bg-white/20 text-white text-xs cursor-pointer">-</button>
                                <span class="w-4 text-center text-xs font-semibold text-white" x-text="combo.qty"></span>
                                <button type="button" @click="if (combo.qty < 10) combo.qty++" class="w-7 h-7 rounded-full bg-white text-black font-bold text-xs cursor-pointer">+</button>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <!-- STEP 3: Promo & Payment -->
    <div x-show="step === 3" x-cloak class="space-y-6">
        <div class="rounded-2xl bg-white/[0.06] border border-white/10 p-5 space-y-3">
            <div class="flex items-center justify-between text-xs">
                <span class="font-semibold text-white">Mã khuyến mãi</span>
                <span class="text-neutral-500">Thử: <code class="text-[#2496ff]">PTFILM20</code>, <code class="text-[#2496ff]">VIP50K</code></span>
            </div>
            <div class="flex gap-2">
                <input type="text" x-model="promoCode" placeholder="Nhập mã giảm giá"
                       class="flex-1 h-11 px-4 rounded-full bg-[#0d0e10] text-xs text-white placeholder:text-neutral-500 uppercase focus:outline-none">
                <button type="button" @click="applyPromo()" class="px-5 h-11 rounded-full bg-[#25272c] hover:bg-[#32353c] text-xs font-semibold text-white cursor-pointer">
                    Áp dụng
                </button>
            </div>
            <p x-show="promoMessage" x-text="promoMessage" class="text-xs" :class="promoError ? 'text-red-400' : 'text-[#a3e635]'"></p>
        </div>

        <div class="space-y-2.5">
            <div class="text-sm font-semibold text-white">Phương thức thanh toán</div>
            @foreach([
                ['id' => 'qr_bank', 'title' => 'VietQR Ngân hàng', 'desc' => 'Quét mã QR xác nhận ngay'],
                ['id' => 'ewallet', 'title' => 'Ví điện tử (MoMo / ZaloPay)', 'desc' => 'Thanh toán qua ví liên kết'],
                ['id' => 'bank_card', 'title' => 'Thẻ ATM / Visa / Mastercard', 'desc' => 'Cổng thanh toán nội địa & quốc tế'],
            ] as $pm)
                <button type="button" @click="paymentMethod = '{{ $pm['id'] }}'"
                        class="w-full text-left p-4 rounded-2xl flex items-center justify-between transition cursor-pointer"
                        :class="paymentMethod === '{{ $pm['id'] }}' ? 'ring-1 ring-white bg-white/12' : 'bg-white/[0.06] border border-white/10 hover:bg-[#202227]'">
                    <div>
                        <div class="text-sm font-medium text-white">{{ $pm['title'] }}</div>
                        <div class="text-xs text-neutral-500 mt-0.5">{{ $pm['desc'] }}</div>
                    </div>
                    <span class="w-4 h-4 rounded-full border-2 flex items-center justify-center"
                          :class="paymentMethod === '{{ $pm['id'] }}' ? 'border-white' : 'border-neutral-600'">
                        <span x-show="paymentMethod === '{{ $pm['id'] }}'" class="w-2 h-2 rounded-full bg-white"></span>
                    </span>
                </button>
            @endforeach
        </div>
    </div>

    <!-- Sticky Bottom Price + Blue Pill CTA (Steps 1-3) -->
    <div x-show="step < 4" class="mt-8 pt-5 border-t border-white/6 flex items-center justify-between gap-4">
        <div>
            <div class="text-2xl font-bold text-white tabular-nums" x-text="formatVnd(finalAmount)"></div>
            <div class="text-xs text-neutral-500">
                <span x-text="selectedSeats.length + ' ghế'"></span>
                <span x-show="discountAmount > 0" class="text-[#a3e635] ml-1" x-text="'(đã giảm ' + formatVnd(discountAmount) + ')'"></span>
            </div>
        </div>

        <button x-show="step === 1" @click="goStep(2)" class="btn-white-pill px-10 sm:px-14 h-13 text-sm cursor-pointer">
            Tiếp tục
        </button>
        <button x-show="step === 2" x-cloak @click="goStep(3)" class="btn-white-pill px-10 sm:px-14 h-13 text-sm cursor-pointer">
            Thanh toán
        </button>
        <button x-show="step === 3" x-cloak @click="confirmPayment()" class="btn-white-pill px-10 sm:px-14 h-13 text-sm cursor-pointer">
            Xác nhận đặt vé
        </button>
    </div>

    <!-- STEP 4: Clean E-Ticket QR -->
    <div x-show="step === 4" x-cloak class="max-w-md mx-auto py-4">
        <div class="rounded-3xl bg-white/[0.06] border border-white/10 p-6 space-y-6">
            <div class="text-center space-y-2">
                <div class="w-11 h-11 rounded-full bg-[#a3e635] text-black flex items-center justify-center mx-auto">
                    <i data-lucide="check" class="w-6 h-6"></i>
                </div>
                <h2 class="text-lg font-bold text-white">Đặt vé thành công</h2>
                <p class="text-xs text-neutral-400">Đưa mã QR này cho nhân viên tại cổng soát vé.</p>
            </div>

            <div class="flex justify-center py-2">
                <div class="p-3 bg-white rounded-2xl">
                    <svg class="w-32 h-32 text-black" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M3 3h7v7H3V3zm2 2v3h3V5H5zm9-2h7v7h-7V3zm2 2v3h3V5h-3zM3 14h7v7H3v-7zm2 2v3h3v-3H5zm11-2h2v2h-2v-2zm-2 2h2v2h-2v-2zm4 0h3v2h-3v-2zm-4 3h2v2h-2v-2zm3 0h4v2h-4v-2z"/>
                    </svg>
                </div>
            </div>

            <div class="space-y-2.5 text-xs pt-4 border-t border-dashed border-white/10">
                <div class="flex justify-between"><span class="text-neutral-500">Mã đặt vé</span><span class="font-bold text-[#a3e635]" x-text="bookingCode"></span></div>
                <div class="flex justify-between"><span class="text-neutral-500">Phim</span><span class="font-semibold text-white">{{ $showtime['movie_title'] }}</span></div>
                <div class="flex justify-between"><span class="text-neutral-500">Suất chiếu</span><span class="text-neutral-200">{{ $showtime['start_time'] }} · {{ \Carbon\Carbon::parse($showtime['show_date'])->format('d/m/Y') }}</span></div>
                <div class="flex justify-between"><span class="text-neutral-500">Ghế</span><span class="font-semibold text-white" x-text="selectedSeats.map(s => s.code).join(', ')"></span></div>
                <div class="flex justify-between"><span class="text-neutral-500">Tổng tiền</span><span class="font-bold text-white" x-text="formatVnd(finalAmount)"></span></div>
            </div>

            <div class="flex gap-2.5 pt-2">
                <a href="{{ route('bookings.index') }}" class="btn-white-pill flex-1 h-11 inline-flex items-center justify-center text-xs">Vé của tôi</a>
                <a href="{{ route('home') }}" class="flex-1 h-11 rounded-full bg-[#25272c] hover:bg-[#32353c] text-neutral-200 text-xs font-semibold inline-flex items-center justify-center transition">Trang chủ</a>
            </div>
        </div>
    </div>
</div>
@endsection
