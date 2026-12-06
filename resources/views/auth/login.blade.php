<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('ui.login.title') }}</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Vite Assets Entrypoint -->
    @vite(['resources/css/login.css', 'resources/js/app.js'])
</head>
<body class="bg-auth-gradient text-slate-100 min-h-screen flex items-center justify-center p-4 relative overflow-hidden font-['Plus_Jakarta_Sans']">
    <div class="absolute top-4 right-4 z-20">
        @include('layouts.language-switcher')
    </div>
    <!-- Background Glow Elements -->
    <div class="absolute top-1/4 left-1/2 -translate-x-1/2 -translate-y-1/2 w-96 h-96 glow-emerald rounded-full pointer-events-none"></div>
    <div class="absolute bottom-10 right-10 w-72 h-72 glow-teal rounded-full pointer-events-none"></div>
    <div class="w-full max-w-md relative z-10">
        <!-- Logo & Header -->
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 mb-3 group">
                <span class="text-4xl transform group-hover:scale-110 transition-transform duration-200">🐍</span>
            </a>
            <h1 class="text-2xl font-bold tracking-tight text-white">Snake Encyclopedia</h1>
            <p class="text-slate-400 text-sm mt-1">{{ __('ui.login.description') }}</p>
        </div>
        <!-- Form Card -->
        <div class="bg-slate-900/80 backdrop-blur-xl border border-slate-800 rounded-2xl p-6 sm:p-8 shadow-2xl">
            @if (session('status'))
                <div class="mb-5 p-3.5 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-sm">
                    {{ session('status') }}
                </div>
            @endif
            <form action="{{ route('login') }}" method="POST" class="space-y-5">
                @csrf
                <!-- Username -->
                <div>
                    <label for="username" class="block text-sm font-medium text-slate-300 mb-2">{{ __('ui.login.username') }}</label>
                    <input 
                        type="text" 
                        id="username" 
                        name="username" 
                        value="{{ old('username') }}" 
                        required 
                        autofocus 
                        placeholder="{{ __('ui.login.username_placeholder') }}"
                        class="w-full px-4 py-3 bg-slate-950/60 border @error('username') border-red-500/80 focus:ring-red-500/50 @else border-slate-800 focus:border-emerald-500 focus:ring-emerald-500/30 @enderror rounded-xl text-slate-100 placeholder-slate-500 text-sm focus:outline-none focus:ring-2 transition-all duration-200"
                    >
                    @error('username')
                        <p class="mt-2 text-xs text-red-400 flex items-center gap-1">
                            <span>⚠️</span> {{ $message }}
                        </p>
                    @enderror
                </div>
                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-slate-300 mb-2">{{ __('ui.login.password') }}</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        required 
                        placeholder="••••••••"
                        class="w-full px-4 py-3 bg-slate-950/60 border @error('password') border-red-500/80 focus:ring-red-500/50 @else border-slate-800 focus:border-emerald-500 focus:ring-emerald-500/30 @enderror rounded-xl text-slate-100 placeholder-slate-500 text-sm focus:outline-none focus:ring-2 transition-all duration-200"
                    >
                    @error('password')
                        <p class="mt-2 text-xs text-red-400 flex items-center gap-1">
                            <span>⚠️</span> {{ $message }}
                        </p>
                    @enderror
                </div>
                <!-- Submit Button -->
                <div class="pt-2">
                    <button 
                        type="submit" 
                        class="w-full py-3.5 px-4 bg-emerald-600 hover:bg-emerald-500 text-white font-semibold rounded-xl text-sm transition-all duration-200 shadow-lg shadow-emerald-950/50 hover:shadow-emerald-600/20 active:scale-[0.99] flex items-center justify-center gap-2"
                    >
                        <span>{{ __('ui.login.submit') }}</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </button>
                </div>
            </form>
        </div>
        <!-- Back Link -->
        <div class="text-center mt-6">
            <a href="{{ route('home') }}" class="text-xs text-slate-400 hover:text-emerald-400 transition-colors inline-flex items-center gap-1">
                ← {{ __('ui.login.back_home') }}
            </a>
        </div>
        <p class="mt-8 text-center text-[10px] uppercase tracking-wider text-amber-400/80">{{ __('ui.site.noncommercial') }}</p>
    </div>
</body>
</html>