@extends('layouts.admin')

@section('title', 'Khuyến mãi — PTFilm Admin')
@section('page_title', 'Quản lý Khuyến mãi')
@section('page_subtitle', 'Tạo, chỉnh sửa và theo dõi lượt sử dụng mã giảm giá (UC-49 → UC-51)')

@section('content')
<div class="space-y-5"
     x-data="{
        promotions: @js($promotions),
        modalOpen: false,
        editing: null,
        form: { code: '', name: '', discount_type: 'percent', discount_value: 15, min_order_amount: 100000, start_date: '2026-12-01', end_date: '2026-12-31', usage_limit: 200, used_count: 0, status: 'active' },
        openCreate() {
            this.editing = null;
            this.form = { code: '', name: '', discount_type: 'percent', discount_value: 15, min_order_amount: 100000, start_date: '2026-12-01', end_date: '2026-12-31', usage_limit: 200, used_count: 0, status: 'active' };
            this.modalOpen = true;
        },
        openEdit(p) {
            this.editing = p.id;
            this.form = { ...p };
            this.modalOpen = true;
        },
        save() {
            if (!this.form.code.trim()) return;
            this.form.code = this.form.code.toUpperCase();
            if (this.editing) {
                const idx = this.promotions.findIndex(p => p.id === this.editing);
                if (idx !== -1) this.promotions[idx] = { ...this.promotions[idx], ...this.form };
                showToast('Đã cập nhật mã khuyến mãi', 'success');
            } else {
                this.promotions.unshift({ ...this.form, id: Date.now() });
                showToast('Đã thêm mã khuyến mãi mới', 'success');
            }
            this.modalOpen = false;
        },
        remove(id) {
            this.promotions = this.promotions.filter(p => p.id !== id);
            showToast('Đã xóa mã khuyến mãi', 'info');
        }
     }">

    <div class="flex justify-end">
        <button @click="openCreate()" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#1e5bf0] hover:bg-blue-700 text-white text-xs font-semibold cursor-pointer">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Thêm khuyến mãi</span>
        </button>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table table-sm text-xs">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th>Mã KM</th>
                        <th>Tên chương trình</th>
                        <th>Mức giảm</th>
                        <th>Đơn tối thiểu</th>
                        <th>Thời gian</th>
                        <th>Đã dùng</th>
                        <th class="text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <template x-for="p in promotions" :key="p.id">
                        <tr>
                            <td><span class="px-2 py-0.5 rounded bg-red-50 text-red-700 font-bold" x-text="p.code"></span></td>
                            <td class="font-semibold text-slate-900" x-text="p.name"></td>
                            <td class="font-bold text-slate-800" x-text="p.discount_type === 'percent' ? (p.discount_value + '%') : formatVnd(p.discount_value)"></td>
                            <td class="text-slate-600" x-text="formatVnd(p.min_order_amount)"></td>
                            <td class="text-slate-600" x-text="p.start_date + ' → ' + p.end_date"></td>
                            <td class="text-slate-700 font-medium" x-text="p.used_count + ' / ' + p.usage_limit"></td>
                            <td class="text-right space-x-1.5">
                                <button @click="openEdit(p)" class="px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium cursor-pointer">Sửa</button>
                                <button @click="remove(p.id)" class="px-2.5 py-1 rounded bg-red-50 hover:bg-red-100 text-red-600 font-medium cursor-pointer">Xóa</button>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal -->
    <div x-show="modalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
        <div @click.outside="modalOpen = false" class="w-full max-w-md bg-white rounded-2xl shadow-xl p-6 space-y-4 text-xs">
            <h3 class="text-sm font-bold text-slate-900" x-text="editing ? 'Sửa mã khuyến mãi' : 'Thêm mã khuyến mãi'"></h3>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-slate-600 mb-1">Mã giảm giá</label>
                    <input type="text" x-model="form.code" class="input input-sm input-bordered w-full bg-white text-xs uppercase">
                </div>
                <div>
                    <label class="block text-slate-600 mb-1">Loại giảm</label>
                    <select x-model="form.discount_type" class="select select-sm select-bordered w-full bg-white text-xs">
                        <option value="percent">Theo phần trăm (%)</option>
                        <option value="fixed">Số tiền cố định (VNĐ)</option>
                    </select>
                </div>
                <div class="col-span-2">
                    <label class="block text-slate-600 mb-1">Tên chương trình</label>
                    <input type="text" x-model="form.name" class="input input-sm input-bordered w-full bg-white text-xs">
                </div>
                <div>
                    <label class="block text-slate-600 mb-1">Giá trị giảm</label>
                    <input type="number" x-model.number="form.discount_value" class="input input-sm input-bordered w-full bg-white text-xs">
                </div>
                <div>
                    <label class="block text-slate-600 mb-1">Đơn tối thiểu</label>
                    <input type="number" x-model.number="form.min_order_amount" class="input input-sm input-bordered w-full bg-white text-xs">
                </div>
                <div>
                    <label class="block text-slate-600 mb-1">Ngày bắt đầu</label>
                    <input type="date" x-model="form.start_date" class="input input-sm input-bordered w-full bg-white text-xs">
                </div>
                <div>
                    <label class="block text-slate-600 mb-1">Ngày kết thúc</label>
                    <input type="date" x-model="form.end_date" class="input input-sm input-bordered w-full bg-white text-xs">
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button @click="modalOpen = false" class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 cursor-pointer">Hủy</button>
                <button @click="save()" class="px-4 py-2 rounded-lg bg-[#1e5bf0] text-white font-semibold cursor-pointer">Lưu</button>
            </div>
        </div>
    </div>
</div>
@endsection
