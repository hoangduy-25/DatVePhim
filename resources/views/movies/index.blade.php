@extends('layouts.app')

@section('title', 'Danh sách phim — PTFilm')

@push('styles')
<style>
    .dropdown-glass {
        background: rgba(20, 21, 26, 0.94);
        backdrop-filter: blur(28px);
        -webkit-backdrop-filter: blur(28px);
        border: 1px solid rgba(255, 255, 255, 0.10);
        box-shadow: 0 24px 54px -12px rgba(0, 0, 0, 0.78);
    }
</style>
@endpush

@section('content')
@php
    $hasActiveFilter = ($filters['q'] !== '')
        || ($filters['status'] !== 'all')
        || ($filters['genre'] !== '')
        || ($filters['country'] !== '')
        || ($filters['age_rating'] !== '');
@endphp

<div class="min-h-screen px-5 sm:px-10 pt-12 pb-12"
     x-data="{
        statusOpen: false,
        genreOpen: false,
        countryOpen: false,
        ageOpen: false,
        status: @js($filters['status']),
        genre: @js($filters['genre']),
        country: @js($filters['country']),
        ageRating: @js($filters['age_rating']),
        submitForm() {
            this.$nextTick(() => this.$refs.filterForm.submit());
        }
     }">

    <!-- Search & Filter -->
    <div class="max-w-4xl mx-auto text-center space-y-5 mb-10">
        <h1 class="text-2xl sm:text-4xl font-extrabold tracking-tight text-white">
            Bạn muốn xem phim gì hôm nay?
        </h1>

        <form x-ref="filterForm" method="GET" action="{{ route('movies.index') }}" class="space-y-4">
            <input type="hidden" name="status" :value="status">
            <input type="hidden" name="genre" :value="genre">
            <input type="hidden" name="country" :value="country">
            <input type="hidden" name="age_rating" :value="ageRating">

            <!-- Search Bar Row -->
            <div class="flex flex-col sm:flex-row items-center justify-center gap-2.5 max-w-2xl mx-auto">
                <div class="relative flex-1 w-full">
                    <i data-lucide="search" class="w-4 h-4 text-white/45 absolute left-4 top-4"></i>
                    <input type="text" name="q" value="{{ $filters['q'] }}"
                           placeholder="Tìm tên phim, đạo diễn, diễn viên..."
                           class="w-full h-12 pl-11 pr-4 rounded-full bg-white/[0.07] border border-white/10 text-xs sm:text-sm text-white placeholder:text-white/40 focus:outline-none focus:border-white/30 transition">
                </div>
                <button type="submit" class="btn-white-pill h-12 px-7 text-xs sm:text-sm w-full sm:w-auto cursor-pointer">
                    Tìm kiếm
                </button>
            </div>

            <!-- Tabs + Custom Glass Filter Dropdowns -->
            <div class="flex flex-wrap items-center justify-center gap-2.5">
                <!-- Status Tabs -->
                <div class="inline-flex items-center p-0.5 rounded-full bg-white/[0.07] border border-white/10 text-xs font-medium">
                    <button type="button" @click="status = 'all'; submitForm()"
                            class="px-3.5 py-1.5 rounded-full transition cursor-pointer"
                            :class="status === 'all' ? 'bg-white text-black font-semibold' : 'text-white/75 hover:text-white'">
                        Tất cả
                    </button>
                    <button type="button" @click="status = 'now_showing'; submitForm()"
                            class="px-3.5 py-1.5 rounded-full transition cursor-pointer"
                            :class="status === 'now_showing' ? 'bg-white text-black font-semibold' : 'text-white/75 hover:text-white'">
                        Đang chiếu
                    </button>
                    <button type="button" @click="status = 'coming_soon'; submitForm()"
                            class="px-3.5 py-1.5 rounded-full transition cursor-pointer"
                            :class="status === 'coming_soon' ? 'bg-white text-black font-semibold' : 'text-white/75 hover:text-white'">
                        Sắp chiếu
                    </button>
                </div>

                <!-- Genre Dropdown -->
                <div class="relative" @click.outside="genreOpen = false">
                    <button type="button" @click="genreOpen = !genreOpen; countryOpen = false; ageOpen = false"
                            class="h-9 px-4 rounded-full bg-white/[0.07] hover:bg-white/[0.12] text-xs font-medium text-white inline-flex items-center gap-2 transition cursor-pointer"
                            :class="genreOpen || genre ? 'ring-1 ring-white/50' : 'border border-white/10'">
                        <span x-text="genre || 'Thể loại'"></span>
                        <svg class="w-3.5 h-3.5 text-white/65 transition-transform" :class="genreOpen ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m6 9 6 6 6-6"/></svg>
                    </button>
                    <div x-show="genreOpen" x-cloak class="absolute left-0 mt-2 w-52 rounded-2xl dropdown-glass p-1.5 z-30 text-left">
                        <button type="button" @click="genre = ''; genreOpen = false; submitForm()"
                                class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs cursor-pointer"
                                :class="genre === '' ? 'bg-white/12 text-white font-semibold' : 'text-white/75 hover:bg-white/8'">
                            <span>Tất cả thể loại</span>
                        </button>
                        @foreach ($genres as $g)
                            <button type="button" @click="genre = @js($g); genreOpen = false; submitForm()"
                                    class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs cursor-pointer"
                                    :class="genre === @js($g) ? 'bg-white/12 text-white font-semibold' : 'text-white/75 hover:bg-white/8'">
                                <span>{{ $g }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Country Dropdown -->
                <div class="relative" @click.outside="countryOpen = false">
                    <button type="button" @click="countryOpen = !countryOpen; genreOpen = false; ageOpen = false"
                            class="h-9 px-4 rounded-full bg-white/[0.07] hover:bg-white/[0.12] text-xs font-medium text-white inline-flex items-center gap-2 transition cursor-pointer"
                            :class="countryOpen || country ? 'ring-1 ring-white/50' : 'border border-white/10'">
                        <span x-text="country || 'Quốc gia'"></span>
                        <svg class="w-3.5 h-3.5 text-white/65 transition-transform" :class="countryOpen ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m6 9 6 6 6-6"/></svg>
                    </button>
                    <div x-show="countryOpen" x-cloak class="absolute left-0 mt-2 w-48 rounded-2xl dropdown-glass p-1.5 z-30 text-left">
                        <button type="button" @click="country = ''; countryOpen = false; submitForm()"
                                class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs cursor-pointer"
                                :class="country === '' ? 'bg-white/12 text-white font-semibold' : 'text-white/75 hover:bg-white/8'">
                            <span>Tất cả quốc gia</span>
                        </button>
                        @foreach ($countries as $c)
                            <button type="button" @click="country = @js($c); countryOpen = false; submitForm()"
                                    class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs cursor-pointer"
                                    :class="country === @js($c) ? 'bg-white/12 text-white font-semibold' : 'text-white/75 hover:bg-white/8'">
                                <span>{{ $c }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Age Rating Dropdown -->
                <div class="relative" @click.outside="ageOpen = false">
                    <button type="button" @click="ageOpen = !ageOpen; genreOpen = false; countryOpen = false"
                            class="h-9 px-4 rounded-full bg-white/[0.07] hover:bg-white/[0.12] text-xs font-medium text-white inline-flex items-center gap-2 transition cursor-pointer"
                            :class="ageOpen || ageRating ? 'ring-1 ring-white/50' : 'border border-white/10'">
                        <span x-text="ageRating ? ('Độ tuổi: ' + ageRating) : 'Độ tuổi'"></span>
                        <svg class="w-3.5 h-3.5 text-white/65 transition-transform" :class="ageOpen ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m6 9 6 6 6-6"/></svg>
                    </button>
                    <div x-show="ageOpen" x-cloak class="absolute right-0 mt-2 w-44 rounded-2xl dropdown-glass p-1.5 z-30 text-left">
                        <button type="button" @click="ageRating = ''; ageOpen = false; submitForm()"
                                class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs cursor-pointer"
                                :class="ageRating === '' ? 'bg-white/12 text-white font-semibold' : 'text-white/75 hover:bg-white/8'">
                            <span>Mọi độ tuổi</span>
                        </button>
                        @foreach ($ageRatings as $r)
                            <button type="button" @click="ageRating = @js($r->value); ageOpen = false; submitForm()"
                                    class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs cursor-pointer"
                                    :class="ageRating === @js($r->value) ? 'bg-white/12 text-white font-semibold' : 'text-white/75 hover:bg-white/8'">
                                <span>{{ $r->value }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>

                @if ($hasActiveFilter)
                    <a href="{{ route('movies.index') }}"
                       class="h-9 px-4 rounded-full bg-white text-black text-xs font-semibold inline-flex items-center transition hover:bg-neutral-200">
                        Xóa bộ lọc
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Results Grid -->
    <div class="max-w-6xl mx-auto">
        @if (! $hasAnyMovies)
            <div class="glass-panel rounded-2xl py-16 text-center max-w-md mx-auto">
                <p class="text-sm font-semibold text-white">Hiện chưa có phim</p>
                <p class="text-xs text-white/55 mt-1">Hệ thống chưa có phim đang chiếu hoặc sắp chiếu.</p>
            </div>
        @elseif ($movies->isEmpty())
            <div class="glass-panel rounded-2xl py-16 text-center max-w-md mx-auto">
                <p class="text-sm font-semibold text-white">Không tìm thấy phim phù hợp</p>
                <p class="text-xs text-white/55 mt-1">Thử thay đổi từ khóa hoặc xóa bớt tiêu chí lọc.</p>
                <a href="{{ route('movies.index') }}" class="mt-4 btn-white-pill inline-flex px-5 py-2 text-xs">Xóa bộ lọc</a>
            </div>
        @else
            <div class="flex items-center justify-between text-xs text-white/60 mb-5">
                <span>Hiển thị <strong class="text-white">{{ $movies->count() }}</strong> / {{ $movies->total() }} phim</span>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4 sm:gap-5">
                @foreach ($movies as $movie)
                    <a href="{{ route('movies.show', $movie->slug) }}" class="group block">
                        <div class="aspect-[2/3] rounded-xl overflow-hidden bg-white/5 ring-1 ring-white/10 hover:ring-white/45 transition shadow-lg mb-2.5">
                            <img src="{{ $movie->poster_url ?: 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?auto=format&fit=crop&w=500&q=80' }}"
                                 alt="{{ $movie->title }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        </div>
                        <h3 class="text-xs sm:text-sm font-semibold text-white group-hover:text-white/80 line-clamp-1">{{ $movie->title }}</h3>
                        <p class="text-[11px] text-white/55 mt-0.5 line-clamp-1">
                            {{ $movie->duration_minutes }}p · {{ $movie->age_rating?->value ?? $movie->age_rating }}
                            @if ((float) $movie->avg_rating > 0)
                                · ★ {{ number_format((float) $movie->avg_rating, 1) }}
                            @endif
                        </p>
                    </a>
                @endforeach
            </div>

            @if ($movies->hasPages())
                <div class="mt-10 flex justify-center">
                    {{ $movies->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
@endsection
