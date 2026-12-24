<?php

namespace App\Http\Requests\Booking;

use Illuminate\Foundation\Http\FormRequest;

class HoldSeatRequest extends FormRequest
{
    public const MAX_SEATS = 8;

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
            'seat_ids' => ['required', 'array', 'min:1', 'max:'.self::MAX_SEATS],
            'seat_ids.*' => ['required', 'integer', 'distinct', 'exists:seats,id'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'seat_ids.required' => 'Vui lòng chọn ít nhất một ghế.',
            'seat_ids.array' => 'Danh sách ghế không hợp lệ.',
            'seat_ids.min' => 'Vui lòng chọn ít nhất một ghế.',
            'seat_ids.max' => 'Mỗi lần đặt chỉ được chọn tối đa '.self::MAX_SEATS.' ghế.',
            'seat_ids.*.exists' => 'Ghế được chọn không tồn tại.',
            'seat_ids.*.distinct' => 'Danh sách ghế bị trùng lặp.',
        ];
    }
}
