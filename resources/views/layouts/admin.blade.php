<!DOCTYPE html>
<html lang="vi" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Quản trị — PTFilm')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

    <style type="text/tailwindcss">
        @theme {
            --font-sans: 'Be Vietnam Pro', ui-sans-serif, system-ui, sans-serif;
        }
        [x-cloak] { display: none !important; }
    </style>

    <style>
        body {
            background-color: #f8fafc;
            color: #0f172a;
            font-family: 'Be Vietnam Pro', system-ui, sans-serif;
        }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen antialiased" x-data="{ sidebarOpen: false }">
@php
    $dashboardUrl = Route::has('admin.dashboard') ? route('admin.dashboard') : '#';
    $moviesUrl = Route::has('admin.movies.index') ? route('admin.movies.index') : '#';
    $cinemasUrl = Route::has('admin.cinemas.index') ? route('admin.cinemas.index') : '#';
    $showtimesUrl = Route::has('admin.showtimes.index') ? route('admin.showtimes.index') : '#';
    $combosUrl = Route::has('admin.combos.index') ? route('admin.combos.index') : '#';
    $promotionsUrl = Route::has('admin.promotions.index') ? route('admin.promotions.index') : '#';
    $bookingsUrl = Route::has('admin.bookings.index') ? route('admin.bookings.index') : '#';
    $homeUrl = Route::has('home') ? route('home') : url('/');
@endphp

    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-[#0f172a] text-slate-300 flex-col shrink-0 hidden lg:flex">
            <div class="h-16 px-5 flex items-center justify-between border-b border-slate-800">
                <a href="{{ $dashboardUrl }}" class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-lg bg-[#1e5bf0] flex items-center justify-center font-extrabold text-white text-sm">PT</span>
                    <div>
                        <div class="text-sm font-bold text-white leading-tight">PTFilm Admin</div>
                        <div class="text-[11px] text-slate-400">Quản lý hệ thống rạp</div>
                    </div>
                </a>
            </div>

            <nav class="flex-1 px-3 py-4 space-y-6 overflow-y-auto text-sm">
                <div>
                    <div class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Tổng quan</div>
                    <a href="{{ $dashboardUrl }}"
                       class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#1e5bf0] text-white font-medium' : 'hover:bg-slate-800 hover:text-white' }}">
                        <i data-lucide="bar-chart-3" class="w-4 h-4"></i>
                        <span>Báo cáo & Doanh thu</span>
                    </a>
                </div>

                <div>
                    <div class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Nội dung & Rạp</div>
                    <div class="space-y-1">
                        <a href="{{ $moviesUrl }}"
                           class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.movies.*') ? 'bg-[#1e5bf0] text-white font-medium' : 'hover:bg-slate-800 hover:text-white' }}">
                            <i data-lucide="film" class="w-4 h-4"></i>
                            <span>Quản lý Phim</span>
                        </a>
                        <a href="{{ $cinemasUrl }}"
                           class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.cinemas.*') ? 'bg-[#1e5bf0] text-white font-medium' : 'hover:bg-slate-800 hover:text-white' }}">
                            <i data-lucide="building-2" class="w-4 h-4"></i>
                            <span>Rạp, Phòng & Sơ đồ ghế</span>
                        </a>
                        <a href="{{ $showtimesUrl }}"
                           class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.showtimes.*') ? 'bg-[#1e5bf0] text-white font-medium' : 'hover:bg-slate-800 hover:text-white' }}">
                            <i data-lucide="calendar-clock" class="w-4 h-4"></i>
                            <span>Lịch chiếu & Giá vé</span>
                        </a>
                    </div>
                </div>

                <div>
                    <div class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Bán hàng & Vận hành</div>
                    <div class="space-y-1">
                        <a href="{{ $combosUrl }}"
                           class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.combos.*') ? 'bg-[#1e5bf0] text-white font-medium' : 'hover:bg-slate-800 hover:text-white' }}">
                            <i data-lucide="popcorn" class="w-4 h-4"></i>
                            <span>Combo bắp nước</span>
                        </a>
                        <a href="{{ $promotionsUrl }}"
                           class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.promotions.*') ? 'bg-[#1e5bf0] text-white font-medium' : 'hover:bg-slate-800 hover:text-white' }}">
                            <i data-lucide="tag" class="w-4 h-4"></i>
                            <span>Khuyến mãi</span>
                        </a>
                        <a href="{{ $bookingsUrl }}"
                           class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.bookings.*') ? 'bg-[#1e5bf0] text-white font-medium' : 'hover:bg-slate-800 hover:text-white' }}">
                            <i data-lucide="ticket-check" class="w-4 h-4"></i>
                            <span>Đơn vé, QR & Hoàn tiền</span>
                        </a>
                    </div>
                </div>
            </nav>

            <div class="p-4 border-t border-slate-800 space-y-2">
                <a href="{{ $homeUrl }}" class="flex items-center justify-center gap-2 w-full py-2 px-3 rounded-lg bg-slate-800 hover:bg-slate-700 text-xs font-medium text-slate-200 transition">
                    <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                    <span>Xem trang Khách hàng</span>
                </a>
                @auth
                    @if (Route::has('logout'))
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex items-center justify-center gap-2 w-full py-2 px-3 rounded-lg bg-red-500/10 hover:bg-red-500/20 text-xs font-medium text-red-400 transition cursor-pointer">
                                <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                                <span>Đăng xuất</span>
                            </button>
                        </form>
                    @endif
                @endauth
            </div>
        </aside>

        <!-- Main Column -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Topbar -->
            <header class="h-16 bg-white border-b border-slate-200 px-4 sm:px-6 flex items-center justify-between sticky top-0 z-30">
                <div class="flex items-center gap-3">
                    <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden p-2 rounded-lg hover:bg-slate-100 text-slate-600">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>
                    <div>
                        <h1 class="text-base sm:text-lg font-bold text-slate-900 leading-tight">@yield('page_title', 'Tổng quan')</h1>
                        @hasSection('page_subtitle')
                            <p class="text-xs text-slate-500">@yield('page_subtitle')</p>
                        @endif
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ $homeUrl }}" class="sm:hidden text-xs font-medium text-slate-600 hover:text-slate-900">Khách hàng</a>
                    <div class="flex items-center gap-2 pl-2 pr-3 py-1.5 rounded-lg bg-slate-100 border border-slate-200">
                        <span class="w-6 h-6 rounded-full bg-slate-900 text-white flex items-center justify-center text-[11px] font-bold">
                            {{ auth()->check() ? mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) : 'AD' }}
                        </span>
                        <span class="text-xs font-semibold text-slate-700 hidden sm:inline">
                            {{ auth()->user()->name ?? 'Quản lý rạp' }}
                        </span>
                    </div>
                </div>
            </header>

            <!-- Mobile Drawer -->
            <div x-show="sidebarOpen" x-cloak class="lg:hidden fixed inset-0 z-50 flex">
                <div @click="sidebarOpen = false" class="fixed inset-0 bg-black/50"></div>
                <div class="relative w-64 bg-[#0f172a] text-slate-300 flex flex-col p-4 space-y-2 z-10">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-800">
                        <span class="font-bold text-white">PTFilm Admin</span>
                        <button @click="sidebarOpen = false" class="text-slate-400 hover:text-white"><i data-lucide="x" class="w-5 h-5"></i></button>
                    </div>
                    <a href="{{ $dashboardUrl }}" class="px-3 py-2 rounded-lg hover:bg-slate-800 text-sm">Báo cáo & Doanh thu</a>
                    <a href="{{ $moviesUrl }}" class="px-3 py-2 rounded-lg hover:bg-slate-800 text-sm">Quản lý Phim</a>
                    <a href="{{ $cinemasUrl }}" class="px-3 py-2 rounded-lg hover:bg-slate-800 text-sm">Rạp, Phòng & Sơ đồ ghế</a>
                    <a href="{{ $showtimesUrl }}" class="px-3 py-2 rounded-lg hover:bg-slate-800 text-sm">Lịch chiếu & Giá vé</a>
                    <a href="{{ $combosUrl }}" class="px-3 py-2 rounded-lg hover:bg-slate-800 text-sm">Combo bắp nước</a>
                    <a href="{{ $promotionsUrl }}" class="px-3 py-2 rounded-lg hover:bg-slate-800 text-sm">Khuyến mãi</a>
                    <a href="{{ $bookingsUrl }}" class="px-3 py-2 rounded-lg hover:bg-slate-800 text-sm">Đơn vé, QR & Hoàn tiền</a>
                    <div class="pt-3 border-t border-slate-800">
                        <a href="{{ $homeUrl }}" class="block px-3 py-2 rounded-lg bg-slate-800 text-center text-xs text-white">Về trang Khách hàng</a>
                    </div>
                </div>
            </div>

            <!-- Page Body -->
            <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Global Toast -->
    <div x-data="{ show: false, message: '', type: 'info', timer: null }"
         x-init="
            @if (session('success'))
                message = @js(session('success')); type = 'success'; show = true; timer = setTimeout(() => show = false, 3200);
            @elseif (session('error'))
                message = @js(session('error')); type = 'error'; show = true; timer = setTimeout(() => show = false, 3500);
            @endif
         "
         @toast.window="message = $event.detail.message; type = $event.detail.type || 'info'; show = true; clearTimeout(timer); timer = setTimeout(() => show = false, 3000)"
         x-show="show"
         x-cloak
         x-transition.opacity.duration.200ms
         class="fixed bottom-5 right-5 z-50">
        <div class="px-4 py-3 rounded-xl shadow-lg border text-sm font-medium"
             :class="{
                'bg-emerald-600 border-emerald-700 text-white': type === 'success',
                'bg-red-600 border-red-700 text-white': type === 'error',
                'bg-slate-900 border-slate-800 text-white': type === 'info'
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
