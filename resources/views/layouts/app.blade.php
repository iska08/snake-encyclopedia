<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('ui.site.name') }}</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <!-- Vite Assets (Cache Busting Integrated) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col">
    <!-- Header Navigation -->
    <header class="py-6 px-8 border-b border-emerald-900/30 backdrop-blur-md sticky top-0 z-50 bg-[#0f1412]/80">
        <div class="max-w-7xl mx-auto flex flex-wrap justify-between items-center gap-4">
            <div class="flex items-center gap-3">
                <span class="text-2xl">🐍</span>
                <span class="text-xl font-bold tracking-wider text-emerald-400">SERPENTIA</span>
            </div>
            <nav class="flex gap-6 text-sm font-semibold text-gray-400">
                <a href="{{ route('home') }}" class="hover:text-emerald-400 transition">{{ __('ui.navigation.home') }}</a>
                <a href="{{ route('encyclopedia.index') }}" class="hover:text-emerald-400 transition">{{ __('ui.navigation.encyclopedia') }}</a>
                <a href="#habitats" class="hover:text-emerald-400 transition">{{ __('ui.navigation.habitats') }}</a>
                <a href="{{ route('login') }}" class="hover:text-emerald-400 transition">{{ __('ui.navigation.login') }}</a>
            </nav>
            @include('layouts.language-switcher')
        </div>
    </header>
    <div class="mx-auto mt-4 flex w-full max-w-7xl flex-col gap-1 px-4 text-center text-xs text-emerald-200/80">
        <p>{{ __('ui.site.scope') }}</p>
        <p class="text-amber-300/80">{{ __('ui.site.noncommercial') }}</p>
    </div>
    <!-- Main Content -->
    <main class="flex-grow py-10 px-4 max-w-7xl mx-auto w-full">
        @yield('content')
    </main>
    @include('layouts.footer')
    @stack('scripts')
</body>
</html>