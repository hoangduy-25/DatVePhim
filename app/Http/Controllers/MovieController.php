<?php

namespace App\Http\Controllers;

use App\Enums\AgeRating;
use App\Enums\BookingStatus;
use App\Enums\MovieStatus;
use App\Enums\ShowtimeStatus;
use App\Models\Booking;
use App\Models\Cinema;
use App\Models\Movie;
use App\Models\Showtime;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MovieController extends Controller
{
    public function home(): View
    {
        if (! Schema::hasTable('movies')) {
            return view('movies.home', [
                'nowShowing' => collect(),
                'comingSoon' => collect(),
                'topMovies' => collect(),
                'allActiveMovies' => collect(),
                'genres' => collect(),
            ]);
        }

        $activeMovies = Movie::query()
            ->whereIn('status', [MovieStatus::NowShowing->value, MovieStatus::ComingSoon->value])
            ->orderByDesc('release_date')
            ->orderByDesc('id')
            ->get();

        $nowShowing = $activeMovies
            ->filter(fn (Movie $m) => $m->status === MovieStatus::NowShowing)
            ->values();

        $comingSoon = $activeMovies
            ->filter(fn (Movie $m) => $m->status === MovieStatus::ComingSoon)
            ->values();

        $topMovies = Movie::query()
            ->whereIn('status', [MovieStatus::NowShowing->value, MovieStatus::ComingSoon->value])
            ->orderByDesc('avg_rating')
            ->orderByDesc('review_count')
            ->limit(10)
            ->get();

        $genres = $this->extractDistinctGenres($activeMovies);

        return view('movies.home', [
            'nowShowing' => $nowShowing,
            'comingSoon' => $comingSoon,
            'topMovies' => $topMovies,
            'allActiveMovies' => $activeMovies->values(),
            'genres' => $genres,
        ]);
    }

    public function index(Request $request): View
    {
        $validator = Validator::make($request->query(), [
            'q' => ['nullable', 'string', 'max:120'],
            'keyword' => ['nullable', 'string', 'max:120'],
            'status' => ['nullable', 'string', Rule::in(['all', MovieStatus::NowShowing->value, MovieStatus::ComingSoon->value])],
            'genre' => ['nullable', 'string', 'max:100'],
            'country' => ['nullable', 'string', 'max:100'],
            'age_rating' => ['nullable', 'string', Rule::in(array_map(fn (AgeRating $r) => $r->value, AgeRating::cases()))],
        ]);

        $filters = $validator->fails() ? [] : $validator->valid();
        $keyword = trim((string) ($filters['q'] ?? $filters['keyword'] ?? ''));
        $status = (string) ($filters['status'] ?? 'all');
        $genre = trim((string) ($filters['genre'] ?? ''));
        $country = trim((string) ($filters['country'] ?? ''));
        $ageRating = trim((string) ($filters['age_rating'] ?? ''));

        $baseQuery = Movie::query()
            ->whereIn('status', [MovieStatus::NowShowing->value, MovieStatus::ComingSoon->value]);

        $hasAnyMovies = (clone $baseQuery)->exists();

        $movies = $baseQuery
            ->when($status !== '' && $status !== 'all', fn ($q) => $q->where('status', $status))
            ->when($keyword !== '', function ($q) use ($keyword) {
                $like = '%'.$keyword.'%';
                $q->where(function ($sub) use ($like) {
                    $sub->where('title', 'like', $like)
                        ->orWhere('director', 'like', $like)
                        ->orWhere('cast', 'like', $like);
                });
            })
            ->when($genre !== '', fn ($q) => $q->where('genre', 'like', '%'.$genre.'%'))
            ->when($country !== '', fn ($q) => $q->where('country', $country))
            ->when($ageRating !== '', fn ($q) => $q->where('age_rating', $ageRating))
            ->orderByRaw("CASE WHEN status = 'now_showing' THEN 0 ELSE 1 END")
            ->orderByDesc('release_date')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        $allActive = Movie::query()
            ->whereIn('status', [MovieStatus::NowShowing->value, MovieStatus::ComingSoon->value])
            ->get(['genre', 'country']);

        $genres = $this->extractDistinctGenres($allActive);
        $countries = $allActive->pluck('country')->filter()->unique()->sort()->values();

        return view('movies.index', [
            'movies' => $movies,
            'hasAnyMovies' => $hasAnyMovies,
            'genres' => $genres,
            'countries' => $countries,
            'ageRatings' => AgeRating::cases(),
            'filters' => [
                'q' => $keyword,
                'status' => $status,
                'genre' => $genre,
                'country' => $country,
                'age_rating' => $ageRating,
            ],
        ]);
    }

    public function show(Request $request, string $slug): View|RedirectResponse
    {
        $movie = Movie::where('slug', $slug)->first();

        if (! $movie) {
            return redirect()
                ->route('movies.index')
                ->with('error', 'Phim không tồn tại.');
        }

        $reviews = $movie->reviews()
            ->where('is_visible', true)
            ->with('user')
            ->latest()
            ->paginate(5)
            ->withQueryString();

        $cinemas = Cinema::query()
            ->where('status', 'active')
            ->orderBy('name')
            ->get();

        $scheduledDates = Showtime::query()
            ->where('movie_id', $movie->id)
            ->where('status', ShowtimeStatus::Scheduled->value)
            ->where('start_time', '>=', now()->startOfDay())
            ->orderBy('start_time')
            ->pluck('start_time')
            ->map(fn (Carbon $dt) => $dt->toDateString())
            ->unique()
            ->values();

        $dateOptions = collect(range(0, 6))->map(function (int $offset) use ($scheduledDates) {
            $date = now()->addDays($offset);
            $dateString = $date->toDateString();

            return [
                'date' => $dateString,
                'dow' => $this->vietnameseDayLabel($date),
                'label' => $date->format('d/m'),
                'has_showtime' => $scheduledDates->contains($dateString),
            ];
        });

        $defaultDate = $scheduledDates->first() ?? now()->toDateString();

        $user = $request->user();
        $userReview = null;
        $canReview = false;
        $reviewReason = null;

        if (! $user) {
            $reviewReason = 'Vui lòng đăng nhập để viết đánh giá phim.';
        } else {
            $userReview = $movie->reviews()->where('user_id', $user->id)->first();

            if ($userReview) {
                $reviewReason = 'Bạn đã đánh giá phim này. Bạn có thể chỉnh sửa hoặc xóa đánh giá của mình bên dưới.';
            } else {
                $hasWatchedMovie = Booking::query()
                    ->where('user_id', $user->id)
                    ->where('status', BookingStatus::Paid->value)
                    ->whereHas('showtime', function ($q) use ($movie) {
                        $q->where('movie_id', $movie->id)
                            ->where('end_time', '<=', now());
                    })
                    ->exists();

                if ($hasWatchedMovie) {
                    $canReview = true;
                } else {
                    $reviewReason = 'Chỉ khách hàng đã mua vé và xem xong suất chiếu của phim này mới có thể đánh giá.';
                }
            }
        }

        return view('movies.show', [
            'movie' => $movie,
            'reviews' => $reviews,
            'cinemas' => $cinemas,
            'dateOptions' => $dateOptions,
            'defaultDate' => $defaultDate,
            'userReview' => $userReview,
            'canReview' => $canReview,
            'reviewReason' => $reviewReason,
        ]);
    }

    private function extractDistinctGenres($movies)
    {
        return $movies
            ->pluck('genre')
            ->filter()
            ->flatMap(fn (string $g) => array_map('trim', explode(',', $g)))
            ->filter()
            ->unique()
            ->sort()
            ->values();
    }

    private function vietnameseDayLabel(Carbon $date): string
    {
        if ($date->isToday()) {
            return 'Hôm nay';
        }

        return match ($date->dayOfWeek) {
            Carbon::SUNDAY => 'CN',
            Carbon::MONDAY => 'T2',
            Carbon::TUESDAY => 'T3',
            Carbon::WEDNESDAY => 'T4',
            Carbon::THURSDAY => 'T5',
            Carbon::FRIDAY => 'T6',
            Carbon::SATURDAY => 'T7',
            default => '',
        };
    }
}
