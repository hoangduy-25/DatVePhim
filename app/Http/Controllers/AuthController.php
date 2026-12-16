<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $loginInput = trim($request->validated('username'));
        $field = filter_var($loginInput, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $remember = $request->boolean('remember');

        $user = User::where($field, $loginInput)->first();

        if ($user && $user->status === UserStatus::Locked) {
            return back()
                ->withInput($request->only('username', 'remember'))
                ->withErrors(['username' => 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ quản trị viên.']);
        }

        if (! Auth::attempt([$field => $loginInput, 'password' => $request->validated('password')], $remember)) {
            return back()
                ->withInput($request->only('username', 'remember'))
                ->withErrors(['username' => 'Tên tài khoản hoặc mật khẩu không chính xác.']);
        }

        $request->session()->regenerate();

        $authenticatedUser = $request->user();
        if ($authenticatedUser?->isAdmin() && Route::has('admin.dashboard')) {
            return redirect()->intended(route('admin.dashboard'))
                ->with('success', 'Đăng nhập quản trị thành công.');
        }

        return redirect()->intended(route('home'))
            ->with('success', 'Đăng nhập thành công.');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $user = User::create([
            'name' => $data['name'],
            'username' => $data['username'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'role' => UserRole::Customer,
            'status' => UserStatus::Active,
            'password' => $data['password'],
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home')
            ->with('success', 'Đăng ký tài khoản thành công!');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Bạn đã đăng xuất.');
    }
}
