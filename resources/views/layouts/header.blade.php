@php
    $defaultPageTitle = match (true) {
        request()->routeIs('management.ular.*') => __('ui.navigation.manage_snakes'),
        request()->routeIs('taxonomy.categories-families.*') => __('ui.navigation.categories'),
        request()->routeIs('taxonomy.taksonomi.*') => __('ui.navigation.taxonomy'),
        request()->routeIs('education.penanganan-gigitan.*') => __('ui.navigation.first_aid'),
        request()->routeIs('users.*') => __('ui.navigation.users'),
        default => __('ui.dashboard.overview'),
    };
@endphp
<header class="header-container px-6 flex items-center justify-between">
    <h1 class="font-bold text-lg text-white">@yield('page_title', $defaultPageTitle)</h1>
    <div class="flex items-center gap-3">
        <div class="glass-language-control rounded-xl p-1">
            @include('layouts.language-switcher')
        </div>
        <a href="{{ route('home') }}" target="_blank" class="px-3.5 py-1.5 text-xs font-medium text-slate-300 bg-slate-800 hover:bg-slate-700 border border-slate-700 rounded-lg transition-colors flex items-center gap-2">
            <span>🌐</span>
            <span>{{ __('ui.navigation.open_portal') }}</span>
        </a>
    </div>
</header>