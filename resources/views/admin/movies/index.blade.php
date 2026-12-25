@extends('layouts.admin')

@section('title', 'Quản lý Phim — PTFilm Admin')
@section('page_title', 'Quản lý Phim')
@section('page_subtitle', 'Danh sách, thêm mới, chỉnh sửa và đổi trạng thái phim (UC-26 → UC-30)')

@section('content')
<div class="space-y-5"
     x-data="{
        movies: @js($movies),
          storeUrl: @js(route('admin.movies.store')),
          updateUrl: @js(route('admin.movies.update', ['movie' => '__movie__'])),
          toggleStatusUrl: @js(route('admin.movies.toggle-status', ['movie' => '__movie__'])),
        keyword: '',
        statusFilter: 'all',
        modalOpen: false,
        editing: null,
          posterFile: null,
          saving: false,
        form: { title: '', genre: '', duration_minutes: 120, director: '', country: 'Việt Nam', age_rating: 'T13', release_date: '2026-12-20', status: 'now_showing' },
        get filtered() {
            return this.movies.filter(m => {
                if (this.keyword && !m.title.toLowerCase().includes(this.keyword.toLowerCase())) return false;
                if (this.statusFilter !== 'all' && m.status !== this.statusFilter) return false;
                return true;
            });
        },
        openCreate() {
            this.editing = null;
            this.form = { title: '', genre: 'Hành động', duration_minutes: 120, director: '', country: 'Việt Nam', age_rating: 'T13', release_date: '2026-12-20', status: 'now_showing' };
            this.posterFile = null;
            this.$refs.posterInput.value = '';
            this.modalOpen = true;
        },
        openEdit(m) {
            this.editing = m.id;
            this.form = { ...m };
            this.posterFile = null;
            this.$refs.posterInput.value = '';
            this.modalOpen = true;
        },
        async saveMovie() {
            if (!this.form.title.trim() || this.saving) return;
            this.saving = true;
            const formData = new FormData();
            ['title', 'genre', 'duration_minutes', 'director', 'country', 'age_rating', 'release_date', 'status']
                .forEach((field) => formData.append(field, this.form[field] ?? ''));
            if (this.posterFile) formData.append('poster', this.posterFile);

            const isEditing = this.editing !== null;
            if (isEditing) formData.append('_method', 'PUT');

            try {
                const response = await fetch(isEditing ? this.updateUrl.replace('__movie__', this.editing) : this.storeUrl, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                    },
                    body: formData
                });
                const payload = await response.json();
                if (!response.ok) {
                    throw new Error(Object.values(payload.errors || {}).flat()[0] || payload.message || 'Không thể lưu phim.');
                }

                if (isEditing) {
                    const index = this.movies.findIndex((movie) => movie.id === this.editing);
                    if (index !== -1) this.movies[index] = payload.movie;
                } else {
                    this.movies.unshift(payload.movie);
                }

                showToast(payload.message, 'success');
                this.modalOpen = false;
            } catch (error) {
                showToast(error.message || 'Không thể lưu phim.', 'error');
            } finally {
                this.saving = false;
            }
        },
        async toggleStop(movie) {
            try {
                const response = await fetch(this.toggleStatusUrl.replace('__movie__', movie.id), {
                    method: 'PATCH',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                    }
                });
                const payload = await response.json();
                if (!response.ok) throw new Error(payload.message || 'Không thể đổi trạng thái phim.');
                movie.status = payload.status;
                showToast(payload.message, 'success');
            } catch (error) {
                showToast(error.message || 'Không thể đổi trạng thái phim.', 'error');
            }
        }
     }">

    <!-- Toolbar -->
    <div class="bg-white rounded-xl border border-slate-200 p-4 flex flex-col sm:flex-row gap-3 justify-between">
        <div class="flex flex-1 gap-2.5">
            <input type="text" x-model="keyword" placeholder="Tìm theo tên phim..."
                   class="input input-sm input-bordered w-full sm:max-w-xs text-xs bg-white">
            <select x-model="statusFilter" class="select select-sm select-bordered text-xs bg-white">
                <option value="all">Tất cả trạng thái</option>
                <option value="now_showing">Đang chiếu</option>
                <option value="coming_soon">Sắp chiếu</option>
                <option value="ended">Ngừng chiếu</option>
            </select>
        </div>
        <button @click="openCreate()"
                class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-lg bg-[#1e5bf0] hover:bg-blue-700 text-white text-xs font-semibold cursor-pointer">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Thêm phim mới</span>
        </button>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table table-sm text-xs">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th>Phim</th>
                        <th>Thể loại</th>
                        <th>Thời lượng</th>
                        <th>Độ tuổi</th>
                        <th>Khởi chiếu</th>
                        <th>Trạng thái</th>
                        <th class="text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <template x-for="m in filtered" :key="m.id">
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <img :src="m.poster_url" class="w-9 h-12 rounded object-cover shrink-0 bg-slate-200">
                                    <div>
                                        <div class="font-bold text-slate-900" x-text="m.title"></div>
                                        <div class="text-[11px] text-slate-500" x-text="m.director + ' · ' + m.country"></div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-slate-600" x-text="m.genre"></td>
                            <td class="text-slate-600" x-text="m.duration_minutes + ' phút'"></td>
                            <td><span class="px-2 py-0.5 rounded bg-slate-100 font-bold text-slate-700" x-text="m.age_rating"></span></td>
                            <td class="text-slate-600" x-text="m.release_date"></td>
                            <td>
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold"
                                      :class="{
                                        'bg-emerald-50 text-emerald-700': m.status === 'now_showing',
                                        'bg-blue-50 text-blue-700': m.status === 'coming_soon',
                                        'bg-slate-100 text-slate-500': m.status === 'ended'
                                      }"
                                      x-text="m.status === 'now_showing' ? 'Đang chiếu' : (m.status === 'coming_soon' ? 'Sắp chiếu' : 'Ngừng chiếu')"></span>
                            </td>
                            <td class="text-right space-x-1.5">
                                <button @click="openEdit(m)" class="px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium cursor-pointer">Sửa</button>
                                <button @click="toggleStop(m)"
                                        class="px-2.5 py-1 rounded font-medium cursor-pointer"
                                        :class="m.status === 'ended' ? 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' : 'bg-red-50 text-red-600 hover:bg-red-100'"
                                        x-text="m.status === 'ended' ? 'Mở chiếu' : 'Ngừng chiếu'"></button>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Add/Edit Movie -->
    <div x-show="modalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
        <div @click.outside="modalOpen = false" class="w-full max-w-lg bg-white rounded-2xl shadow-xl p-6 space-y-4 text-xs">
            <div class="flex items-center justify-between pb-2 border-b border-slate-200">
                <h3 class="text-sm font-bold text-slate-900" x-text="editing ? 'Cập nhật phim' : 'Thêm phim mới'"></h3>
                <button @click="modalOpen = false" class="text-slate-400 hover:text-slate-700 cursor-pointer"><i data-lucide="x" class="w-4 h-4"></i></button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div class="sm:col-span-2">
                    <label class="block text-slate-600 font-medium mb-1">Tên phim</label>
                    <input type="text" x-model="form.title" class="input input-sm input-bordered w-full text-xs bg-white">
                </div>
                <div>
                    <label class="block text-slate-600 font-medium mb-1">Thể loại</label>
                    <input type="text" x-model="form.genre" class="input input-sm input-bordered w-full text-xs bg-white">
                </div>
                <div>
                    <label class="block text-slate-600 font-medium mb-1">Đạo diễn</label>
                    <input type="text" x-model="form.director" class="input input-sm input-bordered w-full text-xs bg-white">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-slate-600 font-medium mb-1">Poster phim</label>
                    <input x-ref="posterInput" type="file" accept="image/jpeg,image/png,image/webp"
                           @change="posterFile = $event.target.files[0] || null"
                           class="file-input file-input-sm file-input-bordered w-full bg-white text-xs">
                    <p x-show="form.poster_url" class="mt-1 text-[11px] text-slate-500">Chọn ảnh mới để thay poster hiện tại.</p>
                </div>
                <div>
                    <label class="block text-slate-600 font-medium mb-1">Thời lượng (phút)</label>
                    <input type="number" x-model="form.duration_minutes" class="input input-sm input-bordered w-full text-xs bg-white">
                </div>
                <div>
                    <label class="block text-slate-600 font-medium mb-1">Độ tuổi</label>
                    <select x-model="form.age_rating" class="select select-sm select-bordered w-full text-xs bg-white">
                        <option value="P">P</option>
                        <option value="K">K</option>
                        <option value="T13">T13</option>
                        <option value="T16">T16</option>
                        <option value="T18">T18</option>
                    </select>
                </div>
                <div>
                    <label class="block text-slate-600 font-medium mb-1">Ngày khởi chiếu</label>
                    <input type="date" x-model="form.release_date" class="input input-sm input-bordered w-full text-xs bg-white">
                </div>
                <div>
                    <label class="block text-slate-600 font-medium mb-1">Trạng thái</label>
                    <select x-model="form.status" class="select select-sm select-bordered w-full text-xs bg-white">
                        <option value="now_showing">Đang chiếu</option>
                        <option value="coming_soon">Sắp chiếu</option>
                        <option value="ended">Ngừng chiếu</option>
                    </select>
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button @click="modalOpen = false" class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 font-medium cursor-pointer">Hủy</button>
                <button @click="saveMovie()" :disabled="saving"
                    class="px-4 py-2 rounded-lg bg-[#1e5bf0] text-white font-semibold cursor-pointer disabled:opacity-60"
                    x-text="saving ? 'Đang lưu...' : 'Lưu phim'"></button>
            </div>
        </div>
    </div>
</div>
@endsection