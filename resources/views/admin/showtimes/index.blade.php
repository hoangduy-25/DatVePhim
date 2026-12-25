@extends('layouts.admin')

@section('title', 'Lịch chiếu & Giá vé — PTFilm Admin')
@section('page_title', 'Quản lý Lịch chiếu & Giá vé')
@section('page_subtitle', 'Xem lịch chiếu theo ngày & phòng, tạo/sửa/hủy suất chiếu và thiết lập giá vé (UC-40 → UC-44)')

@section('content')
<div class="space-y-5"
     x-data="{
        createModal: false,
        editModal: null,
        priceModal: null,
        cancelModal: null,
        cinemas: @js($cinemas),
        filterCinemaId: @js($selectedCinemaId),
        createCinemaId: '',
        get filterRooms() {
            const c = this.cinemas.find(item => item.id == this.filterCinemaId);
            return c ? c.rooms : [];
        },
        get createRooms() {
            const c = this.cinemas.find(item => item.id == this.createCinemaId);
            return c ? c.rooms : [];
        },
        openEdit(st) {
            this.editModal = {
                id: st.id,
                movie_title: st.movie_title,
                room_id: st.room_id,
                start_time: st.start_time_input,
                format: st.format,
            };
        },
        openPrice(st) {
            this.priceModal = {
                id: st.id,
                label: st.movie_title + ' · ' + st.start_time_label,
                standard: st.prices.standard ?? 75000,
                vip: st.prices.vip ?? 95000,
                couple: st.prices.couple ?? 170000,
            };
        },
        openCancel(st) {
            this.cancelModal = {
                id: st.id,
                movie_title: st.movie_title,
                start_time_label: st.start_time_label,
                booked_count: st.booked_count,
                reason: '',
            };
        }
     }">

    @if ($errors->any())
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-xs text-red-700 space-y-1">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Toolbar Filter (UC-40) -->
    <div class="bg-white rounded-xl border border-slate-200 p-4 flex flex-col lg:flex-row gap-3 justify-between">
        <form method="GET" action="{{ route('admin.showtimes.index') }}" class="flex flex-wrap items-center gap-2.5">
            <input type="date" name="date" value="{{ $selectedDate }}" class="input input-sm input-bordered text-xs bg-white">
            <select name="cinema_id" x-model="filterCinemaId" class="select select-sm select-bordered text-xs bg-white">
                <option value="">Tất cả cụm rạp</option>
                @foreach ($cinemas as $c)
                    <option value="{{ $c->id }}" @selected($selectedCinemaId === $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
            <select name="room_id" class="select select-sm select-bordered text-xs bg-white">
                <option value="">Tất cả phòng chiếu</option>
                <template x-for="r in filterRooms" :key="r.id">
                    <option :value="r.id" :selected="r.id == {{ $selectedRoomId ?? 'null' }}" x-text="r.name + ' (' + r.room_type + ')'"></option>
                </template>
            </select>
            <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-slate-900 text-white text-xs font-semibold cursor-pointer">
                Lọc lịch
            </button>
        </form>

        <button @click="createModal = true"
                class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-lg bg-[#1e5bf0] hover:bg-blue-700 text-white text-xs font-semibold cursor-pointer">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Tạo suất chiếu mới</span>
        </button>
    </div>

    <!-- Showtimes Table (UC-40) -->
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        @if ($showtimes->isEmpty())
            <div class="p-10 text-center space-y-3 text-xs">
                <div class="text-slate-500">Chưa có suất chiếu cho ngày / phòng đã chọn.</div>
                <button @click="createModal = true" class="px-4 py-2 rounded-lg bg-[#1e5bf0] text-white font-semibold cursor-pointer">
                    + Tạo suất chiếu mới
                </button>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="table table-sm text-xs">
                    <thead class="bg-slate-50 text-slate-600">
                        <tr>
                            <th>Phim</th>
                            <th>Rạp & Phòng</th>
                            <th>Khung giờ</th>
                            <th>Giá vé (Thường / VIP / Đôi)</th>
                            <th>Đã bán</th>
                            <th>Trạng thái</th>
                            <th class="text-right">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($showtimes as $st)
                            @php
                                $priceMap = $st->prices->pluck('price', 'seat_type.value');
                                $booked = (int) ($bookedCounts[$st->id] ?? 0);
                                $totalSeats = $st->room->total_rows * $st->room->total_cols;
                                $stPayload = [
                                    'id' => $st->id,
                                    'movie_title' => $st->movie->title,
                                    'room_id' => $st->room_id,
                                    'start_time_input' => $st->start_time->format('Y-m-d\TH:i'),
                                    'start_time_label' => $st->start_time->format('H:i d/m/Y'),
                                    'format' => $st->format->value,
                                    'booked_count' => $booked,
                                    'prices' => [
                                        'standard' => $priceMap['standard'] ?? 75000,
                                        'vip' => $priceMap['vip'] ?? 95000,
                                        'couple' => $priceMap['couple'] ?? 170000,
                                    ],
                                ];
                            @endphp
                            <tr>
                                <td class="font-bold text-slate-900">{{ $st->movie->title }}</td>
                                <td>
                                    <div class="font-medium text-slate-800">{{ $st->room->cinema->name }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $st->room->name }} ({{ $st->format->value }})</div>
                                </td>
                                <td>
                                    <div class="font-semibold text-slate-900">{{ $st->start_time->format('H:i') }} – {{ $st->end_time->format('H:i') }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $st->start_time->format('d/m/Y') }}</div>
                                </td>
                                <td class="text-slate-700">
                                    {{ number_format($priceMap['standard'] ?? 0) }}đ /
                                    {{ number_format($priceMap['vip'] ?? 0) }}đ /
                                    {{ number_format($priceMap['couple'] ?? 0) }}đ
                                </td>
                                <td class="font-semibold text-slate-700">{{ $booked }}/{{ $totalSeats }}</td>
                                <td>
                                    @if ($st->status === \App\Enums\ShowtimeStatus::Scheduled)
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700">Đang mở bán</span>
                                    @elseif ($st->status === \App\Enums\ShowtimeStatus::Cancelled)
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-red-50 text-red-600" title="{{ $st->cancel_reason }}">Đã hủy</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-600">{{ $st->status->label() }}</span>
                                    @endif
                                </td>
                                <td class="text-right space-x-1.5 whitespace-nowrap">
                                    @if ($st->status === \App\Enums\ShowtimeStatus::Scheduled && $st->start_time->isFuture())
                                        <button @click="openPrice(@js($stPayload))" class="px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium cursor-pointer">Giá vé</button>
                                        <button @click="openEdit(@js($stPayload))" class="px-2.5 py-1 rounded bg-amber-50 hover:bg-amber-100 text-amber-700 font-medium cursor-pointer">Sửa</button>
                                        <button @click="openCancel(@js($stPayload))" class="px-2.5 py-1 rounded bg-red-50 hover:bg-red-100 text-red-600 font-medium cursor-pointer">Hủy suất</button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- Modal Tạo suất chiếu (UC-41) -->
    <div x-show="createModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
        <div @click.outside="createModal = false" class="w-full max-w-md bg-white rounded-2xl shadow-xl p-6 space-y-4 text-xs">
            <h3 class="text-sm font-bold text-slate-900">Tạo suất chiếu mới</h3>
            <form method="POST" action="{{ route('admin.showtimes.store') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-slate-600 mb-1">Phim <span class="text-red-500">*</span></label>
                    <select name="movie_id" required class="select select-sm select-bordered w-full bg-white text-xs">
                        <option value="">-- Chọn phim --</option>
                        @foreach ($movies as $m)
                            <option value="{{ $m->id }}">{{ $m->title }} ({{ $m->duration_minutes }} phút)</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-slate-600 mb-1">Cụm rạp <span class="text-red-500">*</span></label>
                    <select x-model="createCinemaId" required class="select select-sm select-bordered w-full bg-white text-xs">
                        <option value="">-- Chọn cụm rạp --</option>
                        @foreach ($cinemas as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-slate-600 mb-1">Phòng chiếu <span class="text-red-500">*</span></label>
                    <select name="room_id" required class="select select-sm select-bordered w-full bg-white text-xs">
                        <option value="">-- Chọn phòng chiếu --</option>
                        <template x-for="r in createRooms" :key="r.id">
                            <option :value="r.id" x-text="r.name + ' (' + r.room_type + ')'"></option>
                        </template>
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-slate-600 mb-1">Ngày & Giờ bắt đầu <span class="text-red-500">*</span></label>
                        <input type="datetime-local" name="start_time" required class="input input-sm input-bordered w-full bg-white text-xs">
                    </div>
                    <div>
                        <label class="block text-slate-600 mb-1">Định dạng chiếu</label>
                        <select name="format" class="select select-sm select-bordered w-full bg-white text-xs">
                            @foreach ($roomTypes as $rt)
                                <option value="{{ $rt->value }}">{{ $rt->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="createModal = false" class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 cursor-pointer">Đóng</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-[#1e5bf0] text-white font-semibold cursor-pointer">Lưu</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Thiết lập giá vé (UC-42) -->
    <div x-show="priceModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
        <div @click.outside="priceModal = null" class="w-full max-w-md bg-white rounded-2xl shadow-xl p-6 space-y-4 text-xs">
            <h3 class="text-sm font-bold text-slate-900">Thiết lập giá vé suất chiếu</h3>
            <template x-if="priceModal">
                <form method="POST" :action="`{{ url('admin/showtimes') }}/${priceModal.id}/prices`" class="space-y-3">
                    @csrf
                    @method('PUT')
                    <div class="p-3 rounded-lg bg-slate-50 text-slate-700 font-medium" x-text="priceModal.label"></div>
                    <div>
                        <label class="block text-slate-600 mb-1">Giá ghế Thường (VNĐ)</label>
                        <input type="number" name="prices[standard]" x-model.number="priceModal.standard" min="1000" required class="input input-sm input-bordered w-full bg-white text-xs">
                    </div>
                    <div>
                        <label class="block text-slate-600 mb-1">Giá ghế VIP (VNĐ)</label>
                        <input type="number" name="prices[vip]" x-model.number="priceModal.vip" min="1000" required class="input input-sm input-bordered w-full bg-white text-xs">
                    </div>
                    <div>
                        <label class="block text-slate-600 mb-1">Giá ghế Đôi (VNĐ)</label>
                        <input type="number" name="prices[couple]" x-model.number="priceModal.couple" min="1000" required class="input input-sm input-bordered w-full bg-white text-xs">
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="priceModal = null" class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 cursor-pointer">Đóng</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-[#1e5bf0] text-white font-semibold cursor-pointer">Lưu giá vé</button>
                    </div>
                </form>
            </template>
        </div>
    </div>

    <!-- Modal Sửa suất chiếu (UC-43) -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
        <div @click.outside="editModal = null" class="w-full max-w-md bg-white rounded-2xl shadow-xl p-6 space-y-4 text-xs">
            <h3 class="text-sm font-bold text-slate-900">Sửa suất chiếu</h3>
            <template x-if="editModal">
                <form method="POST" :action="`{{ url('admin/showtimes') }}/${editModal.id}`" class="space-y-3">
                    @csrf
                    @method('PUT')
                    <div class="p-3 rounded-lg bg-slate-50 font-semibold text-slate-800" x-text="editModal.movie_title"></div>
                    <div>
                        <label class="block text-slate-600 mb-1">Phòng chiếu <span class="text-red-500">*</span></label>
                        <select name="room_id" x-model="editModal.room_id" required class="select select-sm select-bordered w-full bg-white text-xs">
                            @foreach ($cinemas as $c)
                                <optgroup label="{{ $c->name }}">
                                    @foreach ($c->rooms as $r)
                                        <option value="{{ $r->id }}">{{ $r->name }} ({{ $r->room_type->value }})</option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-slate-600 mb-1">Giờ bắt đầu mới <span class="text-red-500">*</span></label>
                            <input type="datetime-local" name="start_time" x-model="editModal.start_time" required class="input input-sm input-bordered w-full bg-white text-xs">
                        </div>
                        <div>
                            <label class="block text-slate-600 mb-1">Định dạng</label>
                            <select name="format" x-model="editModal.format" class="select select-sm select-bordered w-full bg-white text-xs">
                                @foreach ($roomTypes as $rt)
                                    <option value="{{ $rt->value }}">{{ $rt->label() }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="editModal = null" class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 cursor-pointer">Đóng</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-[#1e5bf0] text-white font-semibold cursor-pointer">Lưu</button>
                    </div>
                </form>
            </template>
        </div>
    </div>

    <!-- Modal Hủy suất chiếu (UC-44) -->
    <div x-show="cancelModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
        <div @click.outside="cancelModal = null" class="w-full max-w-md bg-white rounded-2xl shadow-xl p-6 space-y-4 text-xs">
            <h3 class="text-sm font-bold text-red-600">Xác nhận hủy suất chiếu</h3>
            <template x-if="cancelModal">
                <form method="POST" :action="`{{ url('admin/showtimes') }}/${cancelModal.id}/cancel`" class="space-y-3">
                    @csrf
                    <div class="p-3 rounded-lg bg-red-50 text-red-700 space-y-1">
                        <div class="font-bold" x-text="cancelModal.movie_title + ' — ' + cancelModal.start_time_label"></div>
                        <div>Số ghế đã đặt bị ảnh hưởng: <strong x-text="cancelModal.booked_count"></strong> ghế.</div>
                    </div>
                    <div>
                        <label class="block text-slate-600 mb-1">Lý do hủy suất chiếu <span class="text-red-500">*</span></label>
                        <textarea name="cancel_reason" x-model="cancelModal.reason" rows="3" required placeholder="Nhập lý do sự cố hoặc thay đổi lịch..." class="textarea textarea-bordered w-full bg-white text-xs"></textarea>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="cancelModal = null" class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 cursor-pointer">Đóng</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-red-600 text-white font-semibold cursor-pointer">Xác nhận hủy</button>
                    </div>
                </form>
            </template>
        </div>
    </div>
</div>
@endsection