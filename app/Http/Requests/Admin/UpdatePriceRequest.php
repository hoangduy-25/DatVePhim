<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePriceRequest extends FormRequest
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
            'prices' => ['required', 'array'],
            'prices.standard' => ['required', 'integer', 'min:1000'],
            'prices.vip' => ['required', 'integer', 'min:1000'],
            'prices.couple' => ['required', 'integer', 'min:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'prices.standard.required' => 'Vui lòng nhập giá ghế thường.',
            'prices.standard.integer' => 'Giá ghế thường phải là số nguyên.',
            'prices.standard.min' => 'Giá ghế thường phải lớn hơn 0 (tối thiểu 1.000đ).',
            'prices.vip.required' => 'Vui lòng nhập giá ghế VIP.',
            'prices.vip.integer' => 'Giá ghế VIP phải là số nguyên.',
            'prices.vip.min' => 'Giá ghế VIP phải lớn hơn 0 (tối thiểu 1.000đ).',
            'prices.couple.required' => 'Vui lòng nhập giá ghế đôi.',
            'prices.couple.integer' => 'Giá ghế đôi phải là số nguyên.',
            'prices.couple.min' => 'Giá ghế đôi phải lớn hơn 0 (tối thiểu 1.000đ).',
        ];
    }
}
