<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'CatStay')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/template/css/style.css') }}">

    @stack('styles')

</head>

<body>

    @include('frontend.partials.navbar')

    <main>

        @yield('content')

    </main>

    @include('frontend.partials.footer')

    <script src="{{ asset('assets/template/js/style.js') }}"></script>

    @stack('scripts')

</body>

</html>