<?php

namespace App\Http\Controllers;

use App\Enums\Gender;
use App\Http\Requests\Profile\ChangePasswordRequest;
use App\Http\Requests\Profile\SecurityQuestionRequest;
use App\Http\Requests\Profile\UpdateProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(Request $request): View
    {
        return view('profile.index', [
            'user' => $request->user(),
            'genders' => Gender::cases(),
            'securityQuestions' => [
                'Tên trường tiểu học đầu tiên của bạn là gì?',
                'Bộ phim đầu tiên bạn xem ở rạp là gì?',
                'Tên thú cưng đầu tiên của bạn?',
                'Thành phố nơi bạn sinh ra là gì?',
            ],
        ]);
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $request->user()->update($request->validated());

        return back()
            ->with('active_tab', 'info')
            ->with('success', 'Đã cập nhật thông tin cá nhân.');
    }

    public function updateSecurityQuestion(SecurityQuestionRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $request->user()->update([
            'security_question' => $data['security_question'],
            'security_answer_hash' => Hash::make(mb_strtolower(trim($data['security_answer']))),
        ]);

        return back()
            ->with('active_tab', 'security')
            ->with('success', 'Đã cập nhật câu hỏi bảo mật.');
    }

    public function changePassword(ChangePasswordRequest $request): RedirectResponse
    {
        $request->user()->update([
            'password' => $request->validated('password'),
        ]);

        return back()
            ->with('active_tab', 'password')
            ->with('success', 'Đổi mật khẩu thành công.');
    }
}
