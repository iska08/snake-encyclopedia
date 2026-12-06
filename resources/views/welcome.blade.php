@extends('layouts.app')
@section('content')
<!-- 1. Dazzle Hero Section -->
<section class="text-center py-12 mb-12">
    <span class="text-xs font-bold uppercase tracking-widest text-emerald-500 bg-emerald-950/60 px-4 py-1.5 rounded-full border border-emerald-800/40">
        {{ __('ui.home.tagline') }}
    </span>
    <h1 class="dazzle-title text-5xl md:text-6xl mt-4 mb-4">
        {{ __('ui.home.title') }}
    </h1>
    <p class="text-gray-400 max-w-2xl mx-auto text-base">
        {{ __('ui.home.description') }}
    </p>
    <a href="{{ route('encyclopedia.index') }}" class="mt-6 inline-flex rounded-lg bg-emerald-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-emerald-500">
        {{ __('ui.home.browse_species') }}
    </a>
</section>
<!-- 2. Ringkasan Beberapa Tabel (Summary Cards) -->
<section id="habitats" class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-16">
    <div class="snake-card p-6">
        <div class="text-gray-400 text-xs font-bold tracking-wider uppercase mb-1">{{ __('ui.home.total_species') }}</div>
        <div class="text-3xl font-extrabold text-white">{{ $totalSpecies ?? 128 }}</div>
        <div class="text-xs text-emerald-400 mt-2 flex items-center gap-1">
            <span>↑</span> {{ __('ui.home.verified') }}
        </div>
    </div>
    <div class="snake-card p-6">
        <div class="text-gray-400 text-xs font-bold tracking-wider uppercase mb-1">{{ __('ui.home.venomous') }}</div>
        <div class="text-3xl font-extrabold text-rose-500">{{ $venomousCount ?? 42 }}</div>
        <div class="text-xs text-rose-400/80 mt-2">{{ __('ui.home.special_care') }}</div>
    </div>
    <div class="snake-card p-6">
        <div class="text-gray-400 text-xs font-bold tracking-wider uppercase mb-1">{{ __('ui.home.habitats') }}</div>
        <div class="text-3xl font-extrabold text-amber-500">{{ $habitatCount ?? 18 }}</div>
        <div class="text-xs text-amber-400/80 mt-2">{{ __('ui.home.registered_regions') }}</div>
    </div>
    <div class="snake-card p-6">
        <div class="text-gray-400 text-xs font-bold tracking-wider uppercase mb-1">{{ __('ui.home.realtime') }}</div>
        <div class="text-3xl font-extrabold text-emerald-400">Reverb ON</div>
        <div class="text-xs text-emerald-400/80 mt-2">{{ __('ui.home.listening') }}</div>
    </div>
</section>
<!-- 3. Auto Horizontal Scroll (Infinite Marquee) Spesies Ular -->
<section id="featured" class="mb-16">
    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end mb-6">
        <div>
            <h2 class="text-2xl font-bold text-white">{{ __('ui.home.featured') }}</h2>
            <p class="text-xs text-gray-400">{{ __('ui.home.pause_hint') }}</p>
        </div>
        <a href="{{ route('encyclopedia.index') }}" class="text-sm font-semibold text-emerald-400 hover:underline">
            {{ __('ui.home.browse_species') }} →
        </a>
    </div>
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($featuredSnakes as $ular)
            <a href="{{ route('encyclopedia.show', ['ular' => $ular->slug]) }}" class="snake-card block overflow-hidden p-4 transition hover:-translate-y-1">
                <div class="mb-3 h-40 overflow-hidden rounded-lg bg-emerald-950/40">
                    @if ($ular->galeris->isNotEmpty())
                        <img src="{{ asset($ular->galeris->first()->url_gambar) }}" alt="{{ $ular->nama_lokal }}" class="h-full w-full object-cover">
                    @else
                        <div class="flex h-full items-center justify-center text-5xl" aria-hidden="true">🐍</div>
                    @endif
                </div>
                <h3 class="text-lg font-bold text-white">{{ $ular->nama_lokal }}</h3>
                <p class="text-sm italic text-gray-300">{{ $ular->nama_ilmiah }}</p>
                <p class="mt-2 text-xs text-gray-400">
                    {{ $ular->tingkatBisa ? __('ui.venom.'.strtolower(str_replace(' ', '_', $ular->tingkatBisa->kategori))) : __('ui.snake.not_recorded') }}
                </p>
            </a>
        @empty
            <p class="text-sm text-gray-400">{{ __('ui.snake.empty') }}</p>
        @endforelse
    </div>
</section>
@endsection