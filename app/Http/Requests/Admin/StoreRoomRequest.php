<?php

namespace App\Http\Requests\Admin;

use App\Enums\RoomType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRoomRequest extends FormRequest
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
            'cinema_id' => ['required', 'integer', 'exists:cinemas,id'],
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('rooms', 'name')->where(
                    fn ($query) => $query->where('cinema_id', $this->input('cinema_id'))
                ),
            ],
            'room_type' => ['required', Rule::enum(RoomType::class)],
            'status' => ['nullable', Rule::in(['active', 'maintenance'])],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'cinema_id.required' => 'Vui lòng chọn cụm rạp.',
            'cinema_id.exists' => 'Cụm rạp không tồn tại.',
            'name.required' => 'Vui lòng nhập tên phòng chiếu.',
            'name.unique' => 'Tên phòng đã tồn tại trong cụm rạp này.',
            'room_type.required' => 'Vui lòng chọn loại phòng chiếu.',
        ];
    }
}
