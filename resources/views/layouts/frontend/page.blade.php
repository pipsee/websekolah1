<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name', 'Industro'))</title>
    @include('layouts.frontend.css')
</head>
<body>
    <div id="spinner"
        class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;"></div>
    </div>

    @include('layouts.frontend.topbar')
    @include('layouts.frontend.navbar')

    @yield('konten')

    @include('layouts.frontend.footer')
    @include('layouts.frontend.js')
</body>
</html>
