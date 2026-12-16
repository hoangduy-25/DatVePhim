@extends('layouts.app')

@section('title', 'Tài khoản cá nhân — PTFilm')

@section('content')
@php
    $initialTab = session('active_tab', 'info');
    if ($errors->hasAny(['security_question', 'security_answer'])) {
        $initialTab = 'security';
    } elseif ($errors->hasAny(['current_password', 'password'])) {
        $initialTab = $errors->has('security_question') ? 'security' : 'password';
    }
    $initials = collect(explode(' ', $user->name))->filter()->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->take(2)->implode('');
@endphp

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data="{ tab: @js($initialTab) }">
    <h1 class="text-2xl font-bold text-white mb-6">Quản lý tài khoản</h1>

    <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-start">
        <!-- Left Menu -->
        <div class="md:col-span-4 glass-panel rounded-2xl p-4 space-y-1.5">
            <div class="flex items-center gap-3 p-2 pb-4 mb-2 border-b border-white/8">
                <div class="w-11 h-11 rounded-full bg-red-600/20 text-red-400 border border-red-500/30 flex items-center justify-center font-bold">{{ $initials }}</div>
                <div class="min-w-0">
                    <div class="text-sm font-bold text-white truncate">{{ $user->name }}</div>
                    <div class="text-xs text-slate-400 truncate">{{ $user->email }}</div>
                </div>
            </div>

            <button type="button" @click="tab = 'info'"
                    class="w-full text-left px-3.5 py-2.5 rounded-xl text-xs font-semibold transition cursor-pointer"
                    :class="tab === 'info' ? 'bg-white text-black font-semibold' : 'text-slate-300 hover:bg-white/6'">
                Thông tin cá nhân (UC-23)
            </button>
            <button type="button" @click="tab = 'security'"
                    class="w-full text-left px-3.5 py-2.5 rounded-xl text-xs font-semibold transition cursor-pointer"
                    :class="tab === 'security' ? 'bg-white text-black font-semibold' : 'text-slate-300 hover:bg-white/6'">
                Câu hỏi bảo mật (UC-24)
            </button>
            <button type="button" @click="tab = 'password'"
                    class="w-full text-left px-3.5 py-2.5 rounded-xl text-xs font-semibold transition cursor-pointer"
                    :class="tab === 'password' ? 'bg-white text-black font-semibold' : 'text-slate-300 hover:bg-white/6'">
                Đổi mật khẩu (UC-25)
            </button>
        </div>

        <!-- Right Forms -->
        <div class="md:col-span-8 glass-panel rounded-2xl p-6">
            <!-- Profile Info (UC-23) -->
            <form x-show="tab === 'info'" method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <h2 class="text-base font-bold text-white pb-2 border-b border-white/8">Thông tin cá nhân</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div>
                        <label class="block text-slate-400 mb-1.5">Họ và tên</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                               class="input input-sm w-full h-10 bg-[#0d0e10] border-white/8 text-white text-xs">
                        @error('name')
                            <p class="text-red-400 text-[11px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-slate-400 mb-1.5">Tên tài khoản</label>
                        <input type="text" value="{{ $user->username }}" disabled
                               class="input input-sm w-full h-10 bg-white/4 border-white/8 text-slate-400 text-xs">
                    </div>
                    <div>
                        <label class="block text-slate-400 mb-1.5">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                               class="input input-sm w-full h-10 bg-[#0d0e10] border-white/8 text-white text-xs">
                        @error('email')
                            <p class="text-red-400 text-[11px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-slate-400 mb-1.5">Số điện thoại</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                               class="input input-sm w-full h-10 bg-[#0d0e10] border-white/8 text-white text-xs">
                        @error('phone')
                            <p class="text-red-400 text-[11px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-slate-400 mb-1.5">Ngày sinh</label>
                        <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $user->date_of_birth?->format('Y-m-d')) }}"
                               class="input input-sm w-full h-10 bg-[#0d0e10] border-white/8 text-white text-xs">
                        @error('date_of_birth')
                            <p class="text-red-400 text-[11px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-slate-400 mb-1.5">Giới tính</label>
                        <select name="gender" class="select select-sm w-full h-10 bg-[#0d0e10] border-white/8 text-white text-xs">
                            <option value="">-- Chọn giới tính --</option>
                            @foreach ($genders as $gender)
                                <option value="{{ $gender->value }}" @selected(old('gender', $user->gender?->value) === $gender->value)>
                                    {{ $gender->label() }}
                                </option>
                            @endforeach
                        </select>
                        @error('gender')
                            <p class="text-red-400 text-[11px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <div class="pt-2">
                    <button type="submit" class="btn-white-pill px-6 py-2.5 text-xs cursor-pointer">
                        Lưu thay đổi
                    </button>
                </div>
            </form>

            <!-- Security Question (UC-24) -->
            <form x-show="tab === 'security'" x-cloak method="POST" action="{{ route('profile.security-question') }}" class="space-y-4 text-xs">
                @csrf
                @method('PUT')

                <h2 class="text-base font-bold text-white pb-2 border-b border-white/8">Câu hỏi bảo mật</h2>
                <p class="text-slate-400">Dùng để xác minh danh tính khi bạn sử dụng chức năng Quên mật khẩu.</p>
                <div>
                    <label class="block text-slate-400 mb-1.5">Chọn câu hỏi</label>
                    <select name="security_question" class="select select-sm w-full h-10 bg-[#0d0e10] border-white/8 text-white text-xs">
                        @foreach ($securityQuestions as $question)
                            <option value="{{ $question }}" @selected(old('security_question', $user->security_question) === $question)>
                                {{ $question }}
                            </option>
                        @endforeach
                    </select>
                    @error('security_question')
                        <p class="text-red-400 text-[11px] mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-slate-400 mb-1.5">Câu trả lời</label>
                    <input type="text" name="security_answer" required placeholder="Nhập câu trả lời bảo mật..."
                           class="input input-sm w-full h-10 bg-[#0d0e10] border-white/8 text-white text-xs">
                    @error('security_answer')
                        <p class="text-red-400 text-[11px] mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-slate-400 mb-1.5">Mật khẩu hiện tại (để xác nhận)</label>
                    <input type="password" name="current_password" required placeholder="••••••••"
                           class="input input-sm w-full h-10 bg-[#0d0e10] border-white/8 text-white text-xs">
                    @error('current_password')
                        <p class="text-red-400 text-[11px] mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="pt-2">
                    <button type="submit" class="btn-white-pill px-6 py-2.5 text-xs cursor-pointer">
                        Cập nhật câu hỏi
                    </button>
                </div>
            </form>

            <!-- Change Password (UC-25) -->
            <form x-show="tab === 'password'" x-cloak method="POST" action="{{ route('profile.password') }}" class="space-y-4 text-xs">
                @csrf
                @method('PUT')

                <h2 class="text-base font-bold text-white pb-2 border-b border-white/8">Đổi mật khẩu</h2>
                <div>
                    <label class="block text-slate-400 mb-1.5">Mật khẩu hiện tại</label>
                    <input type="password" name="current_password" required placeholder="••••••••"
                           class="input input-sm w-full h-10 bg-[#0d0e10] border-white/8 text-white text-xs">
                    @error('current_password')
                        <p class="text-red-400 text-[11px] mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-slate-400 mb-1.5">Mật khẩu mới</label>
                    <input type="password" name="password" required placeholder="Tối thiểu 8 ký tự"
                           class="input input-sm w-full h-10 bg-[#0d0e10] border-white/8 text-white text-xs">
                    @error('password')
                        <p class="text-red-400 text-[11px] mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-slate-400 mb-1.5">Nhập lại mật khẩu mới</label>
                    <input type="password" name="password_confirmation" required placeholder="••••••••"
                           class="input input-sm w-full h-10 bg-[#0d0e10] border-white/8 text-white text-xs">
                </div>
                <div class="pt-2">
                    <button type="submit" class="btn-white-pill px-6 py-2.5 text-xs cursor-pointer">
                        Đổi mật khẩu
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
