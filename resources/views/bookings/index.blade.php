@extends('layouts.app')

@section('title', 'Vé của tôi — PTFilm')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8"
     x-data="{
        bookings: @js($bookings),
        filterStatus: 'all',
        detailBooking: null,
        refundBooking: null,
        refundReason: '',
        get filtered() {
            if (this.filterStatus === 'all') return this.bookings;
            return this.bookings.filter(b => b.status === this.filterStatus);
        },
        statusLabel(st) {
            return {
                paid: 'Đã thanh toán',
                checked_in: 'Đã check-in',
                refund_pending: 'Chờ duyệt hoàn tiền',
                refunded: 'Đã hoàn tiền',
                cancelled: 'Đã hủy'
            }[st] || st;
        },
        statusClass(st) {
            return {
                paid: 'bg-emerald-500/15 text-emerald-400 border-emerald-500/30',
                checked_in: 'bg-sky-500/15 text-sky-400 border-sky-500/30',
                refund_pending: 'bg-amber-500/15 text-amber-400 border-amber-500/30',
                refunded: 'bg-slate-700/60 text-slate-300 border-slate-600',
                cancelled: 'bg-red-500/15 text-red-400 border-red-500/30'
            }[st] || '';
        },
        submitRefund() {
            if (!this.refundReason.trim()) {
                showToast('Vui lòng nhập lý do hủy vé', 'error');
                return;
            }
            this.refundBooking.status = 'refund_pending';
            this.refundBooking = null;
            this.refundReason = '';
            showToast('Đã gửi yêu cầu hủy vé và hoàn tiền', 'success');
        }
     }">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-white">Vé đã đặt</h1>
            <p class="text-xs text-slate-400 mt-1">Xem chi tiết hóa đơn, mã QR soát vé hoặc gửi yêu cầu hủy vé.</p>
        </div>

        <div class="flex flex-wrap gap-1.5 text-xs">
            @foreach([
                'all' => 'Tất cả',
                'paid' => 'Đã thanh toán',
                'checked_in' => 'Đã check-in',
                'refund_pending' => 'Chờ hoàn tiền',
                'refunded' => 'Đã hoàn tiền',
            ] as $key => $label)
                <button @click="filterStatus = '{{ $key }}'"
                        class="px-3 py-1.5 rounded-lg font-medium transition cursor-pointer"
                        :class="filterStatus === '{{ $key }}' ? 'bg-white text-black font-semibold' : 'bg-white/6 text-slate-300 hover:bg-white/10'">
                    {{ $label }}
                </button>
            @endforeach
        </div>
    </div>

    <!-- Booking List -->
    <div class="space-y-4">
        <template x-for="b in filtered" :key="b.id">
            <div class="glass-panel rounded-2xl p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="space-y-1.5">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-xs font-bold text-amber-400 tracking-wide" x-text="b.booking_code"></span>
                        <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold border"
                              :class="statusClass(b.status)"
                              x-text="statusLabel(b.status)"></span>
                        <span class="text-[11px] text-slate-500" x-text="'Đặt lúc ' + b.created_at"></span>
                    </div>

                    <h3 class="text-base font-bold text-white" x-text="b.movie_title"></h3>

                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-400">
                        <span x-text="b.cinema_name + ' · ' + b.room_name"></span>
                        <span x-text="b.start_time + ' · ' + b.show_date"></span>
                        <span>Ghế: <strong class="text-slate-200" x-text="b.seats.join(', ')"></strong></span>
                    </div>
                </div>

                <div class="flex items-center justify-between md:justify-end gap-3 pt-3 md:pt-0 border-t md:border-none border-white/6">
                    <div class="text-left md:text-right mr-2">
                        <div class="text-[11px] text-slate-400">Tổng thanh toán</div>
                        <div class="text-sm font-bold text-white" x-text="formatVnd(b.final_amount)"></div>
                    </div>

                    <button @click="detailBooking = b"
                            class="px-3.5 py-2 rounded-lg bg-white/8 hover:bg-white/15 text-xs font-semibold text-white transition cursor-pointer">
                        Hóa đơn & QR
                    </button>

                    <template x-if="b.status === 'paid'">
                        <button @click="refundBooking = b; refundReason = ''"
                                class="px-3.5 py-2 rounded-lg bg-red-500/12 hover:bg-red-500/20 border border-red-500/25 text-xs font-semibold text-red-400 transition cursor-pointer">
                            Hủy vé
                        </button>
                    </template>
                </div>
            </div>
        </template>
    </div>

    <!-- Invoice & QR Modal (UC-17) -->
    <div x-show="detailBooking" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm">
        <div @click.outside="detailBooking = null" class="w-full max-w-md glass-panel rounded-3xl overflow-hidden shadow-2xl">
            <div class="px-5 py-4 border-b border-white/8 flex items-center justify-between">
                <h3 class="text-sm font-bold text-white">Chi tiết hóa đơn & Mã QR</h3>
                <button @click="detailBooking = null" class="text-slate-400 hover:text-white cursor-pointer"><i data-lucide="x" class="w-4 h-4"></i></button>
            </div>
            <template x-if="detailBooking">
                <div class="p-5 space-y-4 text-xs">
                    <div class="flex items-center justify-between pb-4 border-b border-dashed border-white/15">
                        <div>
                            <div class="text-slate-400">Mã đơn</div>
                            <div class="text-base font-extrabold text-amber-400 mt-0.5" x-text="detailBooking.booking_code"></div>
                            <div class="text-[11px] text-slate-400 mt-1" x-text="'Token: ' + detailBooking.qr_token"></div>
                        </div>
                        <div class="p-2 bg-white rounded-xl">
                            <svg class="w-20 h-20 text-slate-900" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M3 3h7v7H3V3zm2 2v3h3V5H5zm9-2h7v7h-7V3zm2 2v3h3V5h-3zM3 14h7v7H3v-7zm2 2v3h3v-3H5zm11-2h2v2h-2v-2zm-2 2h2v2h-2v-2zm4 0h3v2h-3v-2zm-4 3h2v2h-2v-2zm3 0h4v2h-4v-2z"/>
                            </svg>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <div class="flex justify-between"><span class="text-slate-400">Phim</span><span class="font-semibold text-white text-right" x-text="detailBooking.movie_title"></span></div>
                        <div class="flex justify-between"><span class="text-slate-400">Rạp / Phòng</span><span class="text-slate-200" x-text="detailBooking.cinema_name + ' · ' + detailBooking.room_name"></span></div>
                        <div class="flex justify-between"><span class="text-slate-400">Suất chiếu</span><span class="text-slate-200" x-text="detailBooking.start_time + ' · ' + detailBooking.show_date"></span></div>
                        <div class="flex justify-between"><span class="text-slate-400">Ghế</span><span class="font-semibold text-white" x-text="detailBooking.seats.join(', ')"></span></div>
                    </div>

                    <div class="pt-3 border-t border-white/8 space-y-1.5">
                        <div class="flex justify-between"><span class="text-slate-400">Tiền vé</span><span x-text="formatVnd(detailBooking.seat_total)"></span></div>
                        <div class="flex justify-between"><span class="text-slate-400">Combo</span><span x-text="formatVnd(detailBooking.combo_total)"></span></div>
                        <div class="flex justify-between text-emerald-400"><span>Giảm giá</span><span x-text="'-' + formatVnd(detailBooking.discount_amount)"></span></div>
                        <div class="flex justify-between text-sm font-bold text-white pt-1.5 border-t border-white/8">
                            <span>Thành tiền</span>
                            <span x-text="formatVnd(detailBooking.final_amount)"></span>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <!-- Refund Modal (UC-18) -->
    <div x-show="refundBooking" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm">
        <div @click.outside="refundBooking = null" class="w-full max-w-md glass-panel rounded-3xl p-5 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-bold text-white">Yêu cầu hủy vé / hoàn tiền</h3>
                <button @click="refundBooking = null" class="text-slate-400 hover:text-white cursor-pointer"><i data-lucide="x" class="w-4 h-4"></i></button>
            </div>

            <template x-if="refundBooking">
                <div class="p-3 rounded-xl bg-white/4 text-xs space-y-1">
                    <div class="font-semibold text-white" x-text="refundBooking.movie_title"></div>
                    <div class="text-slate-400" x-text="refundBooking.booking_code + ' · Hoàn dự kiến: ' + formatVnd(refundBooking.final_amount)"></div>
                </div>
            </template>

            <div>
                <label class="block text-xs text-slate-300 mb-1.5">Lý do hủy vé</label>
                <textarea x-model="refundReason" rows="3" placeholder="Nhập lý do hủy vé (yêu cầu trước giờ chiếu ít nhất 2 tiếng)..."
                          class="textarea w-full bg-[#0d0e10] border-white/8 text-slate-100 text-xs"></textarea>
            </div>

            <div class="flex justify-end gap-2">
                <button @click="refundBooking = null" class="px-4 py-2 rounded-lg bg-white/6 text-xs text-slate-300 cursor-pointer">Đóng</button>
                <button @click="submitRefund()" class="btn-white-pill px-5 py-2 text-xs cursor-pointer">Gửi yêu cầu</button>
            </div>
        </div>
    </div>
</div>
@endsection
