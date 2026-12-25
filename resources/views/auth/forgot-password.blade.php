@extends('layouts.app')

@section('title', 'Quên mật khẩu — PTFilm')

@section('content')
<div class="max-w-md mx-auto px-4 py-14"
     x-data="{
        step: {{ $errors->hasAny(['security_answer', 'password']) ? 2 : 1 }},
        username: @js(old('username', '')),
        question: '',
        lookupError: '',
        loading: false,
        async fetchQuestion() {
            this.lookupError = '';
            if (!this.username.trim()) return;
            this.loading = true;
            try {
                const res = await fetch('{{ route('password.lookup') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    },
                    body: JSON.stringify({ username: this.username.trim() })
                });
                const data = await res.json();
                if (!res.ok) {
                    this.lookupError = data.message || 'Không thể kiểm tra tài khoản.';
                    return;
                }
                this.question = data.question;
                this.step = 2;
            } catch (e) {
                this.lookupError = 'Lỗi kết nối máy chủ.';
            } finally {
                this.loading = false;
            }
        }
     }">
    <div class="glass-panel rounded-3xl p-6 sm:p-8 space-y-5">
        <div class="text-center">
            <h1 class="text-xl font-bold text-white">Khôi phục mật khẩu</h1>
            <p class="text-xs text-slate-400 mt-1">Xác minh tài khoản bằng câu hỏi bảo mật (UC-03).</p>
        </div>

        <!-- Step indicator -->
        <div class="flex items-center justify-center gap-2 text-[11px] font-semibold">
            <span class="px-2.5 py-1 rounded-md" :class="step >= 1 ? 'bg-white text-black' : 'bg-white/6 text-slate-400'">1. Tài khoản</span>
            <span class="px-2.5 py-1 rounded-md" :class="step >= 2 ? 'bg-white text-black' : 'bg-white/6 text-slate-400'">2. Xác minh & Đặt lại</span>
        </div>

        <!-- Step 1: Lookup username -->
        <form x-show="step === 1" @submit.prevent="fetchQuestion()" class="space-y-4 text-xs">
            <div>
                <label class="block text-slate-300 mb-1.5 font-medium">Tên tài khoản</label>
                <input type="text" x-model="username" required placeholder="Nhập tên tài khoản (VD: minhkhoi99)"
                       class="input input-sm w-full h-10 bg-[#0d0e10] border-white/8 text-white text-xs">
                <p x-show="lookupError" x-text="lookupError" class="text-red-400 text-[11px] mt-1"></p>
                @error('username')
                    <p class="text-red-400 text-[11px] mt-1">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit" :disabled="loading" class="btn-white-pill w-full h-11 text-sm cursor-pointer disabled:opacity-50">
                <span x-text="loading ? 'Đang kiểm tra...' : 'Tiếp tục'"></span>
            </button>
        </form>

        <!-- Step 2: Security Answer + New Password -->
        <form x-show="step === 2" x-cloak method="POST" action="{{ route('password.reset.submit') }}" class="space-y-4 text-xs">
            @csrf
            <input type="hidden" name="username" x-model="username">

            <div class="p-3 rounded-xl bg-white/5 border border-white/8">
                <div class="text-slate-400">Câu hỏi bảo mật của tài khoản <strong class="text-white" x-text="username"></strong>:</div>
                <div class="text-sm font-semibold text-amber-400 mt-1" x-text="question || 'Vui lòng nhập câu trả lời bảo mật của bạn'"></div>
            </div>

            <div>
                <label class="block text-slate-300 mb-1.5 font-medium">Câu trả lời bảo mật</label>
                <input type="text" name="security_answer" value="{{ old('security_answer') }}" required placeholder="Nhập câu trả lời"
                       class="input input-sm w-full h-10 bg-[#0d0e10] border-white/8 text-white text-xs @error('security_answer') border-red-500/70 @enderror">
                @error('security_answer')
                    <p class="text-red-400 text-[11px] mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-slate-300 mb-1.5 font-medium">Mật khẩu mới</label>
                <input type="password" name="password" required placeholder="Tối thiểu 8 ký tự"
                       class="input input-sm w-full h-10 bg-[#0d0e10] border-white/8 text-white text-xs @error('password') border-red-500/70 @enderror">
                @error('password')
                    <p class="text-red-400 text-[11px] mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-slate-300 mb-1.5 font-medium">Nhập lại mật khẩu mới</label>
                <input type="password" name="password_confirmation" required placeholder="••••••••"
                       class="input input-sm w-full h-10 bg-[#0d0e10] border-white/8 text-white text-xs">
            </div>

            <div class="flex gap-2">
                <button type="button" @click="step = 1" class="px-4 py-2.5 rounded-xl bg-white/8 text-slate-300 cursor-pointer">Quay lại</button>
                <button type="submit" class="btn-white-pill flex-1 h-11 text-xs cursor-pointer">Đặt lại mật khẩu</button>
            </div>
        </form>

        <div class="text-center text-xs text-slate-400 pt-2 border-t border-white/8">
            <a href="{{ route('login') }}" class="hover:text-white">← Quay lại đăng nhập</a>
        </div>
    </div>
</div>
@endsection
