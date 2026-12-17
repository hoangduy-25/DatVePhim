<?php

namespace App\Http\Controllers\Api;

use App\Enums\ShowtimeStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\ShowtimeResource;
use App\Models\Movie;
use App\Models\Showtime;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ShowtimeController extends Controller
{
    use ApiResponse;

    public function index(Request $request, ?Movie $movie = null): JsonResponse
    {
        $input = array_merge($request->query(), $movie ? ['movie_id' => $movie->id] : []);

        $validator = Validator::make($input, [
            'movie_id' => ['required', 'integer', 'exists:movies,id'],
            'date' => ['nullable', 'date_format:Y-m-d'],
            'cinema_id' => ['nullable', 'integer', 'exists:cinemas,id'],
        ], [
            'movie_id.required' => 'Thiếu mã phim cần tra cứu lịch chiếu.',
            'movie_id.exists' => 'Phim không tồn tại.',
            'date.date_format' => 'Định dạng ngày chiếu không hợp lệ (YYYY-MM-DD).',
            'cinema_id.exists' => 'Cụm rạp không tồn tại.',
        ]);

        if ($validator->fails()) {
            return $this->error('Dữ liệu tra cứu lịch chiếu không hợp lệ.', 422, $validator->errors());
        }

        $validated = $validator->validated();
        $date = $validated['date'] ?? now()->toDateString();
        $cinemaId = $validated['cinema_id'] ?? null;

        $showtimes = Showtime::query()
            ->with(['room.cinema', 'prices'])
            ->where('movie_id', $validated['movie_id'])
            ->where('status', ShowtimeStatus::Scheduled->value)
            ->whereDate('start_time', $date)
            ->when($cinemaId, fn ($q) => $q->whereHas('room', fn ($r) => $r->where('cinema_id', $cinemaId)))
            ->orderBy('start_time')
            ->get();

        $groupedByCinema = $showtimes
            ->groupBy(fn (Showtime $st) => $st->room?->cinema_id ?? 0)
            ->map(function ($cinemaShowtimes) use ($request) {
                /** @var Showtime $first */
                $first = $cinemaShowtimes->first();
                $cinema = $first->room?->cinema;

                return [
                    'cinema_id' => $cinema?->id,
                    'cinema_name' => $cinema?->name ?? 'Cụm rạp PTFilm',
                    'cinema_address' => $cinema?->address,
                    'cinema_city' => $cinema?->city,
                    'showtimes' => ShowtimeResource::collection($cinemaShowtimes)->resolve($request),
                ];
            })
            ->values();

        return $this->success([
            'movie_id' => (int) $validated['movie_id'],
            'date' => $date,
            'cinema_id' => $cinemaId ? (int) $cinemaId : null,
            'total' => $showtimes->count(),
            'cinemas' => $groupedByCinema,
            'showtimes' => ShowtimeResource::collection($showtimes)->resolve($request),
        ], $showtimes->isEmpty() ? 'Không có suất chiếu trong ngày này.' : 'Lấy lịch chiếu thành công.');
    }
}
