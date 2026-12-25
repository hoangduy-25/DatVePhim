<?php

namespace App\Http\Controllers;

use App\Enums\MovieStatus;
use App\Http\Requests\Admin\StoreMovieRequest;
use App\Http\Requests\Admin\UpdateMovieRequest;
use App\Models\Movie;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class MovieController extends Controller
{
    public function index()
    {
        $movies = Movie::query()
            ->orderByDesc('release_date')
            ->get()
            ->map(fn (Movie $movie) => $this->movieData($movie));

        return view('admin.movies.index', compact('movies'));
    }

    public function store(StoreMovieRequest $request): JsonResponse
    {
        $data = $request->validated();
        $poster = $data['poster'] ?? null;
        unset($data['poster']);

        if ($poster) {
            $data['poster_url'] = $poster->store('movie-posters', 'public');
        }

        $data['slug'] = $this->uniqueSlug($data['title']);

        try {
            $movie = Movie::create($data);
        } catch (Throwable $exception) {
            if (isset($data['poster_url'])) {
                Storage::disk('public')->delete($data['poster_url']);
            }

            throw $exception;
        }

        return response()->json([
            'message' => 'Đã thêm phim mới.',
            'movie' => $this->movieData($movie),
        ], 201);
    }

    public function update(UpdateMovieRequest $request, Movie $movie): JsonResponse
    {
        $data = $request->validated();
        $poster = $data['poster'] ?? null;
        unset($data['poster']);

        if (($data['status'] ?? null) === MovieStatus::Ended->value
            && $movie->status !== MovieStatus::Ended
            && $movie->hasFuturePaidShowtimes()) {
            return response()->json([
                'message' => 'Không thể ngừng chiếu khi còn suất chiếu tương lai đã bán vé.',
            ], 422);
        }

        $oldPosterPath = $this->localPosterPath($movie->poster_url);
        $newPosterPath = $poster?->store('movie-posters', 'public');

        if ($newPosterPath) {
            $data['poster_url'] = $newPosterPath;
        }

        if (isset($data['title'])) {
            $data['slug'] = $this->uniqueSlug($data['title'], $movie->id);
        }

        try {
            $movie->update($data);
        } catch (Throwable $exception) {
            if ($newPosterPath) {
                Storage::disk('public')->delete($newPosterPath);
            }

            throw $exception;
        }

        if ($newPosterPath && $oldPosterPath && $oldPosterPath !== $newPosterPath) {
            Storage::disk('public')->delete($oldPosterPath);
        }

        return response()->json([
            'message' => 'Đã cập nhật thông tin phim.',
            'movie' => $this->movieData($movie->refresh()),
        ]);
    }

    public function toggleStatus(Movie $movie): JsonResponse
    {
        if ($movie->status !== MovieStatus::Ended && $movie->hasFuturePaidShowtimes()) {
            return response()->json([
                'message' => 'Không thể ngừng chiếu khi còn suất chiếu tương lai đã bán vé.',
            ], 422);
        }

        $movie->status = $movie->status === MovieStatus::Ended
            ? MovieStatus::NowShowing
            : MovieStatus::Ended;
        $movie->save();

        return response()->json([
            'message' => 'Đã đổi trạng thái phim.',
            'status' => $movie->status->value,
        ]);
    }

    /** @return array<string, mixed> */
    private function movieData(Movie $movie): array
    {
        return [
            'id' => $movie->id,
            'title' => $movie->title,
            'genre' => $movie->genre,
            'duration_minutes' => $movie->duration_minutes,
            'director' => $movie->director,
            'country' => $movie->country,
            'age_rating' => $movie->age_rating->value,
            'release_date' => $movie->release_date?->format('Y-m-d'),
            'status' => $movie->status->value,
            'poster_url' => $this->posterUrl($movie->poster_url),
            'avg_rating' => $movie->avg_rating,
        ];
    }

    private function posterUrl(?string $posterUrl): ?string
    {
        if (! $posterUrl || filter_var($posterUrl, FILTER_VALIDATE_URL)) {
            return $posterUrl;
        }

        $path = $this->localPosterPath($posterUrl);

        return $path ? asset('storage/'.$path) : $posterUrl;
    }

    private function localPosterPath(?string $posterUrl): ?string
    {
        if (! $posterUrl || filter_var($posterUrl, FILTER_VALIDATE_URL)) {
            return null;
        }

        if (str_starts_with($posterUrl, '/storage/')) {
            return substr($posterUrl, strlen('/storage/'));
        }

        return ltrim($posterUrl, '/');
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title) ?: 'movie';
        $slug = $baseSlug;
        $suffix = 2;

        while (Movie::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists()) {
            $slug = $baseSlug.'-'.$suffix++;
        }

        return $slug;
    }
}