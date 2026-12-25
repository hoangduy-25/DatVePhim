@extends('layouts.admin')

@section('title', 'Đơn vé, Soát QR & Hoàn tiền — PTFilm Admin')
@section('page_title', 'Đơn vé, Soát mã QR & Hoàn tiền')
@section('page_subtitle', 'Tra cứu hóa đơn, soát vé check-in bằng QR và duyệt yêu cầu hủy vé (UC-52 → UC-54)')

@section('content')
<div class="space-y-5"
     x-data="{
        tab: '{{ request('tab', 'bookings') }}',
        bookings: @js($bookings),
        refunds: @js($refunds),
        searchBooking: '',
        qrInput: '',
        qrResult: null,
        rejectModal: null,
        rejectReason: '',
        get filteredBookings() {
            const kw = this.searchBooking.trim().toLowerCase();
            if (!kw) return this.bookings;
            return this.bookings.filter(b =>
                b.booking_code.toLowerCase().includes(kw) ||
                b.customer_name.toLowerCase().includes(kw) ||
                b.movie_title.toLowerCase().includes(kw)
            );
        },
        verifyQr(tokenOverride = null) {
            const code = (tokenOverride || this.qrInput).trim();
            this.qrInput = code;
            if (!code) return;
            const found = this.bookings.find(b => b.qr_token === code || b.booking_code === code);
            if (!found) {
                this.qrResult = { ok: false, message: 'Mã QR không tồn tại trong hệ thống.', booking: null };
                return;
            }
            if (found.status === 'checked_in') {
                this.qrResult = { ok: false, message: 'Vé này đã được soát check-in trước đó.', booking: found };
                return;
            }
            if (found.status !== 'paid') {
                this.qrResult = { ok: false, message: 'Vé không ở trạng thái hợp lệ để vào rạp.', booking: found };
                return;
            }
            found.status = 'checked_in';
            this.qrResult = { ok: true, message: 'Hợp lệ! Đã xác nhận check-in thành công.', booking: found };
            showToast('Check-in thành công: ' + found.booking_code, 'success');
        },
        approveRefund(r) {
            r.status = 'approved';
            showToast('Đã duyệt hoàn tiền ' + formatVnd(r.refund_amount) + ' cho đơn ' + r.booking_code, 'success');
        },
        confirmReject() {
            if (!this.rejectReason.trim()) {
                showToast('Vui lòng nhập lý do từ chối', 'error');
                return;
            }
            this.rejectModal.status = 'rejected';
            this.rejectModal.reject_reason = this.rejectReason;
            this.rejectModal = null;
            this.rejectReason = '';
            showToast('Đã từ chối yêu cầu hoàn tiền', 'info');
        }
     }">

    <!-- Tabs -->
    <div class="inline-flex rounded-xl bg-white border border-slate-200 p-1 text-xs font-semibold">
        <button @click="tab = 'bookings'" class="px-4 py-2 rounded-lg transition cursor-pointer"
                :class="tab === 'bookings' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:text-slate-900'">
            Tra cứu hóa đơn (UC-52)
        </button>
        <button @click="tab = 'qr'" class="px-4 py-2 rounded-lg transition cursor-pointer"
                :class="tab === 'qr' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:text-slate-900'">
            Soát vé QR (UC-53)
        </button>
        <button @click="tab = 'refunds'" class="px-4 py-2 rounded-lg transition cursor-pointer flex items-center gap-1.5"
                :class="tab === 'refunds' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:text-slate-900'">
            <span>Duyệt hoàn tiền (UC-54)</span>
            <span class="px-1.5 py-0.5 rounded bg-amber-500 text-white text-[10px]" x-text="refunds.filter(r => r.status === 'pending').length"></span>
        </button>
    </div>

    <!-- TAB 1: Bookings Table (UC-52) -->
    <div x-show="tab === 'bookings'" class="space-y-4">
        <div class="bg-white rounded-xl border border-slate-200 p-4">
            <input type="text" x-model="searchBooking" placeholder="Tìm mã đơn, tên khách hàng, tên phim..."
                   class="input input-sm input-bordered w-full sm:max-w-sm text-xs bg-white">
        </div>

        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="table table-sm text-xs">
                    <thead class="bg-slate-50 text-slate-600">
                        <tr>
                            <th>Mã đơn</th>
                            <th>Khách hàng</th>
                            <th>Phim & Suất chiếu</th>
                            <th>Ghế</th>
                            <th class="text-right">Tổng tiền</th>
                            <th>Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <template x-for="b in filteredBookings" :key="b.id">
                            <tr>
                                <td class="font-bold text-slate-900" x-text="b.booking_code"></td>
                                <td>
                                    <div class="font-medium text-slate-800" x-text="b.customer_name"></div>
                                    <div class="text-[11px] text-slate-500" x-text="b.customer_phone"></div>
                                </td>
                                <td>
                                    <div class="font-semibold text-slate-800" x-text="b.movie_title"></div>
                                    <div class="text-[11px] text-slate-500" x-text="b.cinema_name + ' · ' + b.start_time + ' ' + b.show_date"></div>
                                </td>
                                <td class="font-semibold text-slate-700" x-text="b.seats.join(', ')"></td>
                                <td class="text-right font-bold text-slate-900" x-text="formatVnd(b.final_amount)"></td>
                                <td>
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold"
                                          :class="{
                                            'bg-emerald-50 text-emerald-700': b.status === 'paid',
                                            'bg-sky-50 text-sky-700': b.status === 'checked_in',
                                            'bg-amber-50 text-amber-700': b.status === 'refund_pending',
                                            'bg-slate-100 text-slate-600': b.status === 'refunded'
                                          }"
                                          x-text="b.status"></span>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- TAB 2: QR Scanner (UC-53) -->
    <div x-show="tab === 'qr'" x-cloak class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-6 bg-white rounded-xl border border-slate-200 p-6 space-y-4">
            <h2 class="text-sm font-bold text-slate-900">Quét hoặc nhập mã QR vé</h2>
            <div class="aspect-video rounded-xl bg-slate-900 flex flex-col items-center justify-center text-slate-400 border-2 border-dashed border-slate-700">
                <i data-lucide="scan-line" class="w-10 h-10 text-[#1e5bf0] mb-2"></i>
                <span class="text-xs">Khung camera quét mã QR tại quầy soát vé</span>
            </div>

            <div class="flex gap-2">
                <input type="text" x-model="qrInput" placeholder="Nhập mã QR hoặc mã đơn..."
                       class="input input-sm input-bordered flex-1 bg-white text-xs">
                <button @click="verifyQr()" class="px-4 py-2 rounded-lg bg-[#1e5bf0] text-white text-xs font-semibold cursor-pointer">
                    Kiểm tra
                </button>
            </div>

            <div class="pt-2 border-t border-slate-100 text-xs space-y-2">
                <div class="text-slate-500 font-medium">Thử nhanh các mã mẫu:</div>
                <div class="flex flex-wrap gap-2">
                    <button @click="verifyQr('QR-PTF-8841-VALID')" class="px-2.5 py-1 rounded bg-emerald-50 text-emerald-700 border border-emerald-200 cursor-pointer">QR-PTF-8841-VALID (Hợp lệ)</button>
                    <button @click="verifyQr('QR-PTF-7720-USED')" class="px-2.5 py-1 rounded bg-amber-50 text-amber-700 border border-amber-200 cursor-pointer">QR-PTF-7720-USED (Đã dùng)</button>
                    <button @click="verifyQr('QR-INVALID-999')" class="px-2.5 py-1 rounded bg-red-50 text-red-700 border border-red-200 cursor-pointer">QR-INVALID-999 (Sai mã)</button>
                </div>
            </div>
        </div>

        <div class="lg:col-span-6 bg-white rounded-xl border border-slate-200 p-6">
            <h2 class="text-sm font-bold text-slate-900 mb-4">Kết quả soát vé</h2>

            <template x-if="!qrResult">
                <div class="py-16 text-center text-xs text-slate-400">Chưa có mã QR nào được kiểm tra.</div>
            </template>

            <template x-if="qrResult">
                <div class="space-y-4">
                    <div class="p-4 rounded-xl border text-xs font-semibold"
                         :class="qrResult.ok ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-red-50 border-red-200 text-red-700'"
                         x-text="qrResult.message"></div>

                    <template x-if="qrResult.booking">
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs space-y-2">
                            <div class="flex justify-between"><span class="text-slate-500">Mã đơn</span><span class="font-bold text-slate-900" x-text="qrResult.booking.booking_code"></span></div>
                            <div class="flex justify-between"><span class="text-slate-500">Khách hàng</span><span class="font-semibold text-slate-800" x-text="qrResult.booking.customer_name"></span></div>
                            <div class="flex justify-between"><span class="text-slate-500">Phim</span><span class="font-semibold text-slate-800" x-text="qrResult.booking.movie_title"></span></div>
                            <div class="flex justify-between"><span class="text-slate-500">Phòng / Suất</span><span x-text="qrResult.booking.room_name + ' · ' + qrResult.booking.start_time"></span></div>
                            <div class="flex justify-between"><span class="text-slate-500">Ghế</span><span class="font-bold text-slate-900" x-text="qrResult.booking.seats.join(', ')"></span></div>
                        </div>
                    </template>
                </div>
            </template>
        </div>
    </div>

    <!-- TAB 3: Refund Requests (UC-54) -->
    <div x-show="tab === 'refunds'" x-cloak class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table table-sm text-xs">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th>Mã đơn</th>
                        <th>Khách hàng</th>
                        <th>Phim & Suất chiếu</th>
                        <th>Lý do hủy</th>
                        <th class="text-right">Tiền hoàn</th>
                        <th>Trạng thái</th>
                        <th class="text-right">Xử lý</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <template x-for="r in refunds" :key="r.id">
                        <tr>
                            <td class="font-bold text-slate-900" x-text="r.booking_code"></td>
                            <td class="font-medium text-slate-800" x-text="r.customer_name"></td>
                            <td>
                                <div class="font-semibold text-slate-800" x-text="r.movie_title"></div>
                                <div class="text-[11px] text-slate-500" x-text="r.showtime"></div>
                            </td>
                            <td class="max-w-xs text-slate-600" x-text="r.reason"></td>
                            <td class="text-right font-bold text-slate-900" x-text="formatVnd(r.refund_amount)"></td>
                            <td>
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold"
                                      :class="{
                                        'bg-amber-50 text-amber-700': r.status === 'pending',
                                        'bg-emerald-50 text-emerald-700': r.status === 'approved',
                                        'bg-red-50 text-red-700': r.status === 'rejected'
                                      }"
                                      x-text="r.status === 'pending' ? 'Chờ duyệt' : (r.status === 'approved' ? 'Đã duyệt' : 'Từ chối')"></span>
                            </td>
                            <td class="text-right space-x-1.5">
                                <template x-if="r.status === 'pending'">
                                    <div class="inline-flex gap-1.5">
                                        <button @click="approveRefund(r)" class="px-2.5 py-1 rounded bg-emerald-600 hover:bg-emerald-700 text-white font-semibold cursor-pointer">Duyệt</button>
                                        <button @click="rejectModal = r; rejectReason = ''" class="px-2.5 py-1 rounded bg-red-50 hover:bg-red-100 text-red-600 font-medium cursor-pointer">Từ chối</button>
                                    </div>
                                </template>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Reject Modal -->
    <div x-show="rejectModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
        <div @click.outside="rejectModal = null" class="w-full max-w-md bg-white rounded-2xl shadow-xl p-6 space-y-4 text-xs">
            <h3 class="text-sm font-bold text-slate-900">Từ chối yêu cầu hoàn tiền</h3>
            <div>
                <label class="block text-slate-600 mb-1">Lý do từ chối</label>
                <textarea x-model="rejectReason" rows="3" placeholder="VD: Quá thời hạn hủy vé trước giờ chiếu..."
                          class="textarea textarea-bordered w-full bg-white text-xs"></textarea>
            </div>
            <div class="flex justify-end gap-2">
                <button @click="rejectModal = null" class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 cursor-pointer">Đóng</button>
                <button @click="confirmReject()" class="px-4 py-2 rounded-lg bg-red-600 text-white font-semibold cursor-pointer">Xác nhận từ chối</button>
            </div>
        </div>
    </div>
</div>
@endsection
