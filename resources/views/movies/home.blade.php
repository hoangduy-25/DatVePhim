@extends('layouts.app')

@section('title', 'PTFilm — Đặt vé xem phim')

@push('styles')
<style>
    .hero-bottom-mask {
        mask-image: linear-gradient(to bottom, black 58%, rgba(0, 0, 0, 0.72) 80%, transparent 100%);
        -webkit-mask-image: linear-gradient(to bottom, black 58%, rgba(0, 0, 0, 0.72) 80%, transparent 100%);
    }
    .dropdown-glass {
        background: rgba(20, 21, 26, 0.94);
        backdrop-filter: blur(28px);
        -webkit-backdrop-filter: blur(28px);
        border: 1px solid rgba(255, 255, 255, 0.10);
        box-shadow: 0 24px 54px -12px rgba(0, 0, 0, 0.78);
    }
    .rank-outline {
        -webkit-text-stroke: 1.5px rgba(255, 255, 255, 0.55);
        color: transparent;
    }
    .rank-fade-img {
        mask-image: linear-gradient(to right, transparent 0%, rgba(0, 0, 0, 0.85) 50%, black 100%);
        -webkit-mask-image: linear-gradient(to right, transparent 0%, rgba(0, 0, 0, 0.85) 50%, black 100%);
    }
</style>
@endpush

@section('content')
@php
    $movieLogos = config('movie_logos', []);
    $serializeMovie = function ($m) use ($movieLogos) {
        $logo = $movieLogos[$m->slug] ?? null;

        return [
            'id' => $m->id,
            'title' => $m->title,
            'slug' => $m->slug,
            'logo_url' => $logo['url'] ?? null,
            'logo_white' => (bool) ($logo['white'] ?? false),
            'description' => $m->description ?? '',
            'genre' => $m->genre ?? '',
            'genres' => array_values(array_filter(array_map('trim', explode(',', (string) $m->genre)))),
            'duration_minutes' => $m->duration_minutes,
            'age_rating' => $m->age_rating?->value ?? (string) $m->age_rating,
            'release_year' => $m->release_date?->format('Y') ?? now()->format('Y'),
            'poster_url' => $m->poster_url ?: 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?auto=format&fit=crop&w=500&q=80',
            'backdrop_url' => $m->backdrop_url ?: ($m->poster_url ?: 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?auto=format&fit=crop&w=1280&q=80'),
            'trailer_url' => $m->trailer_url,
            'status' => $m->status?->value ?? (string) $m->status,
            'avg_rating' => (float) $m->avg_rating,
            'review_count' => (int) $m->review_count,
            'detail_url' => route('movies.show', $m->slug),
            'trailer_api_url' => route('api.movies.trailer', $m->id),
        ];
    };

    $allJson = $allActiveMovies->map($serializeMovie)->values();
    $nowJson = $nowShowing->map($serializeMovie)->values();
    $soonJson = $comingSoon->map($serializeMovie)->values();
    $topJson = $topMovies->map($serializeMovie)->values();
    $genreOptions = collect([['value' => 'all', 'label' => 'Tất cả thể loại']])
        ->merge($genres->map(fn ($g) => ['value' => $g, 'label' => $g]))
        ->values();
@endphp

@if ($allActiveMovies->isEmpty())
    <div class="min-h-screen flex items-center justify-center px-6">
        <div class="glass-panel rounded-3xl p-10 text-center max-w-md space-y-3">
            <h1 class="text-xl font-bold text-white">Hiện chưa có phim</h1>
            <p class="text-xs text-white/65">Danh sách phim đang chiếu và sắp chiếu sẽ sớm được cập nhật.</p>
            <a href="{{ route('movies.index') }}" class="btn-white-pill inline-flex px-6 py-2.5 text-xs mt-2">Xem danh sách phim</a>
        </div>
    </div>
@else
<div class="relative min-h-screen"
     x-data="{
        allMovies: @js($allJson),
        nowShowing: @js($nowJson),
        comingSoon: @js($soonJson),
        topMovies: @js($topJson),
        genresList: @js($genreOptions),
        heroIdx: 0,
        genre: 'all',
        genreOpen: false,
        rowTab: 'now_showing',
        topTab: 'today',
        searchQuery: '',
        trailerOpen: false,
        trailerLoading: false,
        trailerData: null,
        trailerError: '',

        get heroMovie() {
            return this.allMovies[this.heroIdx] || this.allMovies[0];
        },
        get activeGenreLabel() {
            return (this.genresList.find(g => g.value === this.genre) || this.genresList[0]).label;
        },
        get spotlightMovies() {
            const list = [];
            const maxCards = Math.min(3, Math.max(0, this.allMovies.length - 1));
            for (let i = 1; i <= maxCards; i++) {
                const idx = (this.heroIdx + i) % this.allMovies.length;
                list.push({ idx, movie: this.allMovies[idx] });
            }
            return list;
        },
        get topPickMovies() {
            const base = this.rowTab === 'now_showing' ? this.nowShowing : this.comingSoon;
            if (this.genre === 'all') return base;
            return base.filter(m => m.genres.includes(this.genre));
        },
        get topList() {
            return this.topTab === 'today' ? this.topMovies : [...this.topMovies].sort((a, b) => b.review_count - a.review_count);
        },
        goSearch() {
            const q = this.searchQuery.trim();
            window.location.href = q ? ('{{ route('movies.index') }}?q=' + encodeURIComponent(q)) : '{{ route('movies.index') }}';
        },
        scrollRow(refName, dir) {
            const el = this.$refs[refName];
            if (el) el.scrollBy({ left: dir * 480, behavior: 'smooth' });
        },
        async openTrailer(movie) {
            this.trailerOpen = true;
            this.trailerLoading = true;
            this.trailerData = null;
            this.trailerError = '';
            try {
                const res = await fetch(movie.trailer_api_url, { headers: { 'Accept': 'application/json' } });
                const json = await res.json();
                if (!res.ok || !json.success) {
                    this.trailerError = json.message || 'Phim chưa có trailer.';
                } else {
                    this.trailerData = json.data;
                }
            } catch (e) {
                this.trailerError = 'Không tải được video trailer. Vui lòng thử lại.';
            } finally {
                this.trailerLoading = false;
            }
        }
     }">

    <!-- Rich Full-Page Ambient Gradient Blur -->
    <div class="fixed inset-0 z-0 pointer-events-none overflow-hidden">
        <img :src="heroMovie.backdrop_url" alt=""
             class="w-full h-full object-cover opacity-65 blur-[95px] scale-125 saturate-[1.8] brightness-90 transition-all duration-700">
        <div class="absolute inset-0 bg-gradient-to-b from-black/20 via-black/40 to-black/65"></div>
    </div>

    <!-- Full-Bleed Hero Banner -->
    <section class="relative z-10 md:-ml-16 md:pl-16 min-h-[500px] sm:min-h-[560px] flex flex-col justify-between overflow-hidden">
        <div class="absolute inset-0 -z-0 hero-bottom-mask">
            <img :src="heroMovie.backdrop_url" :alt="heroMovie.title"
                 class="w-full h-full object-cover object-center transition-all duration-500">
            <div class="absolute inset-0 bg-gradient-to-r from-black/60 via-black/20 to-black/50"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-black/65 via-transparent to-black/25"></div>
        </div>

        <!-- Top-Right Floating Search Pill -->
        <div class="relative z-20 flex items-center justify-end gap-2.5 px-5 sm:px-8 pt-5">
            <form @submit.prevent="goSearch()" class="relative w-56 sm:w-72">
                <i data-lucide="search" class="w-3.5 h-3.5 text-white/65 absolute left-3.5 top-3"></i>
                <input type="text" x-model="searchQuery" placeholder="Tìm tên phim, đạo diễn, diễn viên..."
                       class="w-full h-9.5 pl-9 pr-4 rounded-full bg-black/35 backdrop-blur-xl border border-white/15 text-xs text-white placeholder:text-white/60 focus:outline-none focus:border-white/35 transition">
            </form>
        </div>

        <!-- Hero Content + 3 Spotlight Cards -->
        <div class="relative z-10 px-5 sm:px-8 pb-8 pt-16 grid grid-cols-1 lg:grid-cols-12 gap-6 items-end">
            <div class="lg:col-span-8 lg:col-start-2 flex flex-col items-center text-center space-y-3.5">
                <template x-if="heroMovie.logo_url">
                    <img :src="heroMovie.logo_url" :alt="heroMovie.title"
                         class="max-h-24 sm:max-h-32 max-w-[320px] sm:max-w-[440px] object-contain drop-shadow-[0_6px_24px_rgba(0,0,0,0.65)]"
                         :class="heroMovie.logo_white ? 'brightness-0 invert' : ''"
                         x-on:error="heroMovie.logo_url = null">
                </template>
                <template x-if="!heroMovie.logo_url">
                    <h1 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white uppercase drop-shadow-lg leading-tight"
                        x-text="heroMovie.title"></h1>
                </template>

                <div class="flex flex-wrap items-center justify-center gap-2 text-xs font-medium text-white/85">
                    <span x-text="heroMovie.release_year"></span>
                    <span>·</span>
                    <span x-text="heroMovie.duration_minutes + ' phút'"></span>
                    <span>·</span>
                    <span class="px-1.5 py-0.5 rounded bg-white/15 backdrop-blur-md text-white text-[11px]" x-text="heroMovie.age_rating"></span>
                    <template x-if="heroMovie.avg_rating > 0">
                        <span class="px-2 py-0.5 rounded bg-amber-400 text-black font-bold text-[11px]" x-text="'★ ' + heroMovie.avg_rating.toFixed(1)"></span>
                    </template>
                </div>

                <p class="text-xs sm:text-sm text-white/80 max-w-xl line-clamp-2 leading-relaxed drop-shadow"
                   x-text="heroMovie.description"></p>

                <div class="flex flex-wrap items-center justify-center gap-3 pt-1">
                    <a :href="heroMovie.detail_url"
                       class="btn-white-pill px-7 py-2.5 text-xs sm:text-sm inline-flex items-center gap-2 shadow-xl">
                        <i data-lucide="ticket" class="w-4 h-4"></i>
                        <span>Xem lịch & Đặt vé</span>
                    </a>
                    <button type="button" @click="openTrailer(heroMovie)"
                            class="btn-glass-pill px-6 py-2.5 text-xs sm:text-sm inline-flex items-center gap-2 cursor-pointer">
                        <i data-lucide="play" class="w-3.5 h-3.5 fill-white"></i>
                        <span>Xem trailer</span>
                    </button>
                </div>

                <!-- Pagination Bars -->
                <div class="flex items-center gap-1.5 pt-2" x-show="allMovies.length > 1">
                    <template x-for="(m, idx) in allMovies.slice(0, 6)" :key="m.id">
                        <button type="button" @click="heroIdx = idx"
                                class="h-1 rounded-full transition-all cursor-pointer"
                                :class="heroIdx === idx ? 'w-6 bg-white' : 'w-1.5 bg-white/35 hover:bg-white/60'"></button>
                    </template>
                </div>
            </div>

            <!-- Right 3 Spotlight Cards -->
            <div class="hidden lg:flex lg:col-span-3 flex-col gap-3 items-end">
                <template x-for="item in spotlightMovies" :key="item.movie.id">
                    <button type="button" @click="heroIdx = item.idx"
                            class="group relative w-64 h-[84px] rounded-2xl overflow-hidden border border-white/15 hover:border-white/45 transition shadow-2xl text-left cursor-pointer">
                        <img :src="item.movie.backdrop_url" :alt="item.movie.title"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/30 to-transparent"></div>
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

    <!-- Main 2-Column Content -->
    <section class="relative z-10 px-5 sm:px-8 pt-2 grid grid-cols-1 xl:grid-cols-12 gap-7 items-start">
        <div class="xl:col-span-9 space-y-9 min-w-0">
            <!-- Row 1: Filterable Catalog Row -->
            <div class="space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="text-base sm:text-lg font-bold text-white">Chọn lọc</span>

                        <div class="relative" @click.outside="genreOpen = false">
                            <button type="button" @click="genreOpen = !genreOpen"
                                    class="h-8.5 pl-3.5 pr-3 rounded-full bg-white/10 hover:bg-white/16 backdrop-blur-md text-xs font-semibold text-white inline-flex items-center gap-2 transition cursor-pointer"
                                    :class="genreOpen ? 'ring-1 ring-white/75 bg-white/16' : 'border border-white/15'">
                                <span x-text="activeGenreLabel"></span>
                                <svg class="w-3.5 h-3.5 text-white/70 transition-transform" :class="genreOpen ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m6 9 6 6 6-6"/></svg>
                            </button>
                            <div x-show="genreOpen" x-cloak x-transition.opacity.duration.120ms
                                 class="absolute left-0 mt-2 w-56 rounded-2xl dropdown-glass p-1.5 z-30">
                                <template x-for="item in genresList" :key="item.value">
                                    <button type="button" @click="genre = item.value; genreOpen = false"
                                            class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl text-xs transition cursor-pointer text-left"
                                            :class="genre === item.value ? 'bg-white/12 text-white font-semibold' : 'text-white/75 hover:bg-white/8 hover:text-white'">
                                        <span x-text="item.label"></span>
                                        <svg x-show="genre === item.value" class="w-3.5 h-3.5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6 9 17l-5-5"/></svg>
                                    </button>
                                </template>
                            </div>
                        </div>

                        <div class="inline-flex items-center p-0.5 rounded-full bg-white/10 backdrop-blur-md text-xs font-medium border border-white/10">
                            <button type="button" @click="rowTab = 'now_showing'"
                                    class="px-3.5 py-1 rounded-full transition cursor-pointer"
                                    :class="rowTab === 'now_showing' ? 'bg-white text-black font-semibold' : 'text-white/75 hover:text-white'">
                                Đang chiếu ({{ $nowShowing->count() }})
                            </button>
                            <button type="button" @click="rowTab = 'coming_soon'"
                                    class="px-3.5 py-1 rounded-full transition cursor-pointer"
                                    :class="rowTab === 'coming_soon' ? 'bg-white text-black font-semibold' : 'text-white/75 hover:text-white'">
                                Sắp chiếu ({{ $comingSoon->count() }})
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <a href="{{ route('movies.index') }}" class="text-xs text-white/65 hover:text-white transition mr-1">Xem tất cả</a>
                        <button type="button" @click="scrollRow('row1', -1)" class="w-7 h-7 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center text-white transition cursor-pointer">
                            <i data-lucide="chevron-left" class="w-4 h-4"></i>
                        </button>
                        <button type="button" @click="scrollRow('row1', 1)" class="w-7 h-7 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center text-white transition cursor-pointer">
                            <i data-lucide="chevron-right" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>

                <div x-show="topPickMovies.length > 0" x-ref="row1" class="flex gap-3.5 overflow-x-auto no-scrollbar pb-1">
                    <template x-for="movie in topPickMovies" :key="movie.id">
                        <a :href="movie.detail_url"
                           class="group shrink-0 w-36 sm:w-40 aspect-[2/3] rounded-xl overflow-hidden bg-white/5 ring-1 ring-white/10 hover:ring-white/45 transition shadow-lg">
                            <img :src="movie.poster_url" :alt="movie.title"
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        </a>
                    </template>
                </div>

                <div x-show="topPickMovies.length === 0" x-cloak class="glass-panel rounded-2xl p-8 text-center text-xs text-white/65">
                    Không có phim nào thuộc mục này.
                </div>
            </div>

            @if ($comingSoon->isNotEmpty())
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <h2 class="text-base sm:text-lg font-bold text-white">Phim sắp khởi chiếu</h2>
                        <a href="{{ route('movies.index', ['status' => 'coming_soon']) }}" class="text-xs text-white/65 hover:text-white transition">Xem tất cả</a>
                    </div>
                    <div class="flex gap-3.5 overflow-x-auto no-scrollbar pb-1">
                        @foreach ($comingSoon as $movie)
                            <a href="{{ route('movies.show', $movie->slug) }}"
                               class="group shrink-0 w-36 sm:w-40 aspect-[2/3] rounded-xl overflow-hidden bg-white/5 ring-1 ring-white/10 hover:ring-white/45 transition shadow-lg">
                                <img src="{{ $movie->poster_url ?: 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?auto=format&fit=crop&w=500&q=80' }}"
                                     alt="{{ $movie->title }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Right Sticky Top 10 Glass Sidebar -->
        <div class="xl:col-span-3">
            <div class="bg-black/30 backdrop-blur-2xl border border-white/10 rounded-2xl p-4 space-y-3.5">
                <div class="flex items-center justify-between pb-1">
                    <h2 class="text-sm font-bold text-white">Top đánh giá</h2>
                    <div class="flex items-center gap-3 text-xs">
                        <button type="button" @click="topTab = 'today'"
                                class="pb-0.5 transition cursor-pointer"
                                :class="topTab === 'today' ? 'text-white font-semibold border-b-2 border-white' : 'text-white/50 hover:text-white/80'">
                            Điểm cao
                        </button>
                        <button type="button" @click="topTab = 'popular'"
                                class="pb-0.5 transition cursor-pointer"
                                :class="topTab === 'popular' ? 'text-white font-semibold border-b-2 border-white' : 'text-white/50 hover:text-white/80'">
                            Nhiều đánh giá
                        </button>
                    </div>
                </div>

                <div class="space-y-2">
                    <template x-for="(movie, index) in topList" :key="movie.id + '-' + topTab">
                        <a :href="movie.detail_url"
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
                                        <span class="text-amber-400 font-medium" x-text="'★ ' + movie.avg_rating.toFixed(1)"></span>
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
        <div @click.outside="trailerOpen = false; trailerData = null" class="w-full max-w-3xl glass-dark rounded-3xl overflow-hidden shadow-2xl">
            <div class="px-5 py-3.5 flex items-center justify-between border-b border-white/8">
                <span class="text-sm font-semibold text-white" x-text="(trailerData?.title || heroMovie.title) + ' — Trailer'"></span>
                <button type="button" @click="trailerOpen = false; trailerData = null" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center text-white cursor-pointer">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
            <div class="aspect-video bg-black flex items-center justify-center">
                <div x-show="trailerLoading" class="text-xs text-white/70">Đang tải trailer...</div>
                <div x-show="!trailerLoading && trailerError" class="px-6 text-center text-sm text-red-400" x-text="trailerError"></div>
                <template x-if="!trailerLoading && trailerData && trailerData.type === 'embed'">
                    <iframe class="w-full h-full" :src="trailerData.embed_url" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
                </template>
                <template x-if="!trailerLoading && trailerData && trailerData.type === 'video'">
                    <video class="w-full h-full" :src="trailerData.embed_url" controls autoplay></video>
                </template>
            </div>
        </div>
    </div>
</div>
@endif
@endsection
