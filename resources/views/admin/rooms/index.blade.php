@extends('layouts.admin')

@section('title', "Phòng chiếu — {$cinema->name} — PTFilm Admin")
@section('page_title', "Phòng chiếu — {$cinema->name}")
@section('page_subtitle', 'Quản lý danh sách phòng chiếu và truy cập sơ đồ ghế (UC-34 → UC-36)')

@section('content')
<div class="space-y-5"
     x-data="{
        createModal: false,
        editModal: null,
        deleteTarget: null,
        openEdit(room) {
            this.editModal = { ...room };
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

    <!-- Toolbar -->
    <div class="bg-white rounded-xl border border-slate-200 p-4 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('admin.cinemas.index') }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-600 hover:text-slate-900">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Quay lại danh sách cụm rạp</span>
        </a>
        <button @click="createModal = true"
                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#1e5bf0] hover:bg-blue-700 text-white text-xs font-semibold cursor-pointer">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Thêm phòng chiếu</span>
        </button>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table table-sm text-xs">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th>Tên phòng</th>
                        <th>Loại phòng</th>
                        <th>Kích thước sơ đồ</th>
                        <th>Tổng số ghế</th>
                        <th>Trạng thái</th>
                        <th class="text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($rooms as $room)
                        <tr>
                            <td class="font-bold text-slate-900">{{ $room->name }}</td>
                            <td>
                                <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-bold text-[11px]">
                                    {{ $room->room_type->value }}
                                </span>
                            </td>
                            <td class="text-slate-600">{{ $room->total_rows }} hàng × {{ $room->total_cols }} cột</td>
                            <td class="font-semibold text-slate-700">{{ $room->seats_count }} ghế</td>
                            <td>
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $room->status === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                    {{ $room->status === 'active' ? 'Hoạt động' : 'Bảo trì' }}
                                </span>
                            </td>
                            <td class="text-right space-x-1.5 whitespace-nowrap">
                                <a href="{{ route('admin.seats.index', $room) }}"
                                   class="px-2.5 py-1 rounded bg-blue-50 hover:bg-blue-100 text-[#1e5bf0] font-semibold">
                                    Sơ đồ ghế
                                </a>
                                <button @click="openEdit(@js($room))"
                                        class="px-2.5 py-1 rounded bg-amber-50 hover:bg-amber-100 text-amber-700 font-medium cursor-pointer">
                                    Sửa
                                </button>
                                <button @click="deleteTarget = @js($room)"
                                        class="px-2.5 py-1 rounded bg-red-50 hover:bg-red-100 text-red-600 font-medium cursor-pointer">
                                    Xóa
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-8 text-slate-400">Cụm rạp chưa có phòng chiếu nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Thêm phòng chiếu (UC-34) -->
    <div x-show="createModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
        <div @click.outside="createModal = false" class="w-full max-w-md bg-white rounded-2xl shadow-xl p-6 space-y-4 text-xs">
            <h3 class="text-sm font-bold text-slate-900">Thêm phòng chiếu mới</h3>
            <form method="POST" action="{{ route('admin.rooms.store') }}" class="space-y-3">
                @csrf
                <input type="hidden" name="cinema_id" value="{{ $cinema->id }}">
                <div>
                    <label class="block text-slate-600 mb-1">Tên phòng <span class="text-red-500">*</span></label>
                    <input type="text" name="name" placeholder="Ví dụ: Phòng 01" required class="input input-sm input-bordered w-full bg-white text-xs">
                </div>
                <div>
                    <label class="block text-slate-600 mb-1">Loại phòng <span class="text-red-500">*</span></label>
                    <select name="room_type" class="select select-sm select-bordered w-full bg-white text-xs">
                        @foreach (\App\Enums\RoomType::cases() as $type)
                            <option value="{{ $type->value }}">{{ $type->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="createModal = false" class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 cursor-pointer">Hủy</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-[#1e5bf0] text-white font-semibold cursor-pointer">Lưu</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Sửa phòng chiếu (UC-35) -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
        <div @click.outside="editModal = null" class="w-full max-w-md bg-white rounded-2xl shadow-xl p-6 space-y-4 text-xs">
            <h3 class="text-sm font-bold text-slate-900">Sửa thông tin phòng chiếu</h3>
            <template x-if="editModal">
                <form method="POST" :action="`{{ url('admin/rooms') }}/${editModal.id}`" class="space-y-3">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-slate-600 mb-1">Tên phòng <span class="text-red-500">*</span></label>
                        <input type="text" name="name" x-model="editModal.name" required class="input input-sm input-bordered w-full bg-white text-xs">
                    </div>
                    <div>
                        <label class="block text-slate-600 mb-1">Loại phòng <span class="text-red-500">*</span></label>
                        <select name="room_type" x-model="editModal.room_type" class="select select-sm select-bordered w-full bg-white text-xs">
                            @foreach (\App\Enums\RoomType::cases() as $type)
                                <option value="{{ $type->value }}">{{ $type->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-slate-600 mb-1">Trạng thái</label>
                        <select name="status" x-model="editModal.status" class="select select-sm select-bordered w-full bg-white text-xs">
                            <option value="active">Hoạt động</option>
                            <option value="maintenance">Bảo trì</option>
                        </select>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="editModal = null" class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 cursor-pointer">Hủy</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-[#1e5bf0] text-white font-semibold cursor-pointer">Lưu</button>
                    </div>
                </form>
            </template>
        </div>
    </div>

    <!-- Modal Xóa phòng chiếu (UC-36) -->
    <div x-show="deleteTarget" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
        <div @click.outside="deleteTarget = null" class="w-full max-w-sm bg-white rounded-2xl shadow-xl p-6 space-y-4 text-xs">
            <h3 class="text-sm font-bold text-slate-900">Xác nhận xóa phòng chiếu</h3>
            <template x-if="deleteTarget">
                <div class="space-y-4">
                    <p class="text-slate-600">
                        Bạn có chắc muốn xóa <strong class="text-slate-900" x-text="deleteTarget.name"></strong> và toàn bộ sơ đồ ghế của phòng?
                    </p>
                    <form method="POST" :action="`{{ url('admin/rooms') }}/${deleteTarget.id}`" class="flex justify-end gap-2">
                        @csrf
                        @method('DELETE')
                        <button type="button" @click="deleteTarget = null" class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 cursor-pointer">Hủy</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-red-600 text-white font-semibold cursor-pointer">Đồng ý</button>
                    </form>
                </div>
            </template>
        </div>
    </div>
</div>
@endsection