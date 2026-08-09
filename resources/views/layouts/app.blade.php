<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Laravel'))</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Styles -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body>
    <div class="layout-wrapper">
        <header>
            <a href="/" class="header-brand">
                {{ config('app.name', 'ASMS') }}
            </a>
            
            <nav>
                <!-- Add your navigation links here -->
            </nav>
        </header>

        <main>
            @yield('content')
        </main>

        <footer>
            &copy; {{ date('Y') }} {{ config('app.name', 'ASMS') }}. All rights reserved.
        </footer>
    </div>

    @stack('scripts')
</body>
</html>
