@extends('layouts.app')

@section('title', 'Chọn suất chiếu — PTFilm')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 py-6 sm:py-8 space-y-6">
    <!-- Step Header -->
    <div class="flex items-center justify-between gap-4">
        <a href="{{ route('home') }}"
           class="w-10 h-10 rounded-full bg-white/[0.06] border border-white/10 hover:bg-white/12 flex items-center justify-center text-neutral-200 transition">
            <i data-lucide="chevron-left" class="w-5 h-5"></i>
        </a>

        <div class="flex items-center gap-2 text-xs text-neutral-500">
            <span class="text-white font-semibold">Suất chiếu</span>
            <span>·</span>
            <span>Ghế</span>
            <span>·</span>
            <span>Combo</span>
            <span>·</span>
            <span>Thanh toán</span>
        </div>

        <div class="w-10"></div>
    </div>

    <div class="space-y-1">
        <h1 class="text-xl sm:text-2xl font-bold text-white tracking-tight">Chọn phim, ngày & suất chiếu</h1>
        <p class="text-xs sm:text-sm text-neutral-400">Chọn suất chiếu phù hợp để mở sơ đồ chọn ghế.</p>
    </div>

    @if ($movies->isEmpty())
        <div class="glass-panel rounded-3xl p-10 text-center space-y-3">
            <div class="w-12 h-12 rounded-2xl bg-white/8 flex items-center justify-center mx-auto text-neutral-400">
                <i data-lucide="calendar-x" class="w-6 h-6"></i>
            </div>
            <h2 class="text-base font-semibold text-white">Chưa có suất chiếu khả dụng</h2>
            <p class="text-xs text-neutral-400">Hiện tại chưa có phim nào có suất chiếu sắp tới. Vui lòng quay lại sau.</p>
            <div class="pt-2">
                <a href="{{ route('home') }}" class="btn-white-pill px-6 h-10 inline-flex items-center text-xs">Về trang chủ</a>
            </div>
        </div>
    @else
        <!-- Movie Selector -->
        <div class="space-y-2.5">
            <div class="text-xs font-semibold text-neutral-400 uppercase tracking-wider">1. Chọn phim</div>
            <div class="flex gap-3 overflow-x-auto no-scrollbar pb-1">
                @foreach ($movies as $movie)
                    @php $isActiveMovie = $selectedMovie && $selectedMovie->id === $movie->id; @endphp
                    <a href="{{ route('bookings.create', array_filter(['movie_id' => $movie->id])) }}"
                       class="shrink-0 w-44 sm:w-48 rounded-2xl p-2.5 transition flex items-center gap-3 {{ $isActiveMovie ? 'bg-white text-black' : 'glass-panel text-white hover:bg-white/12' }}">
                        @if ($movie->poster_url)
                            <img src="{{ $movie->poster_url }}" alt="{{ $movie->title }}"
                                 class="w-11 h-16 rounded-lg object-cover shrink-0 bg-white/10">
                        @else
                            <div class="w-11 h-16 rounded-lg bg-white/10 flex items-center justify-center shrink-0">
                                <i data-lucide="film" class="w-4 h-4 opacity-60"></i>
                            </div>
                        @endif
                        <div class="min-w-0">
                            <div class="text-xs font-bold leading-snug line-clamp-2">{{ $movie->title }}</div>
                            <div class="text-[11px] mt-1 {{ $isActiveMovie ? 'text-black/65' : 'text-neutral-400' }}">
                                {{ $movie->duration_minutes }} phút · {{ $movie->age_rating?->value ?? $movie->age_rating }}
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Date Strip -->
        <div class="space-y-2.5">
            <div class="text-xs font-semibold text-neutral-400 uppercase tracking-wider">2. Chọn ngày chiếu</div>
            <div class="flex gap-2 overflow-x-auto no-scrollbar pb-1">
                @foreach ($dateOptions as $opt)
                    @php $isActiveDate = $selectedDate === $opt['date']; @endphp
                    <a href="{{ route('bookings.create', array_filter(['movie_id' => $selectedMovie?->id, 'cinema_id' => $selectedCinemaId, 'date' => $opt['date']])) }}"
                       class="px-4 py-2.5 rounded-2xl text-center shrink-0 transition relative {{ $isActiveDate ? 'bg-white text-black' : 'glass-panel text-white/80 hover:bg-white/12' }}">
                        <div class="text-[11px] {{ $isActiveDate ? 'text-black/65' : 'text-neutral-400' }}">{{ $opt['dow'] }}</div>
                        <div class="text-xs font-bold mt-0.5 tabular-nums">{{ $opt['label'] }}</div>
                        @if ($opt['has_showtime'])
                            <span class="block w-1.5 h-1.5 rounded-full mx-auto mt-1 {{ $isActiveDate ? 'bg-black' : 'bg-emerald-400' }}"></span>
                        @endif
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Cinema Filter -->
        @if ($cinemas->isNotEmpty())
            <div class="space-y-2.5">
                <div class="text-xs font-semibold text-neutral-400 uppercase tracking-wider">3. Chọn cụm rạp</div>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('bookings.create', array_filter(['movie_id' => $selectedMovie?->id, 'date' => $selectedDate])) }}"
                       class="px-4 py-2 rounded-full text-xs font-medium transition {{ $selectedCinemaId === null ? 'bg-white text-black font-semibold' : 'bg-white/[0.06] border border-white/10 text-neutral-300 hover:bg-white/12' }}">
                        Tất cả rạp
                    </a>
                    @foreach ($cinemas as $cinema)
                        @php $isActiveCinema = $selectedCinemaId === $cinema->id; @endphp
                        <a href="{{ route('bookings.create', array_filter(['movie_id' => $selectedMovie?->id, 'cinema_id' => $cinema->id, 'date' => $selectedDate])) }}"
                           class="px-4 py-2 rounded-full text-xs font-medium transition {{ $isActiveCinema ? 'bg-white text-black font-semibold' : 'bg-white/[0.06] border border-white/10 text-neutral-300 hover:bg-white/12' }}">
                            {{ $cinema->name }}
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Showtime List -->
        <div class="space-y-3 pt-1">
            <div class="text-xs font-semibold text-neutral-400 uppercase tracking-wider">4. Chọn giờ chiếu</div>

            @if ($cinemaGroups->isEmpty())
                <div class="glass-panel rounded-2xl p-8 text-center space-y-2">
                    <i data-lucide="clock-alert" class="w-6 h-6 text-neutral-500 mx-auto"></i>
                    <p class="text-sm font-medium text-white">Không có suất chiếu</p>
                    <p class="text-xs text-neutral-400">Vui lòng chọn ngày khác hoặc cụm rạp khác.</p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach ($cinemaGroups as $group)
                        @php $cinema = $group['cinema']; @endphp
                        <div class="glass-panel rounded-2xl p-5 space-y-4">
                            <div class="flex items-start justify-between gap-3 border-b border-white/8 pb-3">
                                <div>
                                    <h3 class="text-sm font-bold text-white">{{ $cinema?->name ?? 'PTFilm Cinema' }}</h3>
                                    @if ($cinema?->address)
                                        <p class="text-xs text-neutral-400 mt-0.5 flex items-center gap-1.5">
                                            <i data-lucide="map-pin" class="w-3.5 h-3.5 shrink-0"></i>
                                            <span>{{ $cinema->address }}</span>
                                        </p>
                                    @endif
                                </div>
                                <span class="text-[11px] text-neutral-400 shrink-0">{{ $group['showtimes']->count() }} suất</span>
                            </div>

                            <div class="flex flex-wrap gap-2.5">
                                @foreach ($group['showtimes'] as $showtime)
                                    @php
                                        $minPrice = $showtime->prices->min('price');
                                    @endphp
                                    <form method="POST" action="{{ route('bookings.select-showtime') }}">
                                        @csrf
                                        <input type="hidden" name="showtime_id" value="{{ $showtime->id }}">
                                        <button type="submit"
                                                class="group text-left px-4 py-2.5 rounded-xl bg-white/[0.08] hover:bg-white hover:text-black border border-white/12 text-white transition cursor-pointer min-w-[118px]">
                                            <div class="text-sm font-bold tabular-nums">
                                                {{ $showtime->start_time->format('H:i') }}
                                                <span class="text-[11px] font-normal text-neutral-400 group-hover:text-black/60">
                                                    ~ {{ $showtime->end_time->format('H:i') }}
                                                </span>
                                            </div>
                                            <div class="text-[11px] text-neutral-400 group-hover:text-black/70 mt-0.5">
                                                {{ $showtime->format?->value ?? $showtime->format }} · {{ $showtime->room?->name }}
                                            </div>
                                            @if ($minPrice !== null)
                                                <div class="text-[11px] font-semibold text-emerald-400 group-hover:text-emerald-700 mt-1 tabular-nums">
                                                    Từ {{ number_format($minPrice, 0, ',', '.') }}đ
                                                </div>
                                            @endif
                                        </button>
                                    </form>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @endif
</div>
@endsection
