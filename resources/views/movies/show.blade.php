@extends('layouts.app')

@section('title', $movie->title . ' — PTFilm')

@push('styles')
<style>
    .hero-bottom-mask {
        mask-image: linear-gradient(to bottom, black 58%, rgba(0, 0, 0, 0.72) 80%, transparent 100%);
        -webkit-mask-image: linear-gradient(to bottom, black 58%, rgba(0, 0, 0, 0.72) 80%, transparent 100%);
    }
</style>
@endpush

@section('content')
@php
    $backdropUrl = $movie->backdrop_url ?: ($movie->poster_url ?: 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?auto=format&fit=crop&w=1280&q=80');
    $genresList = array_values(array_filter(array_map('trim', explode(',', (string) $movie->genre))));
    $movieLogo = config('movie_logos.' . $movie->slug);
@endphp

<div class="relative min-h-screen"
     x-data="{
        trailerOpen: false,
        trailerLoading: false,
        trailerData: null,
        trailerError: '',
        selectedDate: @js($defaultDate),
        selectedCinemaId: '',
        showtimesLoading: false,
        cinemaGroups: [],
        showtimesMessage: '',

        init() {
            this.fetchShowtimes();
        },
        async openTrailer() {
            this.trailerOpen = true;
            this.trailerLoading = true;
            this.trailerData = null;
            this.trailerError = '';
            try {
                const res = await fetch('{{ route('api.movies.trailer', $movie->id) }}', {
                    headers: { 'Accept': 'application/json' }
                });
                const json = await res.json();
                if (!res.ok || !json.success) {
                    this.trailerError = json.message || 'Phim chưa có trailer.';
                } else {
                    this.trailerData = json.data;
                }
            } catch (e) {
                this.trailerError = 'Không tải được video trailer.';
            } finally {
                this.trailerLoading = false;
            }
        },
        async fetchShowtimes() {
            this.showtimesLoading = true;
            this.showtimesMessage = '';
            try {
                const params = new URLSearchParams({ date: this.selectedDate });
                if (this.selectedCinemaId) params.set('cinema_id', this.selectedCinemaId);
                const res = await fetch('{{ route('api.movies.showtimes', $movie->id) }}?' + params.toString(), {
                    headers: { 'Accept': 'application/json' }
                });
                const json = await res.json();
                if (res.ok && json.success) {
                    this.cinemaGroups = json.data.cinemas || [];
                    if (this.cinemaGroups.length === 0) {
                        this.showtimesMessage = 'Không có suất chiếu trong ngày này.';
                    }
                } else {
                    this.cinemaGroups = [];
                    this.showtimesMessage = json.message || 'Không thể tải lịch chiếu.';
                }
            } catch (e) {
                this.cinemaGroups = [];
                this.showtimesMessage = 'Lỗi kết nối khi tải lịch chiếu.';
            } finally {
                this.showtimesLoading = false;
            }
        }
     }">

    <!-- Full-Page Ambient Gradient Blur -->
    <div class="fixed inset-0 z-0 pointer-events-none overflow-hidden">
        <img src="{{ $backdropUrl }}" alt=""
             class="w-full h-full object-cover opacity-60 blur-[95px] scale-125 saturate-[1.8] brightness-90">
        <div class="absolute inset-0 bg-gradient-to-b from-black/25 via-black/45 to-black/70"></div>
    </div>

    <!-- Hero Section -->
    <section class="relative z-10 md:-ml-16 md:pl-16 min-h-[520px] flex items-end overflow-hidden">
        <div class="absolute inset-0 hero-bottom-mask">
            <img src="{{ $backdropUrl }}" alt="{{ $movie->title }}"
                 class="w-full h-full object-cover object-center">
            <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/40 to-transparent"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-black/20"></div>
        </div>

        <div class="relative z-10 w-full px-5 sm:px-10 pt-20 pb-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-end">
            <div class="lg:col-span-7 space-y-5">
                <div class="space-y-3">
                    @if (! empty($movieLogo['url']))
                        <img src="{{ $movieLogo['url'] }}" alt="{{ $movie->title }}"
                             class="max-h-24 sm:max-h-28 max-w-[320px] sm:max-w-[420px] object-contain object-left drop-shadow-[0_6px_24px_rgba(0,0,0,0.65)] {{ ! empty($movieLogo['white']) ? 'brightness-0 invert' : '' }}">
                    @else
                        <h1 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white uppercase leading-[1.04]">
                            {{ $movie->title }}
                        </h1>
                    @endif
                    <div class="text-xs sm:text-sm text-white/80 font-medium">
                        {{ implode(' · ', $genresList) }}
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-wrap items-center gap-2.5">
                    <a href="#showtimes" class="btn-white-pill px-7 h-11 inline-flex items-center gap-2 text-sm">
                        <i data-lucide="ticket" class="w-4 h-4"></i>
                        <span>Chọn suất chiếu</span>
                    </a>
                    <button type="button" @click="openTrailer()"
                            class="btn-glass-pill px-6 h-11 inline-flex items-center gap-2 text-sm cursor-pointer">
                        <i data-lucide="play" class="w-4 h-4 fill-white"></i>
                        <span>Xem trailer</span>
                    </button>
                    <a href="#reviews" class="btn-glass-pill px-5 h-11 inline-flex items-center gap-2 text-xs sm:text-sm">
                        <i data-lucide="star" class="w-4 h-4 text-amber-400"></i>
                        <span>Đánh giá ({{ $movie->review_count }})</span>
                    </a>
                </div>

                <!-- Metadata Badges -->
                <div class="flex flex-wrap items-center gap-2.5 text-xs text-white/85">
                    @if ($movie->release_date)
                        <span>{{ $movie->release_date->format('Y') }}</span>
                    @endif
                    <span>{{ intdiv($movie->duration_minutes, 60) }}h {{ $movie->duration_minutes % 60 }}m</span>
                    <span class="px-1.5 py-0.5 rounded border border-white/25 text-[11px] font-semibold text-white">{{ $movie->age_rating?->value ?? $movie->age_rating }}</span>
                    @if ((float) $movie->avg_rating > 0)
                        <span class="px-2 py-0.5 rounded bg-amber-400 text-black font-bold text-[11px]">★ {{ number_format((float) $movie->avg_rating, 1) }}/5</span>
                    @endif
                    <span class="px-2 py-0.5 rounded bg-white/12 text-white text-[11px]">{{ $movie->status?->label() }}</span>
                </div>

                @if ($movie->director)
                    <div class="text-xs text-white/75">
                        <span class="text-white/50">Đạo diễn:</span> <strong class="text-white font-semibold">{{ $movie->director }}</strong>
                    </div>
                @endif

                @if ($movie->cast)
                    <div class="text-xs text-white/75">
                        <span class="text-white/50">Diễn viên:</span> <span class="text-white/90">{{ $movie->cast }}</span>
                    </div>
                @endif

                @if ($movie->description)
                    <p class="text-xs sm:text-sm text-white/85 leading-relaxed max-w-2xl">
                        {{ $movie->description }}
                    </p>
                @endif
            </div>

            <!-- Right Floating Glass Metadata Card -->
            <div class="lg:col-span-5 flex lg:justify-end">
                <div class="glass-panel rounded-2xl p-5 w-full max-w-xs space-y-2.5 text-xs">
                    <div class="flex justify-between gap-4">
                        <span class="text-white/55">Thời lượng</span>
                        <span class="text-white font-medium">{{ $movie->duration_minutes }} phút</span>
                    </div>
                    <div class="flex justify-between gap-4">
                        <span class="text-white/55">Quốc gia</span>
                        <span class="text-white font-medium">{{ $movie->country ?: 'Đang cập nhật' }}</span>
                    </div>
                    <div class="flex justify-between gap-4">
                        <span class="text-white/55">Khởi chiếu</span>
                        <span class="text-white font-medium">{{ $movie->release_date ? $movie->release_date->format('d/m/Y') : 'Đang cập nhật' }}</span>
                    </div>
                    <div class="flex justify-between gap-4">
                        <span class="text-white/55">Độ tuổi</span>
                        <span class="text-white font-medium">{{ $movie->age_rating?->value ?? $movie->age_rating }}</span>
                    </div>
                    <div class="flex justify-between gap-4">
                        <span class="text-white/55">Đánh giá TB</span>
                        <span class="text-amber-400 font-semibold">
                            {{ (float) $movie->avg_rating > 0 ? number_format((float) $movie->avg_rating, 1) . ' / 5 (' . $movie->review_count . ')' : 'Chưa có' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Showtimes & Reviews -->
    <section class="relative z-10 px-5 sm:px-10 pt-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Showtimes -->
        <div id="showtimes" class="lg:col-span-7 space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <h2 class="text-base sm:text-lg font-bold text-white">Lịch chiếu theo rạp & ngày</h2>
                <div class="flex flex-wrap gap-1.5">
                    <button type="button" @click="selectedCinemaId = ''; fetchShowtimes()"
                            class="px-3.5 py-1.5 rounded-full text-xs font-medium transition cursor-pointer"
                            :class="selectedCinemaId === '' ? 'bg-white text-black font-semibold' : 'bg-white/8 text-white/75 hover:bg-white/15 hover:text-white'">
                        Tất cả rạp
                    </button>
                    @foreach ($cinemas as $cinema)
                        <button type="button" @click="selectedCinemaId = '{{ $cinema->id }}'; fetchShowtimes()"
                                class="px-3.5 py-1.5 rounded-full text-xs font-medium transition cursor-pointer"
                                :class="selectedCinemaId === '{{ $cinema->id }}' ? 'bg-white text-black font-semibold' : 'bg-white/8 text-white/75 hover:bg-white/15 hover:text-white'">
                            {{ $cinema->name }}
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Date Picker Capsules -->
            <div class="flex gap-2 overflow-x-auto no-scrollbar pb-1">
                @foreach ($dateOptions as $opt)
                    <button type="button" @click="selectedDate = '{{ $opt['date'] }}'; fetchShowtimes()"
                            class="px-4 py-2.5 rounded-2xl text-center shrink-0 transition cursor-pointer relative"
                            :class="selectedDate === '{{ $opt['date'] }}' ? 'bg-white text-black' : 'glass-panel text-white/80 hover:bg-white/12'">
                        <div class="text-[11px] opacity-75">{{ $opt['dow'] }}</div>
                        <div class="text-xs font-bold mt-0.5">{{ $opt['label'] }}</div>
                        @if ($opt['has_showtime'])
                            <span class="block w-1.5 h-1.5 rounded-full mx-auto mt-1"
                                  :class="selectedDate === '{{ $opt['date'] }}' ? 'bg-black' : 'bg-emerald-400'"></span>
                        @endif
                    </button>
                @endforeach
            </div>

            <!-- Showtime Results via AJAX -->
            <div x-show="showtimesLoading" class="glass-panel rounded-2xl p-8 text-center text-xs text-white/65">
                Đang tải lịch chiếu...
            </div>

            <div x-show="!showtimesLoading && cinemaGroups.length === 0" x-cloak class="glass-panel rounded-2xl p-8 text-center text-xs text-white/70" x-text="showtimesMessage || 'Không có suất chiếu trong ngày này.'"></div>

            <div x-show="!showtimesLoading && cinemaGroups.length > 0" x-cloak class="space-y-4">
                <template x-for="group in cinemaGroups" :key="group.cinema_id">
                    <div class="glass-panel rounded-2xl p-5 space-y-4">
                        <div class="flex items-start justify-between gap-3 border-b border-white/8 pb-3">
                            <div>
                                <h3 class="text-sm font-bold text-white" x-text="group.cinema_name"></h3>
                                <p class="text-[11px] text-white/55 mt-0.5" x-text="group.cinema_address"></p>
                            </div>
                            <span class="text-[11px] text-white/55" x-text="group.cinema_city"></span>
                        </div>

                        <div class="flex flex-wrap gap-2.5">
                            <template x-for="st in group.showtimes" :key="st.id">
                                <div>
                                    <template x-if="st.is_past">
                                        <button type="button" disabled title="Suất chiếu đã qua giờ"
                                                class="px-4 py-2 rounded-xl bg-white/4 text-white/30 text-xs line-through cursor-not-allowed">
                                            <span x-text="st.start_time"></span>
                                            <span class="text-[10px] ml-1" x-text="st.format"></span>
                                        </button>
                                    </template>
                                    <template x-if="!st.is_past">
                                        <a :href="st.booking_url || '#'"
                                           @click="if (!st.booking_url) { $event.preventDefault(); showToast('Tính năng đặt vé hiện đang được hoàn thiện.', 'info'); }"
                                           class="inline-flex flex-col items-start px-4 py-2 rounded-xl bg-white/10 hover:bg-white hover:text-black border border-white/15 text-white transition">
                                            <div class="text-xs font-bold">
                                                <span x-text="st.start_time"></span>
                                                <span class="text-[10px] font-medium opacity-75 ml-1" x-text="st.format"></span>
                                            </div>
                                            <div class="text-[10px] opacity-75 mt-0.5">
                                                <span x-text="st.room_name"></span>
                                                <template x-if="st.min_price">
                                                    <span x-text="' · từ ' + formatVnd(st.min_price)"></span>
                                                </template>
                                            </div>
                                        </a>
                                    </template>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- Reviews -->
        <div id="reviews" class="lg:col-span-5 space-y-5">
            @include('reviews._form')
            @include('reviews._list')
        </div>
    </section>

    <!-- Trailer Modal -->
    <div x-show="trailerOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/85 backdrop-blur-md">
        <div @click.outside="trailerOpen = false; trailerData = null" class="w-full max-w-3xl glass-dark rounded-3xl overflow-hidden shadow-2xl">
            <div class="px-5 py-3.5 flex items-center justify-between border-b border-white/8">
                <span class="text-sm font-semibold text-white">{{ $movie->title }} — Trailer</span>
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
@endsection
