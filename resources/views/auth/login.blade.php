@extends('layouts.app')

@section('title', 'Đăng nhập — PTFilm')

@section('content')
<div class="max-w-md mx-auto px-4 py-14">
    <div class="glass-panel rounded-3xl p-6 sm:p-8 space-y-6">
        <div class="text-center">
            <h1 class="text-xl font-bold text-white">Đăng nhập PTFilm</h1>
            <p class="text-xs text-slate-400 mt-1">Đăng nhập để đặt vé, lưu lịch sử và đánh giá phim.</p>
        </div>

        <form method="POST" action="{{ route('login.submit') }}" class="space-y-4 text-xs">
            @csrf

            <div>
                <label class="block text-slate-300 mb-1.5 font-medium">Tên tài khoản hoặc Email</label>
                <input type="text"
                       name="username"
                       value="{{ old('username') }}"
                       required
                       autofocus
                       placeholder="Nhập tên tài khoản hoặc email"
                       class="input input-sm w-full h-10 bg-[#0d0e10] border-white/8 text-white text-xs @error('username') border-red-500/70 @enderror">
                @error('username')
                    <p class="text-red-400 text-[11px] mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label class="text-slate-300 font-medium">Mật khẩu</label>
                    <a href="{{ route('password.request') }}" class="text-[#2496ff] hover:underline">Quên mật khẩu?</a>
                </div>
                <input type="password"
                       name="password"
                       required
                       placeholder="••••••••"
                       class="input input-sm w-full h-10 bg-[#0d0e10] border-white/8 text-white text-xs @error('password') border-red-500/70 @enderror">
                @error('password')
                    <p class="text-red-400 text-[11px] mt-1">{{ $message }}</p>
                @enderror
            </div>

            <label class="flex items-center gap-2 text-slate-300 cursor-pointer select-none">
                <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }} class="checkbox checkbox-xs border-white/20">
                <span>Ghi nhớ đăng nhập</span>
            </label>

            <button type="submit" class="btn-white-pill w-full h-11 text-sm cursor-pointer">
                Đăng nhập
            </button>
        </form>

        <div class="text-center text-xs text-slate-400 pt-2 border-t border-white/8">
            Chưa có tài khoản?
            <a href="{{ route('register') }}" class="text-white font-semibold hover:text-[#2496ff] ml-1">Đăng ký ngay</a>
        </div>
    </div>
</div>
@endsection
