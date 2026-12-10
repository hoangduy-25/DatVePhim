@extends('layouts.app')

@section('title', 'Đăng nhập — PTFilm')

@section('content')
<div class="max-w-md mx-auto px-4 py-14">
    <div class="glass-panel rounded-3xl p-6 sm:p-8 space-y-6">
        <div class="text-center">
            <h1 class="text-xl font-bold text-white">Đăng nhập PTFilm</h1>
            <p class="text-xs text-slate-400 mt-1">Đăng nhập để đặt vé, lưu lịch sử và đánh giá phim.</p>
        </div>

        <form @submit.prevent="showToast('Đăng nhập demo thành công', 'success'); setTimeout(() => window.location.href='{{ route('home') }}', 600)" class="space-y-4 text-xs">
            <div>
                <label class="block text-slate-300 mb-1.5 font-medium">Tên tài khoản</label>
                <input type="text" required placeholder="Nhập tên tài khoản" class="input input-sm w-full h-10 bg-[#0d0e10] border-white/8 text-white text-xs">
            </div>
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label class="text-slate-300 font-medium">Mật khẩu</label>
                    <a href="{{ route('password.request') }}" class="text-[#2496ff] hover:underline">Quên mật khẩu?</a>
                </div>
                <input type="password" required placeholder="••••••••" class="input input-sm w-full h-10 bg-[#0d0e10] border-white/8 text-white text-xs">
            </div>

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
