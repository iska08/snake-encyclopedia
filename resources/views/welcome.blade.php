@extends('layouts.app')
@section('content')
<!-- 1. Dazzle Hero Section -->
<section class="glass-hero mb-10 px-5 py-12 text-center sm:px-10 sm:py-16">
    <span class="inline-flex items-center gap-2 rounded-full border border-emerald-300/15 bg-emerald-950/35 px-4 py-2 text-[10px] font-bold uppercase tracking-[0.18em] text-emerald-200 sm:text-xs">
        {{ __('ui.home.tagline') }}
    </span>
    <h1 class="dazzle-title mt-5 text-4xl sm:text-5xl md:text-6xl">
        {{ __('ui.home.title') }}
    </h1>
    <p class="mx-auto mt-4 max-w-2xl text-sm leading-7 text-gray-300 sm:text-base">
        {{ __('ui.home.description') }}
    </p>
    <a href="{{ route('encyclopedia.index') }}" class="glass-button mt-7">
        {{ __('ui.home.browse_species') }}
        <span aria-hidden="true">→</span>
    </a>
</section>
<!-- 2. Ringkasan Beberapa Tabel (Summary Cards) -->
<section id="habitats" class="grid scroll-mt-28 grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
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