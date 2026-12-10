@extends('layouts.app')

@section('title', 'Quên mật khẩu — PTFilm')

@section('content')
<div class="max-w-md mx-auto px-4 py-14" x-data="{ step: 1, username: '', answer: '' }">
    <div class="glass-panel rounded-3xl p-6 sm:p-8 space-y-5">
        <div class="text-center">
            <h1 class="text-xl font-bold text-white">Khôi phục mật khẩu</h1>
            <p class="text-xs text-slate-400 mt-1">Xác minh tài khoản bằng câu hỏi bảo mật (UC-03).</p>
        </div>

        <!-- Step indicator -->
        <div class="flex items-center justify-center gap-2 text-[11px] font-semibold">
            <span class="px-2.5 py-1 rounded-md" :class="step >= 1 ? 'bg-white text-black' : 'bg-white/6 text-slate-400'">1. Tài khoản</span>
            <span class="px-2.5 py-1 rounded-md" :class="step >= 2 ? 'bg-white text-black' : 'bg-white/6 text-slate-400'">2. Bảo mật</span>
            <span class="px-2.5 py-1 rounded-md" :class="step >= 3 ? 'bg-white text-black' : 'bg-white/6 text-slate-400'">3. Mật khẩu mới</span>
        </div>

        <!-- Step 1 -->
        <form x-show="step === 1" @submit.prevent="if (username.trim()) step = 2" class="space-y-4 text-xs">
            <div>
                <label class="block text-slate-300 mb-1.5 font-medium">Tên tài khoản</label>
                <input type="text" x-model="username" required placeholder="Nhập tên tài khoản (VD: minhkhoi99)" class="input input-sm w-full h-10 bg-[#0d0e10] border-white/8 text-white text-xs">
            </div>
            <button type="submit" class="btn-white-pill w-full h-11 text-sm cursor-pointer">
                Tiếp tục
            </button>
        </form>

        <!-- Step 2 -->
        <form x-show="step === 2" x-cloak @submit.prevent="if (answer.trim()) step = 3" class="space-y-4 text-xs">
            <div class="p-3 rounded-xl bg-white/5 border border-white/8">
                <div class="text-slate-400">Câu hỏi bảo mật của tài khoản <strong class="text-white" x-text="username"></strong>:</div>
                <div class="text-sm font-semibold text-amber-400 mt-1">Tên trường tiểu học đầu tiên của bạn là gì?</div>
            </div>
            <div>
                <label class="block text-slate-300 mb-1.5 font-medium">Câu trả lời</label>
                <input type="text" x-model="answer" required placeholder="Nhập câu trả lời của bạn" class="input input-sm w-full h-10 bg-[#0d0e10] border-white/8 text-white text-xs">
            </div>
            <div class="flex gap-2">
                <button type="button" @click="step = 1" class="px-4 py-2.5 rounded-xl bg-white/8 text-slate-300 cursor-pointer">Quay lại</button>
                <button type="submit" class="btn-white-pill flex-1 h-11 text-xs cursor-pointer">Xác nhận</button>
            </div>
        </form>

        <!-- Step 3 -->
        <form x-show="step === 3" x-cloak @submit.prevent="showToast('Đặt lại mật khẩu thành công', 'success'); setTimeout(() => window.location.href='{{ route('login') }}', 700)" class="space-y-4 text-xs">
            <div>
                <label class="block text-slate-300 mb-1.5 font-medium">Mật khẩu mới</label>
                <input type="password" required placeholder="Tối thiểu 8 ký tự" class="input input-sm w-full h-10 bg-[#0d0e10] border-white/8 text-white text-xs">
            </div>
            <div>
                <label class="block text-slate-300 mb-1.5 font-medium">Nhập lại mật khẩu mới</label>
                <input type="password" required placeholder="••••••••" class="input input-sm w-full h-10 bg-[#0d0e10] border-white/8 text-white text-xs">
            </div>
            <button type="submit" class="btn-white-pill w-full h-11 text-sm cursor-pointer">
                Đổi mật khẩu
            </button>
        </form>

        <div class="text-center text-xs text-slate-400 pt-2 border-t border-white/8">
            <a href="{{ route('login') }}" class="hover:text-white">← Quay lại đăng nhập</a>
        </div>
    </div>
</div>
@endsection
