@extends('layouts.app')

@section('title', 'Đánh giá phim ' . $movie->title . ' — PTFilm')

@section('content')
<div class="max-w-3xl mx-auto px-5 sm:px-8 py-10 space-y-6">
    <div class="flex items-center justify-between gap-4">
        <div>
            <a href="{{ route('movies.show', $movie->slug) }}" class="text-xs text-white/60 hover:text-white transition">
                ← Quay lại trang phim
            </a>
            <h1 class="text-2xl font-bold text-white mt-1">Đánh giá: {{ $movie->title }}</h1>
            <p class="text-xs text-white/60 mt-1">
                @if ((float) $movie->avg_rating > 0)
                    Điểm trung bình: <strong class="text-amber-400">★ {{ number_format((float) $movie->avg_rating, 2) }}/5</strong> ({{ $movie->review_count }} đánh giá)
                @else
                    Chưa có đánh giá nào
                @endif
            </p>
        </div>
    </div>

    @include('reviews._list')
</div>
@endsection
