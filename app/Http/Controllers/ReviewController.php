<?php

namespace App\Http\Controllers;

use App\Enums\BookingStatus;
use App\Http\Requests\Review\StoreReviewRequest;
use App\Http\Requests\Review\UpdateReviewRequest;
use App\Http\Resources\ReviewResource;
use App\Models\Booking;
use App\Models\Movie;
use App\Models\Review;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(Request $request, Movie $movie): View|JsonResponse
    {
        $reviews = $movie->reviews()
            ->where('is_visible', true)
            ->with('user')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => [
                    'movie_id' => $movie->id,
                    'avg_rating' => (float) $movie->avg_rating,
                    'review_count' => (int) $movie->review_count,
                    'reviews' => ReviewResource::collection($reviews),
                    'meta' => [
                        'current_page' => $reviews->currentPage(),
                        'last_page' => $reviews->lastPage(),
                        'total' => $reviews->total(),
                    ],
                ],
            ]);
        }

        return view('reviews.index', [
            'movie' => $movie,
            'reviews' => $reviews,
        ]);
    }

    public function store(StoreReviewRequest $request, Movie $movie): RedirectResponse
    {
        $user = $request->user();

        $alreadyReviewed = $movie->reviews()
            ->where('user_id', $user->id)
            ->exists();

        if ($alreadyReviewed) {
            return redirect()
                ->route('movies.show', $movie->slug)
                ->with('error', 'Bạn đã đánh giá phim này rồi.');
        }

        $hasWatchedMovie = Booking::query()
            ->where('user_id', $user->id)
            ->where('status', BookingStatus::Paid->value)
            ->whereHas('showtime', function ($q) use ($movie) {
                $q->where('movie_id', $movie->id)
                    ->where('end_time', '<=', now());
            })
            ->exists();

        if (! $hasWatchedMovie) {
            return redirect()
                ->route('movies.show', $movie->slug)
                ->with('error', 'Bạn chỉ có thể đánh giá sau khi đã mua vé và xem xong suất chiếu của phim này.');
        }

        Review::create([
            'user_id' => $user->id,
            'movie_id' => $movie->id,
            'rating' => $request->validated('rating'),
            'comment' => $request->validated('comment'),
            'is_visible' => true,
        ]);

        $this->syncMovieRating($movie);

        return redirect()
            ->route('movies.show', $movie->slug)
            ->with('success', 'Cảm ơn bạn đã gửi đánh giá phim!');
    }

    public function update(UpdateReviewRequest $request, Review $review): RedirectResponse
    {
        if (! Gate::forUser($request->user())->allows('update', $review)) {
            abort(403, 'Bạn không có quyền chỉnh sửa đánh giá này.');
        }

        $review->update([
            'rating' => $request->validated('rating'),
            'comment' => $request->validated('comment'),
        ]);

        $movie = $review->movie;
        $this->syncMovieRating($movie);

        return redirect()
            ->route('movies.show', $movie->slug)
            ->with('success', 'Đã cập nhật đánh giá của bạn.');
    }

    public function destroy(Request $request, Review $review): RedirectResponse
    {
        if (! Gate::forUser($request->user())->allows('delete', $review)) {
            abort(403, 'Bạn không có quyền xóa đánh giá này.');
        }

        $movie = $review->movie;
        $review->delete();

        $this->syncMovieRating($movie);

        return redirect()
            ->route('movies.show', $movie->slug)
            ->with('success', 'Đã xóa đánh giá phim.');
    }

    private function syncMovieRating(Movie $movie): void
    {
        $stats = $movie->reviews()
            ->where('is_visible', true)
            ->selectRaw('COUNT(*) as total_count, COALESCE(AVG(rating), 0) as avg_score')
            ->first();

        $movie->update([
            'review_count' => (int) ($stats->total_count ?? 0),
            'avg_rating' => round((float) ($stats->avg_score ?? 0), 2),
        ]);
    }
}
