<?php

namespace App\Http\Requests\Booking;

use Illuminate\Foundation\Http\FormRequest;

class SelectComboRequest extends FormRequest
{
    public const MAX_QUANTITY_PER_COMBO = 10;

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
            'combos' => ['nullable', 'array'],
            'combos.*' => ['nullable', 'integer', 'min:0', 'max:'.self::MAX_QUANTITY_PER_COMBO],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'combos.array' => 'Dữ liệu combo không hợp lệ.',
            'combos.*.integer' => 'Số lượng combo phải là số nguyên.',
            'combos.*.min' => 'Số lượng combo không được nhỏ hơn 0.',
            'combos.*.max' => 'Số lượng mỗi loại combo không được vượt quá '.self::MAX_QUANTITY_PER_COMBO.'.',
        ];
    }
}
