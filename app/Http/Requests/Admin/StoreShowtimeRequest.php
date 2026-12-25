<?php

namespace App\Http\Requests\Admin;

use App\Enums\RoomType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreShowtimeRequest extends FormRequest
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
            'movie_id' => ['required', 'integer', 'exists:movies,id'],
            'room_id' => ['required', 'integer', 'exists:rooms,id'],
            'start_time' => ['required', 'date', 'after:now'],
            'format' => ['nullable', Rule::enum(RoomType::class)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'movie_id.required' => 'Vui lòng chọn phim.',
            'movie_id.exists' => 'Phim không tồn tại.',
            'room_id.required' => 'Vui lòng chọn phòng chiếu.',
            'room_id.exists' => 'Phòng chiếu không tồn tại.',
            'start_time.required' => 'Vui lòng chọn ngày và giờ bắt đầu.',
            'start_time.after' => 'Thời gian chiếu phải lớn hơn thời điểm hiện tại.',
        ];
    }
}
