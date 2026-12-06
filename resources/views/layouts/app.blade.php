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
<body class="glass-body min-h-screen flex flex-col">
    @include('layouts.nature-atmosphere')
    <!-- Header Navigation -->
    <header class="glass-header px-5 py-4 sm:px-8">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="group flex items-center gap-3">
                <span class="glass-brand-mark text-xl transition-transform group-hover:rotate-6">🐍</span>
                <span class="text-lg font-extrabold tracking-[0.12em] text-emerald-300 sm:text-xl">SERPENTIA</span>
            </a>
            <nav class="flex flex-wrap items-center justify-center gap-1 text-xs font-semibold sm:text-sm">
                <a href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif class="glass-nav-link">{{ __('ui.navigation.home') }}</a>
                <a href="{{ route('encyclopedia.index') }}" @if (request()->routeIs('encyclopedia.*')) aria-current="page" @endif class="glass-nav-link">{{ __('ui.navigation.encyclopedia') }}</a>
                <a href="{{ route('home') }}#habitats" class="glass-nav-link">{{ __('ui.navigation.habitats') }}</a>
                <a href="{{ route('login') }}" class="glass-nav-link">{{ __('ui.navigation.login') }}</a>
            </nav>
            <div class="glass-language-control rounded-xl p-1">
                @include('layouts.language-switcher')
            </div>
        </div>
    </header>
    <div class="glass-notice relative z-10 mx-auto mt-4 flex w-fit max-w-7xl flex-col gap-1 px-5 py-2.5 text-center text-[11px] text-emerald-100/80 sm:text-xs">
        <p>{{ __('ui.site.scope') }}</p>
        <p class="text-amber-300/80">{{ __('ui.site.noncommercial') }}</p>
    </div>
    <!-- Main Content -->
    <main class="relative z-10 mx-auto w-full max-w-7xl flex-grow px-4 py-10 sm:px-6">
        @yield('content')
    </main>
    <div class="glass-footer">
        @include('layouts.footer')
    </div>
    @include('layouts.card-details-modal')
    @stack('scripts')
</body>
</html>