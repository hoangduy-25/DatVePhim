<?php

namespace App\Http\Requests\Admin;

use App\Enums\AgeRating;
use App\Enums\MovieStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMovieRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'genre' => ['required', 'string', 'max:255'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:65535'],
            'director' => ['nullable', 'string', 'max:255'],
            'country' => ['nullable', 'string', 'max:100'],
            'age_rating' => ['required', Rule::enum(AgeRating::class)],
            'release_date' => ['nullable', 'date'],
            'status' => ['required', Rule::enum(MovieStatus::class)],
            'description' => ['nullable', 'string'],
            'cast' => ['nullable', 'string'],
            'backdrop_url' => ['nullable', 'url', 'max:2048'],
            'trailer_url' => ['nullable', 'url', 'max:2048'],
            'poster' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }
}
