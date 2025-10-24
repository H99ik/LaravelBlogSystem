<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased">
    @if (Route::has('login'))
    <nav class="fixed top-0 right-0 p-6 text-sm z-50">
        @auth
        <a href="{{ url('/dashboard') }}" class="font-semibold text-white/80 hover:text-white hover:underline">
            Dashboard
        </a>
        @else
        <a href="{{ route('login') }}" class="font-semibold text-white/80 hover:text-white hover:underline">
            Log in
        </a>
        @if (Route::has('register'))
        <a href="{{ route('register') }}" class="ml-4 font-semibold text-white/80 hover:text-white hover:underline">
            Register
        </a>
        @endif
        @endauth
    </nav>
    @endif

    <div class="relative min-h-screen flex items-center justify-center bg-gray-900 text-white">
        <!-- put overlay behind everything -->
        <div class="absolute inset-0 z-0 bg-gradient-to-b from-gray-900 via-gray-800 to-gray-900"></div>

        <div class="relative z-10 text-center px-6">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">Welcome to Laravel!</h1>
            <p class="text-white/80">
                Laravel v{{ Illuminate\Foundation\Application::VERSION }} (PHP v{{ PHP_VERSION }})
            </p>
        </div>
    </div>
</body>

</html>