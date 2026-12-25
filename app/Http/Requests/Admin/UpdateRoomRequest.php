<?php

namespace App\Http\Requests\Admin;

use App\Enums\RoomType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRoomRequest extends FormRequest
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
        $room = $this->route('room');
        $cinemaId = $this->input('cinema_id', $room?->cinema_id);

        return [
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('rooms', 'name')
                    ->where(fn ($query) => $query->where('cinema_id', $cinemaId))
                    ->ignore($room?->id),
            ],
            'room_type' => ['required', Rule::enum(RoomType::class)],
            'status' => ['required', Rule::in(['active', 'maintenance'])],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Vui lòng nhập tên phòng chiếu.',
            'name.unique' => 'Tên phòng đã tồn tại trong cụm rạp này.',
            'room_type.required' => 'Vui lòng chọn loại phòng chiếu.',
            'status.required' => 'Vui lòng chọn trạng thái phòng.',
        ];
    }
}
