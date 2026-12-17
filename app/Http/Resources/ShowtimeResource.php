<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Route;

class ShowtimeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $isPast = $this->start_time ? $this->start_time->lessThanOrEqualTo(now()) : false;
        $prices = $this->relationLoaded('prices')
            ? $this->prices->mapWithKeys(fn ($p) => [$p->seat_type->value => $p->price])->all()
            : [];
        $minPrice = count($prices) > 0 ? min($prices) : null;

        $bookingUrl = null;
        if (! $isPast) {
            if (Route::has('bookings.seat-map')) {
                $bookingUrl = route('bookings.seat-map', $this->id);
            } elseif (Route::has('bookings.create')) {
                $bookingUrl = route('bookings.create', $this->id);
            }
        }

        return [
            'id' => $this->id,
            'movie_id' => $this->movie_id,
            'room_id' => $this->room_id,
            'room_name' => $this->room?->name,
            'cinema_id' => $this->room?->cinema_id,
            'cinema_name' => $this->room?->cinema?->name,
            'cinema_address' => $this->room?->cinema?->address,
            'format' => $this->format?->value ?? $this->format,
            'show_date' => $this->start_time?->toDateString(),
            'start_time' => $this->start_time?->format('H:i'),
            'end_time' => $this->end_time?->format('H:i'),
            'status' => $this->status?->value ?? $this->status,
            'is_past' => $isPast,
            'min_price' => $minPrice,
            'prices' => $prices,
            'booking_url' => $bookingUrl,
        ];
    }
}
