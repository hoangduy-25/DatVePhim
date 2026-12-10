@extends('layouts.app')

@section('title', 'Tìm kiếm phim — PTFilm')

@section('content')
<div class="min-h-screen px-5 sm:px-10 pt-14 pb-12"
     x-data="{
        movies: @js($movies),
        keyword: @js(request('q', '')),
        status: '{{ request('status', 'all') }}',
        statusOpen: false,
        statusOptions: [
            { value: 'all', label: 'Tất cả phim' },
            { value: 'now_showing', label: 'Đang chiếu' },
            { value: 'coming_soon', label: 'Sắp chiếu' }
        ],
        genre: 'all',
        genreOpen: false,
        genreOptions: [
            { value: 'all', label: 'Mọi thể loại' },
            { value: 'Hành động', label: 'Hành động' },
            { value: 'Hoạt hình', label: 'Hoạt hình' },
            { value: 'Khoa học viễn tưởng', label: 'Khoa học viễn tưởng' },
            { value: 'Kinh dị', label: 'Kinh dị' },
            { value: 'Lịch sử', label: 'Lịch sử' }
        ],
        get statusLabel() {
            return (this.statusOptions.find(o => o.value === this.status) || this.statusOptions[0]).label;
        },
        get genreLabel() {
            return (this.genreOptions.find(o => o.value === this.genre) || this.genreOptions[0]).label;
        },
        get filtered() {
            return this.movies.filter(m => {
                const kw = this.keyword.trim().toLowerCase();
                if (kw && !(m.title.toLowerCase().includes(kw) || m.director.toLowerCase().includes(kw) || m.cast.toLowerCase().includes(kw) || m.genre.toLowerCase().includes(kw))) return false;
                if (this.status !== 'all' && m.status !== this.status) return false;
                if (this.genre !== 'all' && !m.genres.includes(this.genre)) return false;
                return true;
            });
        },
        resetFilters() {
            this.keyword = '';
            this.status = 'all';
            this.genre = 'all';
        }
     }">

    <!-- Centered Search Hero -->
    <div class="max-w-3xl mx-auto text-center space-y-5 mb-12">
        <h1 class="text-2xl sm:text-4xl font-extrabold tracking-tight text-white">
            Bạn muốn xem phim gì hôm nay?
        </h1>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-2.5">
            <!-- Custom Status Dropdown -->
            <div class="relative w-full sm:w-auto" @click.outside="statusOpen = false">
                <button type="button" @click="statusOpen = !statusOpen; genreOpen = false"
                        class="w-full sm:w-auto h-12 px-4 rounded-full bg-white/[0.07] hover:bg-white/[0.12] text-xs font-medium text-white inline-flex items-center justify-between sm:justify-center gap-2.5 transition cursor-pointer"
                        :class="statusOpen ? 'ring-1 ring-white/70' : 'border border-white/10'">
                    <span x-text="statusLabel"></span>
                    <svg class="w-3.5 h-3.5 text-white/65 transition-transform" :class="statusOpen ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                </button>
                <div x-show="statusOpen" x-cloak x-transition.opacity.duration.120ms
                     class="absolute left-0 mt-2 w-48 rounded-2xl dropdown-glass p-1.5 z-30 text-left">
                    <template x-for="opt in statusOptions" :key="opt.value">
                        <button type="button" @click="status = opt.value; statusOpen = false"
                                class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl text-xs transition cursor-pointer"
                                :class="status === opt.value ? 'bg-white/12 text-white font-semibold' : 'text-white/75 hover:bg-white/8 hover:text-white'">
                            <span x-text="opt.label"></span>
                            <svg x-show="status === opt.value" class="w-3.5 h-3.5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                        </button>
                    </template>
                </div>
            </div>

            <!-- Search Pill Input -->
            <div class="relative flex-1 w-full">
                <i data-lucide="search" class="w-4 h-4 text-white/45 absolute left-4 top-4"></i>
                <input type="text" x-model="keyword" placeholder="Tìm tên phim, đạo diễn, diễn viên..."
                       class="w-full h-12 pl-11 pr-4 rounded-full bg-white/[0.07] border border-white/10 text-xs sm:text-sm text-white placeholder:text-white/40 focus:outline-none focus:border-white/30 transition">
            </div>

            <!-- Custom Genre Dropdown -->
            <div class="relative w-full sm:w-auto" @click.outside="genreOpen = false">
                <button type="button" @click="genreOpen = !genreOpen; statusOpen = false"
                        class="w-full sm:w-auto h-12 px-4 rounded-full bg-white/[0.07] hover:bg-white/[0.12] text-xs font-medium text-white inline-flex items-center justify-between sm:justify-center gap-2.5 transition cursor-pointer"
                        :class="genreOpen ? 'ring-1 ring-white/70' : 'border border-white/10'">
                    <span x-text="genreLabel"></span>
                    <svg class="w-3.5 h-3.5 text-white/65 transition-transform" :class="genreOpen ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                </button>
                <div x-show="genreOpen" x-cloak x-transition.opacity.duration.120ms
                     class="absolute right-0 mt-2 w-52 rounded-2xl dropdown-glass p-1.5 z-30 text-left">
                    <template x-for="opt in genreOptions" :key="opt.value">
                        <button type="button" @click="genre = opt.value; genreOpen = false"
                                class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl text-xs transition cursor-pointer"
                                :class="genre === opt.value ? 'bg-white/12 text-white font-semibold' : 'text-white/75 hover:bg-white/8 hover:text-white'">
                            <span x-text="opt.label"></span>
                            <svg x-show="genre === opt.value" class="w-3.5 h-3.5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                        </button>
                    </template>
                </div>
            </div>
        </div>

        <!-- Quick Suggestion Chips -->
        <div class="flex flex-wrap items-center justify-center gap-2">
            @foreach(['dune', 'interstellar', 'inside out', 'oppenheimer', 'spider-man', 'hoạt hình'] as $chip)
                <button @click="keyword = '{{ $chip }}'"
                        class="px-3.5 py-1.5 rounded-full bg-white/[0.06] hover:bg-white/[0.14] border border-white/8 text-[11px] text-white/70 hover:text-white transition cursor-pointer">
                    {{ $chip }}
                </button>
            @endforeach
            <button x-show="keyword || status !== 'all' || genre !== 'all'" x-cloak @click="resetFilters()"
                    class="px-3.5 py-1.5 rounded-full bg-white text-black text-[11px] font-semibold cursor-pointer">
                Xóa lọc
            </button>
        </div>
    </div>

    <!-- Results Grid -->
    <div class="max-w-6xl mx-auto">
        <div class="text-center text-xs font-semibold text-white/70 mb-6"
             x-text="keyword ? ('Kết quả tìm kiếm (' + filtered.length + ')') : 'Đang thịnh hành hôm nay'"></div>

        <div x-show="filtered.length > 0" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 lg:grid-cols-6 gap-4">
            <template x-for="movie in filtered" :key="movie.id">
                <a :href="'{{ url('/movies') }}/' + movie.slug"
                   class="group aspect-[2/3] rounded-xl overflow-hidden bg-white/5 ring-1 ring-white/10 hover:ring-white/45 transition block shadow-lg">
                    <img :src="movie.poster_url" :alt="movie.title"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                </a>
            </template>
        </div>

        <div x-show="filtered.length === 0" x-cloak class="glass-panel rounded-2xl py-14 text-center max-w-md mx-auto">
            <p class="text-sm text-white/80">Không tìm thấy phim phù hợp</p>
            <button @click="resetFilters()" class="mt-4 btn-white-pill px-5 py-2 text-xs cursor-pointer">Xem tất cả phim</button>
        </div>
    </div>
</div>
@endsection
