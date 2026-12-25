<?php

namespace App\Http\Requests\Admin;

use App\Enums\SeatType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSeatTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'seat_ids' => ['required', 'array', 'min:1'],
            'seat_ids.*' => ['required', 'integer', 'exists:seats,id'],
            'seat_type' => ['required', Rule::enum(SeatType::class)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'seat_ids.required' => 'Vui lòng chọn ít nhất một ghế.',
            'seat_ids.min' => 'Vui lòng chọn ít nhất một ghế.',
            'seat_type.required' => 'Vui lòng chọn loại ghế.',
        ];
    }
}
