<?php

namespace App\Models;

use App\Enums\AgeRating;
use App\Enums\BookingStatus;
use App\Enums\MovieStatus;
use App\Enums\ShowtimeStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Movie extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'description',
        'genre',
        'duration_minutes',
        'director',
        'cast',
        'country',
        'age_rating',
        'release_date',
        'poster_url',
        'backdrop_url',
        'trailer_url',
        'status',
        'avg_rating',
        'review_count',
    ];

    protected function casts(): array
    {
        return [
            'release_date' => 'date',
            'age_rating' => AgeRating::class,
            'status' => MovieStatus::class,
            'avg_rating' => 'decimal:2',
            'duration_minutes' => 'integer',
            'review_count' => 'integer',
        ];
    }

    public function showtimes(): HasMany
    {
        return $this->hasMany(Showtime::class);
    }

    public function hasFuturePaidShowtimes(): bool
    {
        return $this->showtimes()
            ->where('start_time', '>', now())
            ->where('status', ShowtimeStatus::Scheduled->value)
            ->whereHas('bookings', fn ($query) => $query->where('status', BookingStatus::Paid->value))
            ->exists();
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
}
