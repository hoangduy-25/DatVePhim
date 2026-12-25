<!DOCTYPE html>
<html lang="vi" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PTFilm — Đặt vé xem phim')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <style type="text/tailwindcss">
        @theme {
            --font-sans: 'Be Vietnam Pro', ui-sans-serif, system-ui, sans-serif;
        }
        [x-cloak] { display: none !important; }
    </style>

    <style>
        body {
            background-color: #08090c;
            color: #f4f5f7;
            font-family: 'Be Vietnam Pro', system-ui, sans-serif;
            overflow-x: hidden;
        }
        .glass-panel {
            background: rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.09);
        }
        .glass-dark {
            background: rgba(12, 13, 18, 0.62);
            backdrop-filter: blur(22px);
            -webkit-backdrop-filter: blur(22px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        .btn-white-pill {
            background-color: #ffffff;
            color: #08090c;
            border-radius: 9999px;
            font-weight: 600;
            transition: background-color 150ms ease, transform 120ms ease;
        }
        .btn-white-pill:hover {
            background-color: #e5e7eb;
        }
        .btn-glass-pill {
            background: rgba(255, 255, 255, 0.14);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 9999px;
            font-weight: 500;
            transition: background-color 150ms ease;
        }
        .btn-glass-pill:hover {
            background: rgba(255, 255, 255, 0.22);
        }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen antialiased selection:bg-white selection:text-black">
@php
    $homeUrl = Route::has('home') ? route('home') : url('/');
    $moviesUrl = Route::has('movies.index') ? route('movies.index') : '#';
    $bookingUrl = Route::has('bookings.create') ? route('bookings.create') : '#';
    $myBookingsUrl = Route::has('bookings.index') ? route('bookings.index') : '#';
    $adminUrl = Route::has('admin.dashboard') ? route('admin.dashboard') : '#';
    $profileUrl = Route::has('profile.index') ? route('profile.index') : (Route::has('login') ? route('login') : '#');
@endphp

    <!-- Left Icon Rail (Desktop) -->
    <aside class="hidden md:flex fixed inset-y-0 left-0 z-40 w-16 flex-col items-center justify-between py-5 bg-transparent">
        <a href="{{ $homeUrl }}" title="PTFilm"
           class="w-9 h-9 rounded-xl bg-white/10 hover:bg-white/20 backdrop-blur-md flex items-center justify-center transition">
            <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 3L3 20h5.2l3.8-7.4L15.8 20H21L12 3z"/>
            </svg>
        </a>

        <nav class="flex flex-col items-center gap-2">
            <a href="{{ $homeUrl }}" title="Trang chủ"
               class="w-10 h-10 rounded-xl flex items-center justify-center transition {{ request()->routeIs('home') ? 'bg-white/18 text-white' : 'text-white/55 hover:text-white hover:bg-white/10' }}">
                <i data-lucide="home" class="w-[18px] h-[18px]"></i>
            </a>
            <a href="{{ $moviesUrl }}" title="Tìm kiếm & Phim"
               class="w-10 h-10 rounded-xl flex items-center justify-center transition {{ request()->routeIs('movies.*') ? 'bg-white/18 text-white' : 'text-white/55 hover:text-white hover:bg-white/10' }}">
                <i data-lucide="search" class="w-[18px] h-[18px]"></i>
            </a>
            <a href="{{ $bookingUrl }}" title="Đặt vé & Chọn ghế"
               class="w-10 h-10 rounded-xl flex items-center justify-center transition {{ request()->routeIs('bookings.create') ? 'bg-white/18 text-white' : 'text-white/55 hover:text-white hover:bg-white/10' }}">
                <i data-lucide="armchair" class="w-[18px] h-[18px]"></i>
            </a>
            <a href="{{ $myBookingsUrl }}" title="Vé của tôi"
               class="w-10 h-10 rounded-xl flex items-center justify-center transition {{ request()->routeIs('bookings.index') ? 'bg-white/18 text-white' : 'text-white/55 hover:text-white hover:bg-white/10' }}">
                <i data-lucide="ticket" class="w-[18px] h-[18px]"></i>
            </a>
        </nav>

        <div class="flex flex-col items-center gap-2">
            @auth
                @if (auth()->user()->isAdmin() && Route::has('admin.dashboard'))
                    <a href="{{ $adminUrl }}" title="Trang Quản trị"
                       class="w-10 h-10 rounded-xl flex items-center justify-center text-white/55 hover:text-white hover:bg-white/10 transition">
                        <i data-lucide="layout-dashboard" class="w-[18px] h-[18px]"></i>
                    </a>
                @endif
                <a href="{{ $profileUrl }}" title="Tài khoản: {{ auth()->user()->name }}"
                   class="w-9 h-9 rounded-full bg-white/15 hover:bg-white/25 flex items-center justify-center text-xs font-bold text-white transition {{ request()->routeIs('profile.*') ? 'ring-2 ring-white/60' : '' }}">
                    {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                </a>
                @if (Route::has('logout'))
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" title="Đăng xuất"
                                class="w-10 h-10 rounded-xl flex items-center justify-center text-white/55 hover:text-red-400 hover:bg-white/10 transition cursor-pointer">
                            <i data-lucide="log-out" class="w-[18px] h-[18px]"></i>
                        </button>
                    </form>
                @endif
            @else
                <a href="{{ Route::has('login') ? route('login') : '#' }}" title="Đăng nhập"
                   class="w-9 h-9 rounded-full bg-white/12 hover:bg-white/22 flex items-center justify-center text-white/80 hover:text-white transition {{ request()->routeIs('login', 'register', 'password.*') ? 'ring-2 ring-white/60 text-white' : '' }}">
                    <i data-lucide="user" class="w-4 h-4"></i>
                </a>
            @endauth
        </div>
    </aside>

    <!-- Mobile Bottom Nav -->
    <nav class="md:hidden fixed bottom-0 inset-x-0 z-40 h-14 bg-[#0b0c10]/95 backdrop-blur-xl border-t border-white/8 flex items-center justify-around px-2">
        <a href="{{ $homeUrl }}" class="p-2 {{ request()->routeIs('home') ? 'text-white' : 'text-white/50' }}"><i data-lucide="home" class="w-5 h-5"></i></a>
        <a href="{{ $moviesUrl }}" class="p-2 {{ request()->routeIs('movies.*') ? 'text-white' : 'text-white/50' }}"><i data-lucide="search" class="w-5 h-5"></i></a>
        <a href="{{ $bookingUrl }}" class="p-2 {{ request()->routeIs('bookings.create') ? 'text-white' : 'text-white/50' }}"><i data-lucide="armchair" class="w-5 h-5"></i></a>
        <a href="{{ $myBookingsUrl }}" class="p-2 {{ request()->routeIs('bookings.index') ? 'text-white' : 'text-white/50' }}"><i data-lucide="ticket" class="w-5 h-5"></i></a>
        <a href="{{ auth()->check() ? $profileUrl : (Route::has('login') ? route('login') : '#') }}" class="p-2 {{ request()->routeIs('profile.*', 'login') ? 'text-white' : 'text-white/50' }}"><i data-lucide="user" class="w-5 h-5"></i></a>
    </nav>

    <!-- Main Content -->
    <main class="min-h-screen md:pl-16 pb-16 md:pb-10 relative">
        @yield('content')
    </main>

    <!-- Global Toast -->
    <div x-data="{ show: false, message: '', type: 'info', timer: null }"
         x-init="
            @if (session('success'))
                message = @js(session('success')); type = 'success'; show = true; timer = setTimeout(() => show = false, 3200);
            @elseif (session('error'))
                message = @js(session('error')); type = 'error'; show = true; timer = setTimeout(() => show = false, 3500);
            @endif
         "
         @toast.window="message = $event.detail.message; type = $event.detail.type || 'info'; show = true; clearTimeout(timer); timer = setTimeout(() => show = false, 2800)"
         x-show="show"
         x-cloak
         x-transition.opacity.duration.150ms
         class="fixed bottom-6 right-6 z-50">
        <div class="px-4 py-2.5 rounded-full shadow-2xl text-xs font-semibold"
             :class="{
                'bg-white text-black': type === 'success',
                'bg-red-500 text-white': type === 'error',
                'bg-[#1e2028] text-white border border-white/10': type === 'info'
             }">
            <span x-text="message"></span>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) window.lucide.createIcons();
        });
        function formatVnd(amount) {
            return new Intl.NumberFormat('vi-VN').format(amount) + 'đ';
        }
        function showToast(message, type = 'info') {
            window.dispatchEvent(new CustomEvent('toast', { detail: { message, type } }));
        }
    </script>
    @stack('scripts')
</body>
</html>
