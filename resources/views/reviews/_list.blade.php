<div class="space-y-3"
     x-data="{
        editModal: false,
        editAction: '',
        editRating: 5,
        editComment: '',
        deleteModal: false,
        deleteAction: '',
        openEdit(action, rating, comment) {
            this.editAction = action;
            this.editRating = rating;
            this.editComment = comment || '';
            this.editModal = true;
        },
        openDelete(action) {
            this.deleteAction = action;
            this.deleteModal = true;
        }
     }">

    @forelse ($reviews as $review)
        <div class="glass-panel rounded-2xl p-4 space-y-2">
            <div class="flex items-center justify-between gap-2 text-xs">
                <div class="flex items-center gap-2">
                    <span class="w-7 h-7 rounded-full bg-white/12 flex items-center justify-center text-[11px] font-bold text-white">
                        {{ mb_strtoupper(mb_substr($review->user?->name ?? 'K', 0, 1)) }}
                    </span>
                    <div>
                        <div class="font-semibold text-white">{{ $review->user?->name ?? 'Khách hàng' }}</div>
                        <div class="text-[10px] text-white/45">{{ $review->created_at?->format('d/m/Y H:i') }}</div>
                    </div>
                </div>
                <span class="px-2 py-0.5 rounded-full bg-amber-400/15 text-amber-400 font-bold text-[11px]">
                    ★ {{ $review->rating }}/5
                </span>
            </div>

            @if ($review->comment)
                <p class="text-xs text-white/80 leading-relaxed">{{ $review->comment }}</p>
            @endif

            @auth
                @php
                    $canUpdate = auth()->user()->can('update', $review);
                    $canDelete = auth()->user()->can('delete', $review);
                @endphp
                @if ($canUpdate || $canDelete)
                    <div class="flex items-center justify-end gap-3 pt-2 border-t border-white/6 text-[11px]">
                        @if ($canUpdate)
                            <button type="button"
                                    @click="openEdit(@js(route('reviews.update', $review)), {{ (int) $review->rating }}, @js($review->comment))"
                                    class="text-white/75 hover:text-white font-medium cursor-pointer">
                                Sửa
                            </button>
                        @endif
                        @if ($canDelete)
                            <button type="button"
                                    @click="openDelete(@js(route('reviews.destroy', $review)))"
                                    class="text-red-400 hover:text-red-300 font-medium cursor-pointer">
                                Xóa
                            </button>
                        @endif
                    </div>
                @endif
            @endauth
        </div>
    @empty
        <div class="glass-panel rounded-2xl p-6 text-center text-xs text-white/60">
            Chưa có đánh giá nào cho bộ phim này.
        </div>
    @endforelse

    @if ($reviews->hasPages())
        <div class="pt-2">
            {{ $reviews->links() }}
        </div>
    @endif

    <!-- Edit Review Modal -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-md">
        <div @click.outside="editModal = false" class="w-full max-w-md glass-dark rounded-3xl p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-bold text-white">Chỉnh sửa đánh giá</h3>
                <button type="button" @click="editModal = false" class="text-white/60 hover:text-white cursor-pointer">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            <form method="POST" :action="editAction" class="space-y-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="rating" :value="editRating">

                <div class="flex gap-2">
                    <template x-for="star in [1,2,3,4,5]" :key="star">
                        <button type="button" @click="editRating = star"
                                class="w-10 h-10 rounded-full text-xs font-bold transition cursor-pointer"
                                :class="editRating >= star ? 'bg-amber-400 text-black' : 'bg-white/10 text-white/60'"
                                x-text="star + '★'"></button>
                    </template>
                </div>

                <textarea name="comment" x-model="editComment" rows="4" maxlength="1000"
                          placeholder="Cập nhật bình luận của bạn..."
                          class="w-full rounded-2xl bg-black/50 border border-white/10 p-3.5 text-xs text-white placeholder:text-white/40 focus:outline-none"></textarea>

                <div class="flex justify-end gap-2">
                    <button type="button" @click="editModal = false" class="px-4 py-2 rounded-full bg-white/10 text-xs text-white/80 cursor-pointer">Hủy</button>
                    <button type="submit" class="btn-white-pill px-5 py-2 text-xs cursor-pointer">Lưu thay đổi</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div x-show="deleteModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-md">
        <div @click.outside="deleteModal = false" class="w-full max-w-sm glass-dark rounded-3xl p-6 space-y-4">
            <h3 class="text-sm font-bold text-white">Xác nhận xóa đánh giá</h3>
            <p class="text-xs text-white/70">Bạn có chắc muốn xóa đánh giá này không? Điểm trung bình của phim sẽ được tính lại tự động.</p>

            <form method="POST" :action="deleteAction" class="flex justify-end gap-2 pt-1">
                @csrf
                @method('DELETE')
                <button type="button" @click="deleteModal = false" class="px-4 py-2 rounded-full bg-white/10 text-xs text-white/80 cursor-pointer">Hủy</button>
                <button type="submit" class="px-5 py-2 rounded-full bg-red-500 hover:bg-red-600 text-xs font-semibold text-white cursor-pointer">Đồng ý xóa</button>
            </form>
        </div>
    </div>
</div>
