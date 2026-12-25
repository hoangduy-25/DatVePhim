<?php

namespace App\Http\Requests\Admin;

use App\Enums\AgeRating;
use App\Enums\MovieStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMovieRequest extends FormRequest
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
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'genre' => ['sometimes', 'required', 'string', 'max:255'],
            'duration_minutes' => ['sometimes', 'required', 'integer', 'min:1', 'max:65535'],
            'director' => ['sometimes', 'nullable', 'string', 'max:255'],
            'country' => ['sometimes', 'nullable', 'string', 'max:100'],
            'age_rating' => ['sometimes', 'required', Rule::enum(AgeRating::class)],
            'release_date' => ['sometimes', 'nullable', 'date'],
            'status' => ['sometimes', 'required', Rule::enum(MovieStatus::class)],
            'description' => ['sometimes', 'nullable', 'string'],
            'cast' => ['sometimes', 'nullable', 'string'],
            'backdrop_url' => ['sometimes', 'nullable', 'url', 'max:2048'],
            'trailer_url' => ['sometimes', 'nullable', 'url', 'max:2048'],
            'poster' => ['sometimes', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }
}
