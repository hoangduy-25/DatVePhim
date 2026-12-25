@extends('layouts.admin')

@section('title', 'Quản lý Cụm rạp — PTFilm Admin')
@section('page_title', 'Quản lý Cụm rạp')
@section('page_subtitle', 'Thêm, sửa, xóa cụm rạp và truy cập danh sách phòng chiếu (UC-31 → UC-33)')

@section('content')
<div class="space-y-5"
     x-data="{
        createModal: false,
        editModal: null,
        deleteTarget: null,
        openEdit(cinema) {
            this.editModal = { ...cinema };
        }
     }">

    @if ($errors->any())
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-xs text-red-700 space-y-1">
            <div class="font-bold">Vui lòng kiểm tra lại dữ liệu:</div>
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Toolbar -->
    <div class="bg-white rounded-xl border border-slate-200 p-4 flex items-center justify-between">
        <div class="text-xs text-slate-600">
            Tổng số cụm rạp: <span class="font-bold text-slate-900">{{ $cinemas->count() }}</span>
        </div>
        <button @click="createModal = true"
                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#1e5bf0] hover:bg-blue-700 text-white text-xs font-semibold cursor-pointer">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Thêm cụm rạp</span>
        </button>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table table-sm text-xs">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th>Tên cụm rạp</th>
                        <th>Địa chỉ</th>
                        <th>Thành phố</th>
                        <th>Điện thoại</th>
                        <th>Số phòng</th>
                        <th>Trạng thái</th>
                        <th class="text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($cinemas as $cinema)
                        <tr>
                            <td class="font-bold text-slate-900">{{ $cinema->name }}</td>
                            <td class="text-slate-600">{{ $cinema->address }}</td>
                            <td class="text-slate-700 font-medium">{{ $cinema->city }}</td>
                            <td class="text-slate-600">{{ $cinema->phone ?: '—' }}</td>
                            <td>
                                <a href="{{ route('admin.rooms.index', $cinema) }}"
                                   class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-blue-50 text-[#1e5bf0] font-semibold hover:bg-blue-100">
                                    <span>{{ $cinema->rooms_count }} phòng</span>
                                    <i data-lucide="arrow-right" class="w-3 h-3"></i>
                                </a>
                            </td>
                            <td>
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $cinema->status === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $cinema->status === 'active' ? 'Hoạt động' : 'Ngừng hoạt động' }}
                                </span>
                            </td>
                            <td class="text-right space-x-1.5 whitespace-nowrap">
                                <a href="{{ route('admin.rooms.index', $cinema) }}"
                                   class="px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium">
                                    Phòng chiếu
                                </a>
                                <button @click="openEdit(@js($cinema))"
                                        class="px-2.5 py-1 rounded bg-amber-50 hover:bg-amber-100 text-amber-700 font-medium cursor-pointer">
                                    Sửa
                                </button>
                                <button @click="deleteTarget = @js($cinema)"
                                        class="px-2.5 py-1 rounded bg-red-50 hover:bg-red-100 text-red-600 font-medium cursor-pointer">
                                    Xóa
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-8 text-slate-400">Chưa có cụm rạp nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Thêm cụm rạp (UC-31) -->
    <div x-show="createModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
        <div @click.outside="createModal = false" class="w-full max-w-md bg-white rounded-2xl shadow-xl p-6 space-y-4 text-xs">
            <h3 class="text-sm font-bold text-slate-900">Thêm cụm rạp mới</h3>
            <form method="POST" action="{{ route('admin.cinemas.store') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-slate-600 mb-1">Tên cụm rạp <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="input input-sm input-bordered w-full bg-white text-xs">
                </div>
                <div>
                    <label class="block text-slate-600 mb-1">Địa chỉ <span class="text-red-500">*</span></label>
                    <input type="text" name="address" value="{{ old('address') }}" required class="input input-sm input-bordered w-full bg-white text-xs">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-slate-600 mb-1">Thành phố <span class="text-red-500">*</span></label>
                        <input type="text" name="city" value="{{ old('city') }}" required class="input input-sm input-bordered w-full bg-white text-xs">
                    </div>
                    <div>
                        <label class="block text-slate-600 mb-1">Số điện thoại</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" class="input input-sm input-bordered w-full bg-white text-xs">
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="createModal = false" class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 cursor-pointer">Hủy</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-[#1e5bf0] text-white font-semibold cursor-pointer">Lưu</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Sửa cụm rạp (UC-32) -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
        <div @click.outside="editModal = null" class="w-full max-w-md bg-white rounded-2xl shadow-xl p-6 space-y-4 text-xs">
            <h3 class="text-sm font-bold text-slate-900">Sửa thông tin cụm rạp</h3>
            <template x-if="editModal">
                <form method="POST" :action="`{{ url('admin/cinemas') }}/${editModal.id}`" class="space-y-3">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-slate-600 mb-1">Tên cụm rạp <span class="text-red-500">*</span></label>
                        <input type="text" name="name" x-model="editModal.name" required class="input input-sm input-bordered w-full bg-white text-xs">
                    </div>
                    <div>
                        <label class="block text-slate-600 mb-1">Địa chỉ <span class="text-red-500">*</span></label>
                        <input type="text" name="address" x-model="editModal.address" required class="input input-sm input-bordered w-full bg-white text-xs">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-slate-600 mb-1">Thành phố <span class="text-red-500">*</span></label>
                            <input type="text" name="city" x-model="editModal.city" required class="input input-sm input-bordered w-full bg-white text-xs">
                        </div>
                        <div>
                            <label class="block text-slate-600 mb-1">Số điện thoại</label>
                            <input type="text" name="phone" x-model="editModal.phone" class="input input-sm input-bordered w-full bg-white text-xs">
                        </div>
                    </div>
                    <div>
                        <label class="block text-slate-600 mb-1">Trạng thái</label>
                        <select name="status" x-model="editModal.status" class="select select-sm select-bordered w-full bg-white text-xs">
                            <option value="active">Hoạt động</option>
                            <option value="inactive">Ngừng hoạt động</option>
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

    <!-- Modal Xác nhận xóa cụm rạp (UC-33) -->
    <div x-show="deleteTarget" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
        <div @click.outside="deleteTarget = null" class="w-full max-w-sm bg-white rounded-2xl shadow-xl p-6 space-y-4 text-xs">
            <h3 class="text-sm font-bold text-slate-900">Xác nhận xóa cụm rạp</h3>
            <template x-if="deleteTarget">
                <div class="space-y-4">
                    <p class="text-slate-600">
                        Bạn có chắc chắn muốn xóa cụm rạp <strong class="text-slate-900" x-text="deleteTarget.name"></strong>?
                        Tất cả phòng chiếu thuộc rạp này cũng sẽ bị xóa.
                    </p>
                    <form method="POST" :action="`{{ url('admin/cinemas') }}/${deleteTarget.id}`" class="flex justify-end gap-2">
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