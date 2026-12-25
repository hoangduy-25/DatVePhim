@extends('layouts.app')

@section('title', 'PTFilm — Đặt vé xem phim')

@section('content')
<div class="relative min-h-screen"
     x-data="{
        allMovies: @js($allMovies),
        nowShowing: @js($nowShowing),
        comingSoon: @js($comingSoon),
        heroIdx: 3,
        genre: 'all',
        genreOpen: false,
        genresList: [
            { value: 'all', label: 'Tất cả thể loại' },
            { value: 'Hành động', label: 'Hành động' },
            { value: 'Hoạt hình', label: 'Hoạt hình' },
            { value: 'Khoa học viễn tưởng', label: 'Khoa học viễn tưởng' },
            { value: 'Kinh dị', label: 'Kinh dị' },
            { value: 'Lịch sử', label: 'Lịch sử & Tâm lý' }
        ],
        rowTab: 'now_showing',
        topTab: 'today',
        searchQuery: '',
        trailerOpen: false,

        get heroMovie() {
            return this.allMovies[this.heroIdx] || this.allMovies[0];
        },
        get activeGenreLabel() {
            return (this.genresList.find(g => g.value === this.genre) || this.genresList[0]).label;
        },
        get spotlightMovies() {
            const list = [];
            for (let i = 1; i <= 3; i++) {
                const idx = (this.heroIdx + i) % this.allMovies.length;
                list.push({ idx, movie: this.allMovies[idx] });
            }
            return list;
        },
        get topPickMovies() {
            const base = this.rowTab === 'now_showing' ? this.nowShowing : this.comingSoon;
            if (this.genre === 'all') return base;
            const filtered = base.filter(m => m.genres.includes(this.genre));
            return filtered.length ? filtered : base;
        },
        get top10Movies() {
            return this.topTab === 'today' ? this.allMovies : [...this.allMovies].reverse();
        },
        goSearch() {
            const q = this.searchQuery.trim();
            window.location.href = q ? ('{{ route('movies.index') }}?q=' + encodeURIComponent(q)) : '{{ route('movies.index') }}';
        },
        scrollRow(refName, dir) {
            const el = this.$refs[refName];
            if (el) el.scrollBy({ left: dir * 480, behavior: 'smooth' });
        }
     }">

    <!-- Rich Full-Page Ambient Gradient Blur (z-0 sits ABOVE body bg, BELOW z-10 content & z-40 rail) -->
    <div class="fixed inset-0 z-0 pointer-events-none overflow-hidden">
        <img :src="heroMovie.backdrop_url" alt=""
             class="w-full h-full object-cover opacity-70 blur-[90px] scale-125 saturate-[1.85] brightness-90 transition-all duration-700">
        <div class="absolute inset-0 bg-gradient-to-b from-black/20 via-black/35 to-black/60"></div>
    </div>

    <!-- Full-Bleed Hero Banner (Extends edge-to-edge under left icon rail) -->
    <section class="relative z-10 md:-ml-16 md:pl-16 min-h-[520px] sm:min-h-[580px] flex flex-col justify-between overflow-hidden">
        <!-- Hero Backdrop Image with Smooth Bottom Mask -->
        <div class="absolute inset-0 -z-0 hero-bottom-mask">
            <img :src="heroMovie.backdrop_url" :alt="heroMovie.title"
                 class="w-full h-full object-cover object-center transition-all duration-500">
            <div class="absolute inset-0 bg-gradient-to-r from-black/55 via-black/15 to-black/45"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-black/25"></div>
        </div>

        <!-- Top-Right Floating Search Pill & Notification -->
        <div class="relative z-20 flex items-center justify-end gap-2.5 px-5 sm:px-8 pt-5">
            <form @submit.prevent="goSearch()" class="relative w-56 sm:w-72">
                <i data-lucide="search" class="w-3.5 h-3.5 text-white/65 absolute left-3.5 top-3"></i>
                <input type="text" x-model="searchQuery" placeholder="Tìm phim, rạp, diễn viên..."
                       class="w-full h-9.5 pl-9 pr-4 rounded-full bg-black/35 backdrop-blur-xl border border-white/15 text-xs text-white placeholder:text-white/60 focus:outline-none focus:border-white/35 transition">
            </form>
            <a href="{{ route('bookings.index') }}" title="Vé của bạn"
               class="relative w-9.5 h-9.5 rounded-full bg-black/35 hover:bg-black/55 backdrop-blur-xl border border-white/15 flex items-center justify-center text-white transition">
                <i data-lucide="bell" class="w-4 h-4"></i>
                <span class="absolute -top-0.5 -right-0.5 w-4 h-4 rounded-full bg-white text-black text-[10px] font-bold flex items-center justify-center">1</span>
            </a>
        </div>

        <!-- Hero Center-Bottom Content + Right 3 Spotlight Cards -->
        <div class="relative z-10 px-5 sm:px-8 pb-8 pt-16 grid grid-cols-1 lg:grid-cols-12 gap-6 items-end">
            <!-- Center Focal Logo/Title & CTAs -->
            <div class="lg:col-span-8 lg:col-start-2 flex flex-col items-center text-center space-y-3.5">
                <!-- Official Transparent Movie Logo (with automatic text fallback) -->
                <template x-if="heroMovie.logo_url">
                    <img :src="heroMovie.logo_url" :alt="heroMovie.title"
                         class="max-h-24 sm:max-h-32 max-w-[320px] sm:max-w-[440px] object-contain drop-shadow-[0_6px_24px_rgba(0,0,0,0.65)]"
                         :class="heroMovie.logo_white ? 'brightness-0 invert' : ''"
                         x-on:error="heroMovie.logo_url = null">
                </template>
                <template x-if="!heroMovie.logo_url">
                    <h1 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white uppercase drop-shadow-lg leading-none"
                        x-text="heroMovie.title"></h1>
                </template>

                <div class="flex flex-wrap items-center justify-center gap-2 text-xs font-medium text-white/85">
                    <span>2026</span>
                    <span>·</span>
                    <span x-text="heroMovie.duration_minutes + ' phút'"></span>
                    <span>·</span>
                    <span class="px-1.5 py-0.5 rounded bg-white/15 backdrop-blur-md text-white text-[11px]" x-text="heroMovie.age_rating"></span>
                    <span>·</span>
                    <span x-text="heroMovie.formats.join(' / ')"></span>
                </div>

                <p class="text-xs sm:text-sm text-white/80 max-w-xl line-clamp-2 leading-relaxed drop-shadow"
                   x-text="heroMovie.description"></p>

                <div class="flex flex-wrap items-center justify-center gap-3 pt-1">
                    <a :href="'{{ url('/movies') }}/' + heroMovie.slug"
                       class="btn-white-pill px-7 py-2.5 text-xs sm:text-sm inline-flex items-center gap-2 shadow-xl">
                        <i data-lucide="ticket" class="w-4 h-4"></i>
                        <span>Đặt vé ngay</span>
                    </a>
                    <button @click="trailerOpen = true"
                            class="btn-glass-pill px-6 py-2.5 text-xs sm:text-sm inline-flex items-center gap-2 cursor-pointer">
                        <i data-lucide="play" class="w-3.5 h-3.5 fill-white"></i>
                        <span>Xem trailer</span>
                    </button>
                </div>

                <!-- Pagination Bars -->
                <div class="flex items-center gap-1.5 pt-2">
                    <template x-for="(m, idx) in allMovies.slice(0, 6)" :key="m.id">
                        <button @click="heroIdx = idx"
                                class="h-1 rounded-full transition-all cursor-pointer"
                                :class="heroIdx === idx ? 'w-6 bg-white' : 'w-1.5 bg-white/35 hover:bg-white/60'"></button>
                    </template>
                </div>
            </div>

            <!-- Right 3 Stacked Spotlight Cards (with Official Logos!) -->
            <div class="hidden lg:flex lg:col-span-3 flex-col gap-3 items-end">
                <template x-for="item in spotlightMovies" :key="item.movie.id">
                    <button @click="heroIdx = item.idx"
                            class="group relative w-64 h-[88px] rounded-2xl overflow-hidden border border-white/15 hover:border-white/45 transition shadow-2xl text-left cursor-pointer">
                        <img :src="item.movie.backdrop_url" :alt="item.movie.title"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/25 to-transparent"></div>
                        <div class="absolute inset-x-3.5 bottom-2.5 flex items-end justify-between gap-2">
                            <template x-if="item.movie.logo_url">
                                <img :src="item.movie.logo_url" :alt="item.movie.title"
                                     class="max-h-8 max-w-[155px] object-contain object-left drop-shadow"
                                     :class="item.movie.logo_white ? 'brightness-0 invert' : ''"
                                     x-on:error="item.movie.logo_url = null">
                            </template>
                            <template x-if="!item.movie.logo_url">
                                <span class="text-xs font-bold text-white line-clamp-1 tracking-wide" x-text="item.movie.title"></span>
                            </template>
                            <span class="text-[10px] font-semibold text-white/75 shrink-0" x-text="item.movie.age_rating"></span>
                        </div>
                    </button>
                </template>
            </div>
        </div>
    </section>

    <!-- Main 2-Column Area: Movie Rows (Left) + Top 10 Panel (Right) -->
    <section class="relative z-10 px-5 sm:px-8 pt-2 grid grid-cols-1 xl:grid-cols-12 gap-7 items-start">
        <!-- Left Main Rows -->
        <div class="xl:col-span-9 space-y-9 min-w-0">

            <!-- Row 1: Top Picks with Custom Atlantic Glass Dropdown + Status Segmented Pill -->
            <div class="space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="text-base sm:text-lg font-bold text-white">Chọn lọc</span>

                        <!-- Custom Atlantic Frosted-Glass Dropdown -->
                        <div class="relative" @click.outside="genreOpen = false">
                            <button type="button" @click="genreOpen = !genreOpen"
                                    class="h-8.5 pl-3.5 pr-3 rounded-full bg-white/10 hover:bg-white/16 backdrop-blur-md text-xs font-semibold text-white inline-flex items-center gap-2 transition cursor-pointer"
                                    :class="genreOpen ? 'ring-1 ring-white/75 bg-white/16' : 'border border-white/15'">
                                <span x-text="activeGenreLabel"></span>
                                <svg class="w-3.5 h-3.5 text-white/70 transition-transform duration-150" :class="genreOpen ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m6 9 6 6 6-6"/>
                                </svg>
                            </button>

                            <div x-show="genreOpen" x-cloak x-transition.opacity.duration.120ms
                                 class="absolute left-0 mt-2 w-56 rounded-2xl dropdown-glass p-1.5 z-30">
                                <template x-for="item in genresList" :key="item.value">
                                    <button type="button"
                                            @click="genre = item.value; genreOpen = false"
                                            class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl text-xs transition cursor-pointer text-left"
                                            :class="genre === item.value ? 'bg-white/12 text-white font-semibold' : 'text-white/75 hover:bg-white/8 hover:text-white'">
                                        <span x-text="item.label"></span>
                                        <svg x-show="genre === item.value" class="w-3.5 h-3.5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M20 6 9 17l-5-5"/>
                                        </svg>
                                    </button>
                                </template>
                            </div>
                        </div>

                        <div class="inline-flex items-center p-0.5 rounded-full bg-white/10 backdrop-blur-md text-xs font-medium border border-white/10">
                            <button @click="rowTab = 'now_showing'"
                                    class="px-3.5 py-1 rounded-full transition cursor-pointer"
                                    :class="rowTab === 'now_showing' ? 'bg-white text-black font-semibold' : 'text-white/75 hover:text-white'">
                                Đang chiếu
                            </button>
                            <button @click="rowTab = 'coming_soon'"
                                    class="px-3.5 py-1 rounded-full transition cursor-pointer"
                                    :class="rowTab === 'coming_soon' ? 'bg-white text-black font-semibold' : 'text-white/75 hover:text-white'">
                                Sắp chiếu
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <a href="{{ route('movies.index') }}" class="text-xs text-white/65 hover:text-white transition mr-1">Xem tất cả</a>
                        <button @click="scrollRow('row1', -1)" class="w-7 h-7 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center text-white transition cursor-pointer">
                            <i data-lucide="chevron-left" class="w-4 h-4"></i>
                        </button>
                        <button @click="scrollRow('row1', 1)" class="w-7 h-7 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center text-white transition cursor-pointer">
                            <i data-lucide="chevron-right" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>

                <div x-ref="row1" class="flex gap-3.5 overflow-x-auto no-scrollbar pb-1">
                    <template x-for="movie in topPickMovies" :key="movie.id">
                        <a :href="'{{ url('/movies') }}/' + movie.slug"
                           class="group shrink-0 w-36 sm:w-40 aspect-[2/3] rounded-xl overflow-hidden bg-white/5 ring-1 ring-white/10 hover:ring-white/45 transition shadow-lg">
                            <img :src="movie.poster_url" :alt="movie.title"
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        </a>
                    </template>
                </div>
            </div>

            <!-- Row 2: Trending -->
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-base sm:text-lg font-bold text-white">Đang thịnh hành tại rạp</h2>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('movies.index') }}" class="text-xs text-white/65 hover:text-white transition mr-1">Xem tất cả</a>
                        <button @click="scrollRow('row2', -1)" class="w-7 h-7 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center text-white transition cursor-pointer">
                            <i data-lucide="chevron-left" class="w-4 h-4"></i>
                        </button>
                        <button @click="scrollRow('row2', 1)" class="w-7 h-7 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center text-white transition cursor-pointer">
                            <i data-lucide="chevron-right" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>

                <div x-ref="row2" class="flex gap-3.5 overflow-x-auto no-scrollbar pb-1">
                    @foreach(array_reverse($nowShowing) as $movie)
                        <a href="{{ route('movies.show', $movie['slug']) }}"
                           class="group shrink-0 w-36 sm:w-40 aspect-[2/3] rounded-xl overflow-hidden bg-white/5 ring-1 ring-white/10 hover:ring-white/45 transition shadow-lg">
                            <img src="{{ $movie['poster_url'] }}" alt="{{ $movie['title'] }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Row 3: IMAX & Coming Soon -->
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-base sm:text-lg font-bold text-white">Suất chiếu IMAX & Sắp khởi chiếu</h2>
                    <a href="{{ route('movies.index') }}?status=coming_soon" class="text-xs text-white/65 hover:text-white transition">Xem tất cả</a>
                </div>

                <div class="flex gap-3.5 overflow-x-auto no-scrollbar pb-1">
                    @foreach(array_merge($comingSoon, array_slice($nowShowing, 0, 5)) as $movie)
                        <a href="{{ route('movies.show', $movie['slug']) }}"
                           class="group shrink-0 w-36 sm:w-40 aspect-[2/3] rounded-xl overflow-hidden bg-white/5 ring-1 ring-white/10 hover:ring-white/45 transition shadow-lg">
                            <img src="{{ $movie['poster_url'] }}" alt="{{ $movie['title'] }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Right Sticky Top 10 Glass Sidebar -->
        <div class="xl:col-span-3">
            <div class="bg-black/30 backdrop-blur-2xl border border-white/10 rounded-2xl p-4 space-y-3.5">
                <div class="flex items-center justify-between pb-1">
                    <h2 class="text-sm font-bold text-white">Top 10</h2>
                    <div class="flex items-center gap-3 text-xs">
                        <button @click="topTab = 'today'"
                                class="pb-0.5 transition cursor-pointer"
                                :class="topTab === 'today' ? 'text-white font-semibold border-b-2 border-white' : 'text-white/50 hover:text-white/80'">
                            Hôm nay
                        </button>
                        <button @click="topTab = 'week'"
                                class="pb-0.5 transition cursor-pointer"
                                :class="topTab === 'week' ? 'text-white font-semibold border-b-2 border-white' : 'text-white/50 hover:text-white/80'">
                            Tuần này
                        </button>
                    </div>
                </div>

                <div class="space-y-2">
                    <template x-for="(movie, index) in top10Movies.slice(0, 8)" :key="movie.id + '-' + topTab">
                        <a :href="'{{ url('/movies') }}/' + movie.slug"
                           class="group relative flex items-center gap-3 h-[62px] rounded-xl overflow-hidden bg-white/[0.05] hover:bg-white/[0.11] px-3 transition">
                            <div class="absolute inset-y-0 right-0 w-36 pointer-events-none">
                                <img :src="movie.backdrop_url" :alt="movie.title"
                                     class="w-full h-full object-cover opacity-80 group-hover:opacity-100 group-hover:scale-105 transition duration-300 rank-fade-img">
                            </div>

                            <span class="relative z-10 w-6 text-center text-2xl font-extrabold italic leading-none shrink-0"
                                  :class="index === 0 ? 'text-white' : 'rank-outline'"
                                  x-text="index + 1"></span>

                            <div class="relative z-10 min-w-0 pr-16">
                                <div class="text-xs font-semibold text-white line-clamp-1 drop-shadow" x-text="movie.title"></div>
                                <div class="flex items-center gap-1.5 text-[11px] text-white/70 mt-0.5">
                                    <template x-if="movie.avg_rating > 0">
                                        <span class="text-amber-400 font-medium" x-text="'★ ' + movie.avg_rating"></span>
                                    </template>
                                    <span x-text="movie.duration_minutes + 'p'"></span>
                                    <span>·</span>
                                    <span x-text="movie.age_rating"></span>
                                </div>
                            </div>
                        </a>
                    </template>
                </div>
            </div>
        </div>
    </section>

    <!-- Trailer Modal -->
    <div x-show="trailerOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/85 backdrop-blur-md">
        <div @click.outside="trailerOpen = false" class="w-full max-w-3xl glass-dark rounded-3xl overflow-hidden shadow-2xl">
            <div class="px-5 py-3.5 flex items-center justify-between border-b border-white/8">
                <span class="text-sm font-semibold text-white" x-text="heroMovie.title + ' — Trailer'"></span>
                <button @click="trailerOpen = false" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center text-white cursor-pointer">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
            <div class="aspect-video bg-black">
                <template x-if="trailerOpen">
                    <iframe class="w-full h-full" :src="heroMovie.trailer_url" frameborder="0" allowfullscreen></iframe>
                </template>
            </div>
        </div>
    </div>
</div>
@endsection
