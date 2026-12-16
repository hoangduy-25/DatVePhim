<?php

namespace App\Models;

use App\Enums\SeatType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Seat extends Model
{
    protected $fillable = [
        'room_id',
        'row_label',
        'col_number',
        'seat_code',
        'seat_type',
        'pair_code',
        'is_broken',
    ];

    protected function casts(): array
    {
        return [
            'seat_type' => SeatType::class,
            'col_number' => 'integer',
            'is_broken' => 'boolean',
        ];
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function bookingSeats(): HasMany
    {
        return $this->hasMany(BookingSeat::class);
    }
}
