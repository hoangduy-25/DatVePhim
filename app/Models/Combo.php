<?php

namespace App\Models;

use App\Enums\ComboStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Combo extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'image_url',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'status' => ComboStatus::class,
        ];
    }

    public function bookingCombos(): HasMany
    {
        return $this->hasMany(BookingCombo::class);
    }
}
