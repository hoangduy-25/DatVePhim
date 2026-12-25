@extends('layouts.app')

@section('title', 'Đăng ký tài khoản — PTFilm')

@section('content')
<div class="max-w-md mx-auto px-4 py-12">
    <div class="glass-panel rounded-3xl p-6 sm:p-8 space-y-6">
        <div class="text-center">
            <h1 class="text-xl font-bold text-white">Tạo tài khoản mới</h1>
            <p class="text-xs text-slate-400 mt-1">Điền thông tin để đăng ký thành viên PTFilm.</p>
        </div>

        <form method="POST" action="{{ route('register.submit') }}" class="space-y-3.5 text-xs">
            @csrf

            <div>
                <label class="block text-slate-300 mb-1 font-medium">Họ và tên</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Nguyễn Văn A"
                       class="input input-sm w-full h-10 bg-[#0d0e10] border-white/8 text-white text-xs @error('name') border-red-500/70 @enderror">
                @error('name')
                    <p class="text-red-400 text-[11px] mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-slate-300 mb-1 font-medium">Tên tài khoản</label>
                <input type="text" name="username" value="{{ old('username') }}" required placeholder="nguyenvana"
                       class="input input-sm w-full h-10 bg-[#0d0e10] border-white/8 text-white text-xs @error('username') border-red-500/70 @enderror">
                @error('username')
                    <p class="text-red-400 text-[11px] mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-slate-300 mb-1 font-medium">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="email@domain.com"
                           class="input input-sm w-full h-10 bg-[#0d0e10] border-white/8 text-white text-xs @error('email') border-red-500/70 @enderror">
                    @error('email')
                        <p class="text-red-400 text-[11px] mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-slate-300 mb-1 font-medium">Số điện thoại</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="09xxxxxxxx"
                           class="input input-sm w-full h-10 bg-[#0d0e10] border-white/8 text-white text-xs @error('phone') border-red-500/70 @enderror">
                    @error('phone')
                        <p class="text-red-400 text-[11px] mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-slate-300 mb-1 font-medium">Mật khẩu</label>
                    <input type="password" name="password" required placeholder="Tối thiểu 8 ký tự"
                           class="input input-sm w-full h-10 bg-[#0d0e10] border-white/8 text-white text-xs @error('password') border-red-500/70 @enderror">
                    @error('password')
                        <p class="text-red-400 text-[11px] mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-slate-300 mb-1 font-medium">Nhập lại mật khẩu</label>
                    <input type="password" name="password_confirmation" required placeholder="••••••••"
                           class="input input-sm w-full h-10 bg-[#0d0e10] border-white/8 text-white text-xs">
                </div>
            </div>

            <button type="submit" class="btn-white-pill w-full h-11 mt-2 text-sm cursor-pointer">
                Đăng ký
            </button>
        </form>

        <div class="text-center text-xs text-slate-400 pt-2 border-t border-white/8">
            Đã có tài khoản?
            <a href="{{ route('login') }}" class="text-white font-semibold hover:text-[#2496ff] ml-1">Đăng nhập</a>
        </div>
    </div>
</div>
@endsection
