<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MovieResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'genre' => $this->genre,
            'duration_minutes' => $this->duration_minutes,
            'director' => $this->director,
            'cast' => $this->cast,
            'country' => $this->country,
            'age_rating' => $this->age_rating?->value ?? $this->age_rating,
            'release_date' => $this->release_date?->toDateString(),
            'poster_url' => $this->poster_url,
            'backdrop_url' => $this->backdrop_url,
            'trailer_url' => $this->trailer_url,
            'status' => $this->status?->value ?? $this->status,
            'status_label' => $this->status?->label(),
            'avg_rating' => (float) $this->avg_rating,
            'review_count' => (int) $this->review_count,
        ];
    }
}
