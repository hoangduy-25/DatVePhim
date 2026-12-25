<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCinemaRequest extends FormRequest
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
        $cinemaId = $this->route('cinema')?->id;

        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('cinemas', 'name')->ignore($cinemaId)],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'regex:/^0[0-9]{8,10}$/', 'max:20'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Vui lòng nhập tên cụm rạp.',
            'name.unique' => 'Cụm rạp đã tồn tại.',
            'address.required' => 'Vui lòng nhập địa chỉ cụm rạp.',
            'city.required' => 'Vui lòng nhập tỉnh/thành phố.',
            'phone.regex' => 'Số điện thoại không hợp lệ (bắt đầu bằng 0 và gồm 9-11 chữ số).',
            'status.required' => 'Vui lòng chọn trạng thái.',
        ];
    }
}
