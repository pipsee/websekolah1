
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Industro') }}</title>

    @include('layouts.frontend.css')
</head>
<body>

    @include('layouts.frontend.navbar')

    <main class="container-fluid px-0 bg-light">
        <div class="container py-5">
            @yield('content')
        </div>
    </main>

    @include('layouts.frontend.footer')

    @include('layouts.frontend.js')

</body>
</html>
