<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') | {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    @stack('styles')
</head>
<body>
    @include('admin.partials.header')

    <div class="wrapper">
        @include('admin.partials.sidebar')

        <main class="content">
            @yield('content')
        </main>
    </div>

    @include('admin.partials.footer')

    @stack('scripts')
</body>
</html>