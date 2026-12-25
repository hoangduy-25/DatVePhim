<?php

namespace App\Http\Requests\Admin;

use App\Enums\ComboStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreComboRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'integer', 'min:1', 'max:4294967295'],
            'image_url' => ['nullable', 'url', 'max:2048'],
            'status' => ['required', Rule::enum(ComboStatus::class)],
        ];
    }
}
