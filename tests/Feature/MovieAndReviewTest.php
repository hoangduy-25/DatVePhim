<?php

namespace Tests\Feature;

use App\Enums\AgeRating;
use App\Enums\BookingStatus;
use App\Enums\MovieStatus;
use App\Enums\RoomType;
use App\Enums\SeatType;
use App\Enums\ShowtimeStatus;
use App\Enums\UserRole;
use App\Models\Booking;
use App\Models\Cinema;
use App\Models\Movie;
use App\Models\Review;
use App\Models\Room;
use App\Models\Showtime;
use App\Models\ShowtimePrice;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MovieAndReviewTest extends TestCase
{
    use RefreshDatabase;

    private function createMovie(array $overrides = []): Movie
    {
        return Movie::create(array_merge([
            'title' => 'Dune: Part Two',
            'slug' => 'dune-part-two-'.uniqid(),
            'description' => 'Paul Atreides hợp lực cùng tộc người Fremen.',
            'genre' => 'Hành động, Khoa học viễn tưởng',
            'duration_minutes' => 166,
            'director' => 'Denis Villeneuve',
            'cast' => 'Timothée Chalamet, Zendaya',
            'country' => 'Mỹ',
            'age_rating' => AgeRating::T16,
            'release_date' => now()->subDays(3)->toDateString(),
            'poster_url' => 'https://example.com/poster.jpg',
            'backdrop_url' => 'https://example.com/backdrop.jpg',
            'trailer_url' => 'https://www.youtube.com/watch?v=Way9Dexny3w',
            'status' => MovieStatus::NowShowing,
            'avg_rating' => 0,
            'review_count' => 0,
        ], $overrides));
    }

    private function createCinemaWithRoom(string $cinemaName = 'PTFilm Nguyễn Du'): array
    {
        $cinema = Cinema::create([
            'name' => $cinemaName,
            'slug' => 'cinema-'.uniqid(),
            'address' => '116 Nguyễn Du, Quận 1',
            'city' => 'TP. Hồ Chí Minh',
            'phone' => '02838221188',
            'status' => 'active',
        ]);

        $room = Room::create([
            'cinema_id' => $cinema->id,
            'name' => 'Phòng IMAX 01',
            'room_type' => RoomType::Imax,
            'total_rows' => 6,
            'total_cols' => 8,
            'status' => 'active',
        ]);

        return [$cinema, $room];
    }

    public function test_home_and_movie_catalog_list_and_hide_ended_movies(): void
    {
        $nowShowing = $this->createMovie([
            'title' => 'Phim Đang Chiếu',
            'slug' => 'phim-dang-chieu',
            'status' => MovieStatus::NowShowing,
        ]);
        $comingSoon = $this->createMovie([
            'title' => 'Phim Sắp Chiếu',
            'slug' => 'phim-sap-chieu',
            'status' => MovieStatus::ComingSoon,
        ]);
        $ended = $this->createMovie([
            'title' => 'Phim Ngừng Chiếu',
            'slug' => 'phim-ngung-chieu',
            'status' => MovieStatus::Ended,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee($nowShowing->title);

        $this->get(route('movies.index'))
            ->assertOk()
            ->assertSee($nowShowing->title)
            ->assertSee($comingSoon->title)
            ->assertDontSee($ended->title);

        $this->get(route('movies.index', ['status' => 'coming_soon']))
            ->assertOk()
            ->assertSee($comingSoon->title)
            ->assertDontSee($nowShowing->title);
    }

    public function test_search_and_filter_movies(): void
    {
        $movieA = $this->createMovie([
            'title' => 'Interstellar',
            'slug' => 'interstellar-test',
            'director' => 'Christopher Nolan',
            'cast' => 'Matthew McConaughey',
            'genre' => 'Khoa học viễn tưởng, Phiêu lưu',
            'country' => 'Mỹ',
            'age_rating' => AgeRating::T13,
        ]);
        $movieB = $this->createMovie([
            'title' => 'Conan Movie',
            'slug' => 'conan-movie-test',
            'director' => 'Katsuya Shigehara',
            'cast' => 'Minami Takayama',
            'genre' => 'Hoạt hình, Trinh thám',
            'country' => 'Nhật Bản',
            'age_rating' => AgeRating::P,
        ]);

        // Search by director
        $this->get(route('movies.index', ['q' => 'Nolan']))
            ->assertOk()
            ->assertSee($movieA->title)
            ->assertDontSee($movieB->title);

        // Multi-criteria filter
        $this->get(route('movies.index', [
            'genre' => 'Hoạt hình',
            'country' => 'Nhật Bản',
            'age_rating' => 'P',
        ]))
            ->assertOk()
            ->assertSee($movieB->title)
            ->assertDontSee($movieA->title);

        // No match message
        $this->get(route('movies.index', ['q' => 'KhongTonTaiXYZ']))
            ->assertOk()
            ->assertSee('Không tìm thấy phim phù hợp');
    }

    public function test_view_movie_detail_and_missing_movie_redirects(): void
    {
        $movie = $this->createMovie([
            'title' => 'Inside Out 2',
            'slug' => 'inside-out-2',
        ]);

        $this->get(route('movies.show', $movie->slug))
            ->assertOk()
            ->assertSee('Inside Out 2')
            ->assertSee($movie->director);

        $this->get(route('movies.show', 'phim-khong-ton-tai'))
            ->assertRedirect(route('movies.index'))
            ->assertSessionHas('error', 'Phim không tồn tại.');
    }

    public function test_api_movie_trailer_normalizes_youtube_and_handles_missing_trailer(): void
    {
        $movieWithTrailer = $this->createMovie([
            'trailer_url' => 'https://www.youtube.com/watch?v=Way9Dexny3w',
        ]);
        $movieWithoutTrailer = $this->createMovie([
            'trailer_url' => null,
        ]);

        $this->getJson(route('api.movies.trailer', $movieWithTrailer))
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.type', 'embed')
            ->assertJsonPath('data.embed_url', 'https://www.youtube.com/embed/Way9Dexny3w?autoplay=1&rel=0');

        $this->getJson(route('api.movies.trailer', $movieWithoutTrailer))
            ->assertStatus(404)
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Phim chưa có trailer.');
    }

    public function test_api_showtimes_filters_by_cinema_date_and_marks_past_showtimes(): void
    {
        $movie = $this->createMovie();
        [$cinema1, $room1] = $this->createCinemaWithRoom('PTFilm Quận 1');
        [$cinema2, $room2] = $this->createCinemaWithRoom('PTFilm Quận 7');

        $today = now()->toDateString();

        $pastShowtime = Showtime::create([
            'movie_id' => $movie->id,
            'room_id' => $room1->id,
            'start_time' => now()->subHours(2),
            'end_time' => now()->subMinutes(10),
            'format' => RoomType::TwoD,
            'status' => ShowtimeStatus::Scheduled,
        ]);

        $futureShowtime = Showtime::create([
            'movie_id' => $movie->id,
            'room_id' => $room1->id,
            'start_time' => now()->addHours(2),
            'end_time' => now()->addHours(4),
            'format' => RoomType::Imax,
            'status' => ShowtimeStatus::Scheduled,
        ]);

        ShowtimePrice::create([
            'showtime_id' => $futureShowtime->id,
            'seat_type' => SeatType::Standard,
            'price' => 85000,
        ]);

        // Cancelled showtime must not be returned
        Showtime::create([
            'movie_id' => $movie->id,
            'room_id' => $room2->id,
            'start_time' => now()->addHours(3),
            'end_time' => now()->addHours(5),
            'format' => RoomType::TwoD,
            'status' => ShowtimeStatus::Cancelled,
        ]);

        $response = $this->getJson(route('api.movies.showtimes', [
            'movie' => $movie->id,
            'date' => $today,
            'cinema_id' => $cinema1->id,
        ]));

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.total', 2)
            ->assertJsonPath('data.cinemas.0.cinema_id', $cinema1->id);

        $showtimesData = collect($response->json('data.showtimes'));
        $this->assertTrue($showtimesData->firstWhere('id', $pastShowtime->id)['is_past']);
        $this->assertFalse($showtimesData->firstWhere('id', $futureShowtime->id)['is_past']);
        $this->assertSame(85000, $showtimesData->firstWhere('id', $futureShowtime->id)['min_price']);
    }

    public function test_review_lifecycle_permissions_and_avg_rating_sync(): void
    {
        $movie = $this->createMovie();
        [, $room] = $this->createCinemaWithRoom();

        $customer = User::factory()->create(['role' => UserRole::Customer]);
        $otherCustomer = User::factory()->create(['role' => UserRole::Customer]);
        $admin = User::factory()->create(['role' => UserRole::Admin]);

        // Guest cannot post review
        $this->post(route('movies.reviews.store', $movie->slug), [
            'rating' => 5,
            'comment' => 'Phim hay',
        ])->assertRedirect(route('login'));

        // Customer without booking cannot post review
        $this->actingAs($customer)
            ->post(route('movies.reviews.store', $movie->slug), [
                'rating' => 5,
                'comment' => 'Chưa xem nhưng đánh giá',
            ])
            ->assertRedirect(route('movies.show', $movie->slug))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('reviews', 0);

        // Customer with paid booking whose showtime has NOT ended yet cannot review
        $futureShowtime = Showtime::create([
            'movie_id' => $movie->id,
            'room_id' => $room->id,
            'start_time' => now()->addHours(2),
            'end_time' => now()->addHours(4),
            'format' => RoomType::TwoD,
            'status' => ShowtimeStatus::Scheduled,
        ]);
        Booking::create([
            'booking_code' => 'PTF-FUTURE-01',
            'user_id' => $customer->id,
            'showtime_id' => $futureShowtime->id,
            'total_amount' => 85000,
            'status' => BookingStatus::Paid,
        ]);

        $this->actingAs($customer)
            ->post(route('movies.reviews.store', $movie->slug), [
                'rating' => 5,
                'comment' => 'Suất chưa chiếu xong',
            ])
            ->assertSessionHas('error');

        $this->assertDatabaseCount('reviews', 0);

        // Customer with paid booking & finished showtime CAN review
        $pastShowtime = Showtime::create([
            'movie_id' => $movie->id,
            'room_id' => $room->id,
            'start_time' => now()->subHours(4),
            'end_time' => now()->subHours(2),
            'format' => RoomType::TwoD,
            'status' => ShowtimeStatus::Completed,
        ]);
        Booking::create([
            'booking_code' => 'PTF-PAST-01',
            'user_id' => $customer->id,
            'showtime_id' => $pastShowtime->id,
            'total_amount' => 85000,
            'status' => BookingStatus::Paid,
        ]);

        $this->actingAs($customer)
            ->post(route('movies.reviews.store', $movie->slug), [
                'rating' => 5,
                'comment' => 'Âm thanh hình ảnh rất tốt!',
            ])
            ->assertRedirect(route('movies.show', $movie->slug))
            ->assertSessionHas('success');

        $review = Review::firstOrFail();
        $movie->refresh();
        $this->assertEquals(5.0, (float) $movie->avg_rating);
        $this->assertSame(1, $movie->review_count);

        // View review list page & JSON
        $this->get(route('movies.reviews.index', $movie->slug))
            ->assertOk()
            ->assertSee('Âm thanh hình ảnh rất tốt!');

        // Cannot submit duplicate review for same movie
        $this->actingAs($customer)
            ->post(route('movies.reviews.store', $movie->slug), [
                'rating' => 4,
                'comment' => 'Đánh giá lần 2',
            ])
            ->assertSessionHas('error');
        $this->assertDatabaseCount('reviews', 1);

        // Other user & Admin cannot edit someone else's review
        $this->actingAs($otherCustomer)
            ->put(route('reviews.update', $review), ['rating' => 1, 'comment' => 'Hack'])
            ->assertForbidden();
        $this->actingAs($admin)
            ->put(route('reviews.update', $review), ['rating' => 1, 'comment' => 'Admin edit'])
            ->assertForbidden();

        // Owner can edit their own review and avg_rating recalculates
        $this->actingAs($customer)
            ->put(route('reviews.update', $review), [
                'rating' => 3,
                'comment' => 'Xem lại thấy ổn.',
            ])
            ->assertRedirect(route('movies.show', $movie->slug))
            ->assertSessionHas('success');

        $movie->refresh();
        $this->assertEquals(3.0, (float) $movie->avg_rating);
        $this->assertSame(1, $movie->review_count);

        // Other customer cannot delete review
        $this->actingAs($otherCustomer)
            ->delete(route('reviews.destroy', $review))
            ->assertForbidden();

        // Admin CAN delete any customer review and avg_rating resets to 0
        $this->actingAs($admin)
            ->delete(route('reviews.destroy', $review))
            ->assertRedirect(route('movies.show', $movie->slug))
            ->assertSessionHas('success');

        $this->assertDatabaseCount('reviews', 0);
        $movie->refresh();
        $this->assertEquals(0.0, (float) $movie->avg_rating);
        $this->assertSame(0, $movie->review_count);
    }
}
