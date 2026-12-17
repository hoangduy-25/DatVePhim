<div class="glass-panel rounded-2xl p-5 space-y-4">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-base font-bold text-white">Đánh giá phim</h2>
            <p class="text-xs text-white/60 mt-0.5">
                @if ((float) $movie->avg_rating > 0)
                    Điểm trung bình: <strong class="text-amber-400">★ {{ number_format((float) $movie->avg_rating, 2) }}/5</strong> ({{ $movie->review_count }} đánh giá)
                @else
                    Chưa có đánh giá nào
                @endif
            </p>
        </div>
        <a href="{{ route('movies.reviews.index', $movie->slug) }}" class="text-xs text-white/65 hover:text-white transition">
            Xem tất cả
        </a>
    </div>

    @if ($canReview)
        <form method="POST" action="{{ route('movies.reviews.store', $movie->slug) }}"
              class="space-y-3 pt-2 border-t border-white/8"
              x-data="{ rating: {{ (int) old('rating', 5) }} }">
            @csrf
            <input type="hidden" name="rating" :value="rating">

            <div>
                <label class="block text-xs font-medium text-white/75 mb-2">Chọn số sao</label>
                <div class="flex items-center gap-2">
                    @foreach ([1, 2, 3, 4, 5] as $star)
                        <button type="button" @click="rating = {{ $star }}"
                                class="w-9 h-9 rounded-full text-xs font-bold transition cursor-pointer"
                                :class="rating >= {{ $star }} ? 'bg-amber-400 text-black' : 'bg-white/10 text-white/60 hover:bg-white/15'">
                            {{ $star }}★
                        </button>
                    @endforeach
                </div>
                @error('rating')
                    <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="review-comment" class="block text-xs font-medium text-white/75 mb-1.5">Nhận xét của bạn</label>
                <textarea id="review-comment" name="comment" rows="3" maxlength="1000"
                          placeholder="Chia sẻ cảm nhận sau khi xem phim (tối đa 1000 ký tự)..."
                          class="w-full rounded-xl bg-black/45 border border-white/10 p-3 text-xs text-white placeholder:text-white/40 focus:outline-none focus:border-white/30">{{ old('comment') }}</textarea>
                @error('comment')
                    <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end">
                <button type="submit" class="btn-white-pill px-5 py-2 text-xs cursor-pointer">
                    Gửi đánh giá
                </button>
            </div>
        </form>
    @else
        <div class="pt-3 border-t border-white/8 flex items-center justify-between gap-3 text-xs">
            <p class="text-white/65 leading-relaxed">{{ $reviewReason }}</p>
            @guest
                @if (Route::has('login'))
                    <a href="{{ route('login') }}" class="btn-white-pill px-4 py-1.5 text-xs shrink-0">Đăng nhập</a>
                @endif
            @endguest
        </div>
    @endif
</div>
