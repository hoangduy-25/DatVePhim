@extends('layouts.app')

@section('title', $movie['title'] . ' — PTFilm')

@section('content')
<div class="relative min-h-screen"
     x-data="{
        trailerOpen: false,
        liked: false,
        selectedCinema: '{{ $cinemas[0]['name'] }}',
        selectedDate: '2026-12-10',
        reviews: @js($reviews),
        reviewModal: false,
        editingId: null,
        formRating: 5,
        formComment: '',
        openNewReview() {
            this.editingId = null;
            this.formRating = 5;
            this.formComment = '';
            this.reviewModal = true;
        },
        openEditReview(rev) {
            this.editingId = rev.id;
            this.formRating = rev.rating;
            this.formComment = rev.comment;
            this.reviewModal = true;
        },
        saveReview() {
            if (!this.formComment.trim()) return;
            if (this.editingId) {
                const idx = this.reviews.findIndex(r => r.id === this.editingId);
                if (idx !== -1) {
                    this.reviews[idx].rating = this.formRating;
                    this.reviews[idx].comment = this.formComment;
                }
                showToast('Đã cập nhật đánh giá', 'success');
            } else {
                this.reviews.unshift({
                    id: Date.now(),
                    user_name: 'Nguyễn Minh Khôi',
                    is_mine: true,
                    rating: this.formRating,
                    comment: this.formComment,
                    created_at: '10/12/2026'
                });
                showToast('Đã gửi đánh giá', 'success');
            }
            this.reviewModal = false;
        },
        deleteReview(id) {
            this.reviews = this.reviews.filter(r => r.id !== id);
            showToast('Đã xóa đánh giá', 'info');
        }
     }">

    <!-- Full-Page Ambient Gradient Blur from Movie Backdrop -->
    <div class="fixed inset-0 z-0 pointer-events-none overflow-hidden">
        <img src="{{ $movie['backdrop_url'] }}" alt=""
             class="w-full h-full object-cover opacity-65 blur-[90px] scale-125 saturate-[1.8] brightness-90">
        <div class="absolute inset-0 bg-gradient-to-b from-black/25 via-black/40 to-black/65"></div>
    </div>

    <!-- Full-Bleed Atmospheric Hero (Extends edge-to-edge under left icon rail) -->
    <section class="relative z-10 md:-ml-16 md:pl-16 min-h-[540px] flex items-end overflow-hidden">
        <div class="absolute inset-0 hero-bottom-mask">
            <img src="{{ $movie['backdrop_url'] }}" alt="{{ $movie['title'] }}"
                 class="w-full h-full object-cover object-center">
            <div class="absolute inset-0 bg-gradient-to-r from-black/75 via-black/35 to-transparent"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-black/55 via-transparent to-black/20"></div>
        </div>

        <!-- Top-Right Bell -->
        <div class="absolute top-5 right-6 z-20">
            <a href="{{ route('bookings.index') }}" class="relative w-9.5 h-9.5 rounded-full bg-black/40 hover:bg-black/60 backdrop-blur-xl border border-white/12 flex items-center justify-center text-white transition">
                <i data-lucide="bell" class="w-4 h-4"></i>
                <span class="absolute -top-0.5 -right-0.5 w-4 h-4 rounded-full bg-white text-black text-[10px] font-bold flex items-center justify-center">1</span>
            </a>
        </div>

        <!-- Hero Content Grid -->
        <div class="relative z-10 w-full px-5 sm:px-10 pt-24 pb-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-end">
            <!-- Left Main Info -->
            <div class="lg:col-span-7 space-y-5">
                <div class="space-y-3">
                    @if(!empty($movie['logo_url']))
                        <img src="{{ $movie['logo_url'] }}" alt="{{ $movie['title'] }}"
                             class="max-h-24 sm:max-h-28 max-w-[320px] sm:max-w-[420px] object-contain object-left drop-shadow-[0_6px_24px_rgba(0,0,0,0.65)] {{ !empty($movie['logo_white']) ? 'brightness-0 invert' : '' }}">
                    @else
                        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white uppercase leading-[1.02]">
                            {{ $movie['title'] }}
                        </h1>
                    @endif
                    <div class="text-xs sm:text-sm text-white/80 font-medium">
                        {{ implode(' · ', $movie['genres']) }}
                    </div>
                </div>

                <!-- White Pill CTA + Circular Glass Actions -->
                <div class="flex flex-wrap items-center gap-2.5">
                    <a href="#showtimes" class="btn-white-pill px-7 h-11 inline-flex items-center gap-2 text-sm">
                        <i data-lucide="ticket" class="w-4 h-4"></i>
                        <span>Đặt vé ngay</span>
                    </a>
                    <button @click="trailerOpen = true" title="Xem trailer"
                            class="w-11 h-11 rounded-full btn-glass-pill flex items-center justify-center cursor-pointer">
                        <i data-lucide="play" class="w-4 h-4 fill-white"></i>
                    </button>
                    <button @click="liked = !liked; showToast(liked ? 'Đã lưu vào danh sách yêu thích' : 'Đã bỏ lưu', 'info')" title="Lưu phim"
                            class="w-11 h-11 rounded-full btn-glass-pill flex items-center justify-center cursor-pointer"
                            :class="liked ? 'text-amber-400' : 'text-white'">
                        <i data-lucide="bookmark" class="w-4 h-4"></i>
                    </button>
                    <button @click="openNewReview()" title="Viết đánh giá"
                            class="w-11 h-11 rounded-full btn-glass-pill flex items-center justify-center cursor-pointer">
                        <i data-lucide="message-square-plus" class="w-4 h-4"></i>
                    </button>
                </div>

                <!-- Metadata Badges -->
                <div class="flex flex-wrap items-center gap-2.5 text-xs text-white/80">
                    <span>{{ \Carbon\Carbon::parse($movie['release_date'])->format('Y') }}</span>
                    <span>{{ intdiv($movie['duration_minutes'], 60) }}h {{ $movie['duration_minutes'] % 60 }}m</span>
                    <span class="px-1.5 py-0.5 rounded border border-white/25 text-[11px] font-semibold text-white">{{ $movie['age_rating'] }}</span>
                    @if($movie['avg_rating'] > 0)
                        <span class="px-2 py-0.5 rounded bg-amber-400 text-black font-bold text-[11px]">★ {{ $movie['avg_rating'] }}</span>
                    @endif
                    <span class="px-2 py-0.5 rounded bg-white/12 text-white text-[11px] font-medium">{{ implode(' · ', $movie['formats']) }}</span>
                </div>

                <div class="text-xs text-white/75">
                    <span class="text-white/50">Đạo diễn:</span> <strong class="text-white font-semibold">{{ $movie['director'] }}</strong>
                </div>

                <p class="text-xs sm:text-sm text-white/80 leading-relaxed max-w-2xl">
                    {{ $movie['description'] }}
                </p>
            </div>

            <!-- Right Floating Glass Metadata Card -->
            <div class="lg:col-span-5 flex lg:justify-end">
                <div class="glass-panel rounded-2xl p-5 w-full max-w-xs space-y-2.5 text-xs">
                    <div class="flex justify-between gap-4">
                        <span class="text-white/50">Thời lượng</span>
                        <span class="text-white font-medium">{{ $movie['duration_minutes'] }} phút</span>
                    </div>
                    <div class="flex justify-between gap-4">
                        <span class="text-white/50">Quốc gia</span>
                        <span class="text-white font-medium">{{ $movie['country'] }}</span>
                    </div>
                    <div class="flex justify-between gap-4">
                        <span class="text-white/50">Khởi chiếu</span>
                        <span class="text-white font-medium">{{ \Carbon\Carbon::parse($movie['release_date'])->format('d/m/Y') }}</span>
                    </div>
                    <div class="flex justify-between gap-4">
                        <span class="text-white/50">Định dạng</span>
                        <span class="text-white font-medium">{{ implode(', ', $movie['formats']) }}</span>
                    </div>
                    <div class="flex justify-between gap-4">
                        <span class="text-white/50">Giá vé từ</span>
                        <span class="text-white font-semibold">75.000đ</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Cast Row -->
    <section class="relative z-10 px-5 sm:px-10 pt-6 space-y-4">
        <h2 class="text-base font-bold text-white">Diễn viên</h2>
        <div class="flex gap-5 overflow-x-auto no-scrollbar pb-2">
            @foreach($castMembers as $actor)
                <div class="shrink-0 w-20 text-center space-y-2">
                    <img src="{{ $actor['photo'] }}" alt="{{ $actor['name'] }}"
                         class="w-20 h-20 rounded-full object-cover bg-white/8 ring-1 ring-white/12">
                    <div class="text-[11px] font-medium text-white/85 line-clamp-1">{{ $actor['name'] }}</div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Showtimes + Reviews Section -->
    <section id="showtimes" class="relative z-10 px-5 sm:px-10 pt-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Showtimes Picker -->
        <div class="lg:col-span-8 space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <h2 class="text-base font-bold text-white">Lịch chiếu theo rạp</h2>
                <div class="flex flex-wrap gap-2">
                    @foreach($cinemas as $c)
                        <button @click="selectedCinema = '{{ $c['name'] }}'"
                                class="px-4 py-1.5 rounded-full text-xs font-medium transition cursor-pointer"
                                :class="selectedCinema === '{{ $c['name'] }}' ? 'bg-white text-black font-semibold' : 'bg-white/8 text-white/70 hover:bg-white/15 hover:text-white'">
                            {{ $c['name'] }}
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Date Capsules -->
            <div class="flex gap-2.5 overflow-x-auto no-scrollbar pb-1">
                @foreach([
                    ['date' => '2026-12-10', 'dow' => 'T5', 'day' => '10/12'],
                    ['date' => '2026-12-11', 'dow' => 'T6', 'day' => '11/12'],
                    ['date' => '2026-12-12', 'dow' => 'T7', 'day' => '12/12'],
                    ['date' => '2026-12-13', 'dow' => 'CN', 'day' => '13/12'],
                ] as $d)
                    <button @click="selectedDate = '{{ $d['date'] }}'"
                            class="px-5 py-2.5 rounded-2xl text-center shrink-0 transition cursor-pointer"
                            :class="selectedDate === '{{ $d['date'] }}' ? 'bg-white text-black' : 'glass-panel text-white/75 hover:bg-white/12'">
                        <div class="text-[11px] opacity-70">{{ $d['dow'] }}</div>
                        <div class="text-xs font-bold mt-0.5">{{ $d['day'] }}</div>
                    </button>
                @endforeach
            </div>

            <!-- Time Slots Glass Card -->
            <div class="glass-panel rounded-2xl p-5 space-y-5">
                <div class="flex items-center justify-between text-xs border-b border-white/8 pb-3">
                    <span class="font-semibold text-white" x-text="selectedCinema"></span>
                    <span class="text-white/55">Chọn giờ để vào sơ đồ ghế</span>
                </div>

                <div class="space-y-4">
                    <div class="space-y-2.5">
                        <div class="text-xs font-semibold text-white/70">2D · Phụ đề Việt</div>
                        <div class="flex flex-wrap gap-2.5">
                            <button disabled class="px-4 py-2 rounded-full bg-white/4 text-white/30 text-xs line-through cursor-not-allowed">13:45</button>
                            <a href="{{ route('bookings.create', 1002) }}" class="px-5 py-2 rounded-full bg-white/10 hover:bg-white hover:text-black text-white text-xs font-semibold transition">17:15 · 75K</a>
                            <a href="{{ route('bookings.create', 1002) }}" class="px-5 py-2 rounded-full bg-white/10 hover:bg-white hover:text-black text-white text-xs font-semibold transition">21:15 · 75K</a>
                        </div>
                    </div>

                    <div class="space-y-2.5">
                        <div class="text-xs font-semibold text-amber-300">IMAX · Dolby Atmos</div>
                        <div class="flex flex-wrap gap-2.5">
                            <a href="{{ route('bookings.create', 1001) }}" class="px-5 py-2 rounded-full bg-white/12 hover:bg-white hover:text-black border border-white/15 text-white text-xs font-semibold transition">19:30 · 85K</a>
                            <a href="{{ route('bookings.create', 1001) }}" class="px-5 py-2 rounded-full bg-white/12 hover:bg-white hover:text-black border border-white/15 text-white text-xs font-semibold transition">20:30 · 85K</a>
                            <a href="{{ route('bookings.create', 1003) }}" class="px-5 py-2 rounded-full bg-white/12 hover:bg-white hover:text-black border border-white/15 text-white text-xs font-semibold transition">22:15 · 85K</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reviews -->
        <div class="lg:col-span-4 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-bold text-white">Đánh giá phim</h2>
                <button @click="openNewReview()" class="text-xs font-medium text-white/75 hover:text-white underline underline-offset-4 cursor-pointer">+ Viết đánh giá</button>
            </div>

            <div class="space-y-3">
                <template x-for="rev in reviews" :key="rev.id">
                    <div class="glass-panel rounded-2xl p-4 space-y-2">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-semibold text-white" x-text="rev.user_name"></span>
                            <span class="text-amber-400 font-semibold" x-text="'★ ' + rev.rating + '/5'"></span>
                        </div>
                        <p class="text-xs text-white/70 leading-relaxed" x-text="rev.comment"></p>
                        <div class="flex items-center justify-between text-[11px] text-white/45 pt-1">
                            <span x-text="rev.created_at"></span>
                            <template x-if="rev.is_mine">
                                <div class="flex gap-3">
                                    <button @click="openEditReview(rev)" class="text-white/75 hover:text-white cursor-pointer">Sửa</button>
                                    <button @click="deleteReview(rev.id)" class="text-red-400 hover:text-red-300 cursor-pointer">Xóa</button>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </section>

    <!-- Trailer Modal -->
    <div x-show="trailerOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/85 backdrop-blur-md">
        <div @click.outside="trailerOpen = false" class="w-full max-w-3xl glass-dark rounded-3xl overflow-hidden shadow-2xl">
            <div class="px-5 py-3.5 flex items-center justify-between border-b border-white/8">
                <span class="text-sm font-semibold text-white">{{ $movie['title'] }} — Trailer</span>
                <button @click="trailerOpen = false" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center text-white cursor-pointer">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
            <div class="aspect-video bg-black">
                <template x-if="trailerOpen">
                    <iframe class="w-full h-full" src="{{ $movie['trailer_url'] }}" frameborder="0" allowfullscreen></iframe>
                </template>
            </div>
        </div>
    </div>

    <!-- Review Modal -->
    <div x-show="reviewModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-md">
        <div @click.outside="reviewModal = false" class="w-full max-w-md glass-dark rounded-3xl p-6 space-y-4">
            <h3 class="text-sm font-bold text-white" x-text="editingId ? 'Sửa đánh giá' : 'Viết đánh giá'"></h3>
            <div class="flex gap-2">
                <template x-for="star in [1,2,3,4,5]" :key="star">
                    <button type="button" @click="formRating = star"
                            class="w-10 h-10 rounded-full text-xs font-bold transition cursor-pointer"
                            :class="formRating >= star ? 'bg-white text-black' : 'bg-white/10 text-white/60'"
                            x-text="star + '★'"></button>
                </template>
            </div>
            <textarea x-model="formComment" rows="4" placeholder="Chia sẻ cảm nhận về bộ phim..."
                      class="w-full rounded-2xl bg-black/50 border border-white/10 p-3.5 text-xs text-white placeholder:text-white/40 focus:outline-none"></textarea>
            <div class="flex justify-end gap-2">
                <button @click="reviewModal = false" class="px-4 py-2 rounded-full bg-white/10 text-xs text-white/80 cursor-pointer">Hủy</button>
                <button @click="saveReview()" class="btn-white-pill px-5 py-2 text-xs cursor-pointer">Lưu</button>
            </div>
        </div>
    </div>
</div>
@endsection
