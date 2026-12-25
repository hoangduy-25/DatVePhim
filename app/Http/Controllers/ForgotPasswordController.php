<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ForgotPasswordController extends Controller
{
    public function showForm(): View
    {
        return view('auth.forgot-password');
    }

    public function lookupQuestion(Request $request): JsonResponse
    {
        $request->validate([
            'username' => ['required', 'string'],
        ], [
            'username.required' => 'Vui lòng nhập tên tài khoản.',
        ]);

        $user = User::where('username', trim($request->string('username')->toString()))->first();

        if (! $user) {
            return response()->json([
                'message' => 'Không tìm thấy tài khoản với tên đăng nhập này.',
            ], 404);
        }

        if (empty($user->security_question) || empty($user->security_answer_hash)) {
            return response()->json([
                'message' => 'Tài khoản này chưa thiết lập câu hỏi bảo mật.',
            ], 422);
        }

        return response()->json([
            'question' => $user->security_question,
        ]);
    }

    public function resetPassword(ResetPasswordRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $user = User::where('username', trim($data['username']))->firstOrFail();

        if (empty($user->security_answer_hash)) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors(['security_answer' => 'Tài khoản này chưa thiết lập câu hỏi bảo mật.']);
        }

        $normalizedAnswer = mb_strtolower(trim($data['security_answer']));

        if (! Hash::check($normalizedAnswer, $user->security_answer_hash)) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors(['security_answer' => 'Câu trả lời bảo mật không chính xác.']);
        }

        $user->update([
            'password' => $data['password'],
        ]);

        return redirect()->route('login')
            ->with('success', 'Đặt lại mật khẩu thành công. Vui lòng đăng nhập lại.');
    }
}
