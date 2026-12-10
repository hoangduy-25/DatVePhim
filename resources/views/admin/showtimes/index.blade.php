@extends('layouts.admin')

@section('title', 'Lịch chiếu & Giá vé — PTFilm Admin')
@section('page_title', 'Quản lý Lịch chiếu & Giá vé')
@section('page_subtitle', 'Lập lịch suất chiếu, cấu hình giá vé theo loại ghế và hủy suất (UC-40 → UC-44)')

@section('content')
<div class="space-y-5"
     x-data="{
        showtimes: @js($showtimes),
        priceModal: null,
        createModal: false,
        savePrices() {
            this.priceModal = null;
            showToast('Đã cập nhật bảng giá vé suất chiếu', 'success');
        },
        cancelShowtime(st) {
            st.status = 'cancelled';
            showToast('Đã hủy suất chiếu ' + st.start_time + ' — ' + st.movie_title, 'info');
        }
     }">

    <!-- Toolbar -->
    <div class="bg-white rounded-xl border border-slate-200 p-4 flex flex-col sm:flex-row gap-3 justify-between">
        <div class="flex flex-wrap gap-2.5">
            <input type="date" value="2026-12-10" class="input input-sm input-bordered text-xs bg-white">
            <select class="select select-sm select-bordered text-xs bg-white">
                <option>Tất cả cụm rạp</option>
                @foreach($cinemas as $c)
                    <option>{{ $c['name'] }}</option>
                @endforeach
            </select>
        </div>
        <button @click="createModal = true"
                class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-lg bg-[#1e5bf0] hover:bg-blue-700 text-white text-xs font-semibold cursor-pointer">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Tạo suất chiếu</span>
        </button>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table table-sm text-xs">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th>Phim</th>
                        <th>Rạp & Phòng</th>
                        <th>Ngày / Giờ</th>
                        <th>Giá vé (Thường / VIP / Đôi)</th>
                        <th>Đã bán</th>
                        <th>Trạng thái</th>
                        <th class="text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <template x-for="st in showtimes" :key="st.id">
                        <tr>
                            <td class="font-bold text-slate-900" x-text="st.movie_title"></td>
                            <td>
                                <div class="font-medium text-slate-800" x-text="st.cinema_name"></div>
                                <div class="text-[11px] text-slate-500" x-text="st.room_name + ' (' + st.room_type + ')'"></div>
                            </td>
                            <td>
                                <div class="font-semibold text-slate-900" x-text="st.start_time + ' – ' + st.end_time"></div>
                                <div class="text-[11px] text-slate-500" x-text="st.show_date"></div>
                            </td>
                            <td class="text-slate-700" x-text="formatVnd(st.prices.standard) + ' / ' + formatVnd(st.prices.vip) + ' / ' + formatVnd(st.prices.couple)"></td>
                            <td class="font-semibold text-slate-700" x-text="st.booked_count + '/' + st.total_seats"></td>
                            <td>
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold"
                                      :class="st.status === 'scheduled' ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-600'"
                                      x-text="st.status === 'scheduled' ? 'Đang mở bán' : 'Đã hủy'"></span>
                            </td>
                            <td class="text-right space-x-1.5">
                                <button @click="priceModal = st" class="px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium cursor-pointer">Giá vé</button>
                                <template x-if="st.status === 'scheduled'">
                                    <button @click="cancelShowtime(st)" class="px-2.5 py-1 rounded bg-red-50 hover:bg-red-100 text-red-600 font-medium cursor-pointer">Hủy suất</button>
                                </template>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Price Modal (UC-42) -->
    <div x-show="priceModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
        <div @click.outside="priceModal = null" class="w-full max-w-md bg-white rounded-2xl shadow-xl p-6 space-y-4 text-xs">
            <h3 class="text-sm font-bold text-slate-900">Thiết lập giá vé suất chiếu</h3>
            <template x-if="priceModal">
                <div class="space-y-3">
                    <div class="p-3 rounded-lg bg-slate-50 text-slate-700 font-medium" x-text="priceModal.movie_title + ' · ' + priceModal.start_time"></div>
                    <div>
                        <label class="block text-slate-600 mb-1">Giá ghế Thường (VNĐ)</label>
                        <input type="number" x-model.number="priceModal.prices.standard" class="input input-sm input-bordered w-full bg-white text-xs">
                    </div>
                    <div>
                        <label class="block text-slate-600 mb-1">Giá ghế VIP (VNĐ)</label>
                        <input type="number" x-model.number="priceModal.prices.vip" class="input input-sm input-bordered w-full bg-white text-xs">
                    </div>
                    <div>
                        <label class="block text-slate-600 mb-1">Giá ghế Đôi (VNĐ)</label>
                        <input type="number" x-model.number="priceModal.prices.couple" class="input input-sm input-bordered w-full bg-white text-xs">
                    </div>
                </div>
            </template>
            <div class="flex justify-end gap-2 pt-2">
                <button @click="priceModal = null" class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 cursor-pointer">Đóng</button>
                <button @click="savePrices()" class="px-4 py-2 rounded-lg bg-[#1e5bf0] text-white font-semibold cursor-pointer">Lưu giá vé</button>
            </div>
        </div>
    </div>

    <!-- Create Showtime Modal (UC-41) -->
    <div x-show="createModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
        <div @click.outside="createModal = false" class="w-full max-w-md bg-white rounded-2xl shadow-xl p-6 space-y-4 text-xs">
            <h3 class="text-sm font-bold text-slate-900">Tạo suất chiếu mới</h3>
            <div class="space-y-3">
                <div>
                    <label class="block text-slate-600 mb-1">Chọn phim</label>
                    <select class="select select-sm select-bordered w-full bg-white text-xs">
                        @foreach($movies as $m)
                            <option>{{ $m['title'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-slate-600 mb-1">Cụm rạp & Phòng</label>
                    <select class="select select-sm select-bordered w-full bg-white text-xs">
                        <option>PTFilm Nguyễn Du — Phòng IMAX 01</option>
                        <option>PTFilm Landmark — Phòng 01 (2D)</option>
                        <option>PTFilm Bà Triệu — Phòng 02 (3D)</option>
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-slate-600 mb-1">Ngày chiếu</label>
                        <input type="date" value="2026-12-11" class="input input-sm input-bordered w-full bg-white text-xs">
                    </div>
                    <div>
                        <label class="block text-slate-600 mb-1">Giờ bắt đầu</label>
                        <input type="time" value="19:30" class="input input-sm input-bordered w-full bg-white text-xs">
                    </div>
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button @click="createModal = false" class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 cursor-pointer">Hủy</button>
                <button @click="createModal = false; showToast('Đã tạo suất chiếu mới (Demo)', 'success')" class="px-4 py-2 rounded-lg bg-[#1e5bf0] text-white font-semibold cursor-pointer">Tạo suất chiếu</button>
            </div>
        </div>
    </div>
</div>
@endsection
