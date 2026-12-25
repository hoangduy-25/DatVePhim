<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class GenerateSeatRequest extends FormRequest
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
            'total_rows' => ['required', 'integer', 'min:1', 'max:26'],
            'total_cols' => ['required', 'integer', 'min:1', 'max:30'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'total_rows.required' => 'Vui lòng nhập số hàng ghế.',
            'total_rows.integer' => 'Số hàng phải là số nguyên.',
            'total_rows.min' => 'Số hàng tối thiểu là 1.',
            'total_rows.max' => 'Số hàng tối đa là 26 (từ A đến Z).',
            'total_cols.required' => 'Vui lòng nhập số cột ghế.',
            'total_cols.integer' => 'Số cột phải là số nguyên.',
            'total_cols.min' => 'Số cột tối thiểu là 1.',
            'total_cols.max' => 'Số cột tối đa là 30.',
        ];
    }
}
