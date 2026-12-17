<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class MovieController extends Controller
{
    use ApiResponse;

    public function trailer(Movie $movie): JsonResponse
    {
        $rawUrl = trim((string) $movie->trailer_url);

        if ($rawUrl === '') {
            return $this->error('Phim chưa có trailer.', 404);
        }

        [$embedUrl, $type] = $this->normalizeTrailerUrl($rawUrl);

        return $this->success([
            'movie_id' => $movie->id,
            'title' => $movie->title,
            'trailer_url' => $rawUrl,
            'embed_url' => $embedUrl,
            'type' => $type,
        ], 'Lấy trailer phim thành công.');
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function normalizeTrailerUrl(string $url): array
    {
        if (preg_match('/\.(mp4|webm|ogg)(\?.*)?$/i', $url)) {
            return [$url, 'video'];
        }

        if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $url, $matches)) {
            return ['https://www.youtube.com/embed/'.$matches[1].'?autoplay=1&rel=0', 'embed'];
        }

        return [$url, 'embed'];
    }
}
