<?php

namespace App\Http\Requests\Profile;

use Illuminate\Foundation\Http\FormRequest;

class SecurityQuestionRequest extends FormRequest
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
            'security_question' => ['required', 'string', 'max:255'],
            'security_answer' => ['required', 'string', 'min:2', 'max:255'],
            'current_password' => ['required', 'current_password'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'security_question.required' => 'Vui lòng chọn câu hỏi bảo mật.',
            'security_answer.required' => 'Vui lòng nhập câu trả lời bảo mật.',
            'current_password.required' => 'Vui lòng nhập mật khẩu hiện tại để xác nhận.',
            'current_password.current_password' => 'Mật khẩu hiện tại không chính xác.',
        ];
    }
}
