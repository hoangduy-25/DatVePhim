@extends('layouts.admin')

@section('title', 'Combo bắp nước — PTFilm Admin')
@section('page_title', 'Quản lý Combo bắp nước')
@section('page_subtitle', 'Danh sách, thêm mới, chỉnh sửa và xóa combo (UC-45 → UC-48)')

@section('content')
<div class="space-y-5"
     x-data="{
        combos: @js($combos),
        modalOpen: false,
        editing: null,
        form: { name: '', description: '', price: 89000, status: 'active' },
        openCreate() {
            this.editing = null;
            this.form = { name: '', description: '', price: 89000, status: 'active' };
            this.modalOpen = true;
        },
        openEdit(c) {
            this.editing = c.id;
            this.form = { ...c };
            this.modalOpen = true;
        },
        save() {
            if (!this.form.name.trim()) return;
            if (this.editing) {
                const idx = this.combos.findIndex(c => c.id === this.editing);
                if (idx !== -1) this.combos[idx] = { ...this.combos[idx], ...this.form };
                showToast('Đã cập nhật combo', 'success');
            } else {
                this.combos.push({ ...this.form, id: Date.now(), image_url: 'https://images.unsplash.com/photo-1585647347483-22b66260dfff?auto=format&fit=crop&w=400&q=80' });
                showToast('Đã thêm combo mới', 'success');
            }
            this.modalOpen = false;
        },
        remove(id) {
            this.combos = this.combos.filter(c => c.id !== id);
            showToast('Đã xóa combo', 'info');
        }
     }">

    <div class="flex justify-end">
        <button @click="openCreate()" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#1e5bf0] hover:bg-blue-700 text-white text-xs font-semibold cursor-pointer">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Thêm combo</span>
        </button>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <template x-for="c in combos" :key="c.id">
            <div class="bg-white rounded-xl border border-slate-200 overflow-hidden flex flex-col">
                <img :src="c.image_url" :alt="c.name" class="w-full h-36 object-cover bg-slate-100">
                <div class="p-4 flex-1 flex flex-col justify-between gap-3">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="text-sm font-bold text-slate-900" x-text="c.name"></h3>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700" x-text="c.status === 'active' ? 'Đang bán' : 'Tạm ngưng'"></span>
                        </div>
                        <p class="text-xs text-slate-500 mt-1" x-text="c.description"></p>
                        <div class="text-sm font-extrabold text-slate-900 mt-2" x-text="formatVnd(c.price)"></div>
                    </div>
                    <div class="flex gap-2 pt-2 border-t border-slate-100 text-xs">
                        <button @click="openEdit(c)" class="flex-1 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium cursor-pointer">Sửa</button>
                        <button @click="remove(c.id)" class="flex-1 py-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 font-medium cursor-pointer">Xóa</button>
                    </div>
                </div>
            </div>
        </template>
    </div>

    <!-- Modal -->
    <div x-show="modalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
        <div @click.outside="modalOpen = false" class="w-full max-w-md bg-white rounded-2xl shadow-xl p-6 space-y-4 text-xs">
            <h3 class="text-sm font-bold text-slate-900" x-text="editing ? 'Cập nhật combo' : 'Thêm combo mới'"></h3>
            <div class="space-y-3">
                <div>
                    <label class="block text-slate-600 mb-1">Tên combo</label>
                    <input type="text" x-model="form.name" class="input input-sm input-bordered w-full bg-white text-xs">
                </div>
                <div>
                    <label class="block text-slate-600 mb-1">Mô tả</label>
                    <textarea x-model="form.description" rows="2" class="textarea textarea-bordered w-full bg-white text-xs"></textarea>
                </div>
                <div>
                    <label class="block text-slate-600 mb-1">Giá bán (VNĐ)</label>
                    <input type="number" x-model.number="form.price" class="input input-sm input-bordered w-full bg-white text-xs">
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button @click="modalOpen = false" class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 cursor-pointer">Hủy</button>
                <button @click="save()" class="px-4 py-2 rounded-lg bg-[#1e5bf0] text-white font-semibold cursor-pointer">Lưu combo</button>
            </div>
        </div>
    </div>
</div>
@endsection
