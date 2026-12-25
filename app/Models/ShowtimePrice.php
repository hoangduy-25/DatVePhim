<?php

namespace App\Models;

use App\Enums\SeatType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShowtimePrice extends Model
{
    protected $fillable = [
        'showtime_id',
        'seat_type',
        'price',
    ];

    protected function casts(): array
    {
        return [
            'seat_type' => SeatType::class,
            'price' => 'integer',
        ];
    }

    public function showtime(): BelongsTo
    {
        return $this->belongsTo(Showtime::class);
    }
}
