<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('ui.dashboard.title') }}</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Vite Assets -->
    @vite(['resources/css/dashboard.css', 'resources/js/app.js'])
</head>
<body class="glass-body bg-slate-950 text-slate-100 min-h-screen flex font-['Plus_Jakarta_Sans']">
    @include('layouts.nature-atmosphere')
    <!-- Include Sidebar -->
    <div class="relative z-10 flex min-h-screen">
        @include('layouts.sidebar')
    <!-- Main Container -->
    <main class="relative z-10 flex min-w-0 flex-1 flex-col overflow-y-auto">
        <!-- Include Header -->
        @include('layouts.header')
        <!-- Dashboard Body Content -->
        <div class="p-6 md:p-8 space-y-8 flex-1">
            <!-- Welcome Banner -->
            <div class="glass-panel relative overflow-hidden p-6 md:p-8">
                <div class="relative z-10">
                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 inline-block mb-3">
                        {{ __('ui.dashboard.panel') }}
                    </span>
                    <h2 class="text-2xl md:text-3xl font-bold text-white mb-2">
                        {{ __('ui.dashboard.welcome', ['name' => auth()->user()->username ?? 'User']) }} 👋
                    </h2>
                    <p class="text-slate-400 text-sm max-w-2xl leading-relaxed">
                        {{ __('ui.dashboard.description') }}
                    </p>
                </div>
            </div>
            <!-- Quick Summary / Navigasi Pintas -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                <article class="glass-card uniform-card group p-6" data-card-preview>
                    <div class="uniform-card__body">
                    <div class="w-12 h-12 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                        🐍
                    </div>
                    <h3 class="uniform-card__title text-lg font-bold text-white mb-1">{{ __('ui.dashboard.snakes') }}</h3>
                    <p class="uniform-card__text text-xs text-slate-400 leading-relaxed mb-4">
                        {{ __('ui.dashboard.snakes_description') }}
                    </p>
                    <div class="uniform-card__actions flex flex-wrap items-center justify-between gap-3">
                        <a href="{{ route('management.ular.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-400 hover:underline">
                            {{ __('ui.dashboard.open_snakes') }} →
                        </a>
                        <button type="button" class="text-xs font-semibold text-slate-300 hover:text-white" data-card-details-trigger data-card-details-title="{{ __('ui.dashboard.snakes') }}" aria-haspopup="dialog">
                            {{ __('ui.snake.view_details') }}
                        </button>
                    </div>
                    </div>
                    <template data-card-details-template>
                        <p class="text-sm leading-7 text-slate-200">{{ __('ui.dashboard.snakes_description') }}</p>
                    </template>
                </article>
                <article class="glass-card uniform-card group p-6" data-card-preview>
                    <div class="uniform-card__body">
                    <div class="w-12 h-12 rounded-xl bg-teal-500/10 border border-teal-500/20 text-teal-400 text-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                        🏷️
                    </div>
                    <h3 class="uniform-card__title text-lg font-bold text-white mb-1">{{ __('ui.dashboard.taxonomy') }}</h3>
                    <p class="uniform-card__text text-xs text-slate-400 leading-relaxed mb-4">
                        {{ __('ui.dashboard.taxonomy_description') }}
                    </p>
                    <div class="uniform-card__actions flex flex-wrap items-center justify-between gap-3">
                        <a href="{{ route('taxonomy.taksonomi.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-teal-400 hover:underline">
                            {{ __('ui.dashboard.open_taxonomy') }} →
                        </a>
                        <button type="button" class="text-xs font-semibold text-slate-300 hover:text-white" data-card-details-trigger data-card-details-title="{{ __('ui.dashboard.taxonomy') }}" aria-haspopup="dialog">
                            {{ __('ui.snake.view_details') }}
                        </button>
                    </div>
                    </div>
                    <template data-card-details-template>
                        <p class="text-sm leading-7 text-slate-200">{{ __('ui.dashboard.taxonomy_description') }}</p>
                    </template>
                </article>
                <article class="glass-card uniform-card group p-6" data-card-preview>
                    <div class="uniform-card__body">
                    <div class="w-12 h-12 rounded-xl bg-amber-500/10 border border-amber-500/20 text-amber-400 text-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                        🏥
                    </div>
                    <h3 class="uniform-card__title text-lg font-bold text-white mb-1">{{ __('ui.dashboard.first_aid') }}</h3>
                    <p class="uniform-card__text text-xs text-slate-400 leading-relaxed mb-4">
                        {{ __('ui.dashboard.first_aid_description') }}
                    </p>
                    <div class="uniform-card__actions flex flex-wrap items-center justify-between gap-3">
                        <a href="{{ route('education.penanganan-gigitan.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-amber-400 hover:underline">
                            {{ __('ui.dashboard.open_education') }} →
                        </a>
                        <button type="button" class="text-xs font-semibold text-slate-300 hover:text-white" data-card-details-trigger data-card-details-title="{{ __('ui.dashboard.first_aid') }}" aria-haspopup="dialog">
                            {{ __('ui.snake.view_details') }}
                        </button>
                    </div>
                    </div>
                    <template data-card-details-template>
                        <p class="text-sm leading-7 text-slate-200">{{ __('ui.dashboard.first_aid_description') }}</p>
                    </template>
                </article>
            </div>
        </div>
        <!-- Include Footer -->
        @include('layouts.footer')
    </main>
    <!-- Include Toggle Modal Logout -->
    @include('layouts.modal-logout')
    @include('layouts.card-details-modal')
    </div>
</body>
</html>