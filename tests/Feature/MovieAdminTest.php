<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Enums\MovieStatus;
use App\Enums\ShowtimeStatus;
use App\Enums\UserRole;
use App\Models\Booking;
use App\Models\Cinema;
use App\Models\Movie;
use App\Models\Room;
use App\Models\Showtime;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MovieAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_render_movie_management_page(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.movies.index'))
            ->assertOk()
            ->assertViewIs('admin.movies.index');
    }

    public function test_admin_can_create_movie_with_poster(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->postJson(route('admin.movies.store'), [
            'title' => 'New Feature Film',
            'genre' => 'Drama',
            'duration_minutes' => 110,
            'director' => 'Test Director',
            'country' => 'Vietnam',
            'age_rating' => 'T13',
            'release_date' => '2026-12-30',
            'status' => MovieStatus::ComingSoon->value,
            'poster' => $this->fakePoster(),
        ]);

        $response->assertCreated()
            ->assertJsonPath('movie.title', 'New Feature Film')
            ->assertJsonPath('movie.release_date', '2026-12-30');

        $movie = Movie::firstOrFail();
        $this->assertTrue(Storage::disk('public')->exists($movie->poster_url));
        $this->assertSame('new-feature-film', $movie->slug);
    }

    public function test_updating_poster_deletes_the_previous_local_file(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('movie-posters/old.jpg', 'old poster');
        $admin = User::factory()->admin()->create();
        $movie = $this->makeMovie(['poster_url' => 'movie-posters/old.jpg']);

        $this->actingAs($admin)->putJson(route('admin.movies.update', $movie), [
            'title' => $movie->title,
            'genre' => $movie->genre,
            'duration_minutes' => $movie->duration_minutes,
            'age_rating' => $movie->age_rating->value,
            'status' => $movie->status->value,
            'poster' => $this->fakePoster(),
        ])->assertOk();

        $movie->refresh();
        $this->assertFalse(Storage::disk('public')->exists('movie-posters/old.jpg'));
        $this->assertTrue(Storage::disk('public')->exists($movie->poster_url));
    }

    public function test_movie_cannot_be_ended_with_a_future_paid_showtime(): void
    {
        $admin = User::factory()->admin()->create();
        $movie = $this->makeMovie();
        $this->createBookingForFutureShowtime($movie, BookingStatus::Paid);

        $this->actingAs($admin)
            ->patchJson(route('admin.movies.toggle-status', $movie))
            ->assertUnprocessable();

        $this->assertSame(MovieStatus::NowShowing, $movie->fresh()->status);
    }

    public function test_movie_can_be_ended_when_future_showtime_has_no_paid_booking(): void
    {
        $admin = User::factory()->admin()->create();
        $movie = $this->makeMovie();
        $this->createBookingForFutureShowtime($movie, BookingStatus::Pending);

        $this->actingAs($admin)
            ->patchJson(route('admin.movies.toggle-status', $movie))
            ->assertOk()
            ->assertJsonPath('status', MovieStatus::Ended->value);

        $this->assertSame(MovieStatus::Ended, $movie->fresh()->status);
    }

    private function makeMovie(array $attributes = []): Movie
    {
        return Movie::create($attributes + [
            'title' => 'Test Movie',
            'slug' => 'test-movie',
            'genre' => 'Drama',
            'duration_minutes' => 100,
            'age_rating' => 'P',
            'status' => MovieStatus::NowShowing->value,
        ]);
    }

    private function fakePoster(): UploadedFile
    {
        $content = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/lfsAAAAASUVORK5CYII=', true);
        if ($content === false) {
            throw new \RuntimeException('Could not decode the poster fixture.');
        }

        return UploadedFile::fake()->createWithContent('poster.png', $content);
    }

    private function createBookingForFutureShowtime(Movie $movie, BookingStatus $bookingStatus): void
    {
        $cinema = Cinema::create([
            'name' => 'Test Cinema',
            'slug' => 'test-cinema',
            'address' => 'Test Address',
            'city' => 'Test City',
        ]);
        $room = Room::create([
            'cinema_id' => $cinema->id,
            'name' => 'Room 1',
        ]);
        $showtime = Showtime::create([
            'movie_id' => $movie->id,
            'room_id' => $room->id,
            'start_time' => now()->addDays(2),
            'end_time' => now()->addDays(2)->addHours(2),
            'status' => ShowtimeStatus::Scheduled->value,
        ]);
        $customer = User::factory()->create(['role' => UserRole::Customer]);

        Booking::create([
            'booking_code' => 'TEST-'.uniqid(),
            'user_id' => $customer->id,
            'showtime_id' => $showtime->id,
            'ticket_amount' => 100000,
            'status' => $bookingStatus->value,
        ]);
    }
}
