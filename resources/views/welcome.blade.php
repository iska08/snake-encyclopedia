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
<section id="habitats" class="grid scroll-mt-28 grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
    <article class="snake-card uniform-card p-6" data-card-preview>
        <div class="uniform-card__body">
            <div class="text-gray-400 text-xs font-bold tracking-wider uppercase mb-1">{{ __('ui.home.total_species') }}</div>
            <div class="text-3xl font-extrabold text-white">{{ $totalSpecies ?? 128 }}</div>
            <div class="text-xs text-emerald-400 mt-2 flex items-center gap-1">
                <span>↑</span> {{ __('ui.home.verified') }}
            </div>
            <button type="button" class="uniform-card__actions text-left text-xs font-semibold text-slate-300 hover:text-white" data-card-details-trigger data-card-details-title="{{ __('ui.home.total_species') }}" aria-haspopup="dialog">
                {{ __('ui.snake.view_details') }}
            </button>
        </div>
        <template data-card-details-template>
            <p class="text-sm leading-7 text-slate-200">{{ __('ui.home.verified') }}</p>
        </template>
    </article>
    <article class="snake-card uniform-card p-6" data-card-preview>
        <div class="uniform-card__body">
            <div class="text-gray-400 text-xs font-bold tracking-wider uppercase mb-1">{{ __('ui.home.venomous') }}</div>
            <div class="text-3xl font-extrabold text-rose-500">{{ $venomousCount ?? 42 }}</div>
            <div class="text-xs text-rose-400/80 mt-2">{{ __('ui.home.special_care') }}</div>
            <button type="button" class="uniform-card__actions text-left text-xs font-semibold text-slate-300 hover:text-white" data-card-details-trigger data-card-details-title="{{ __('ui.home.venomous') }}" aria-haspopup="dialog">
                {{ __('ui.snake.view_details') }}
            </button>
        </div>
        <template data-card-details-template>
            <p class="text-sm leading-7 text-slate-200">{{ __('ui.home.special_care') }}</p>
        </template>
    </article>
    <article class="snake-card uniform-card p-6" data-card-preview>
        <div class="uniform-card__body">
            <div class="text-gray-400 text-xs font-bold tracking-wider uppercase mb-1">{{ __('ui.home.habitats') }}</div>
            <div class="text-3xl font-extrabold text-amber-500">{{ $habitatCount ?? 18 }}</div>
            <div class="text-xs text-amber-400/80 mt-2">{{ __('ui.home.registered_regions') }}</div>
            <button type="button" class="uniform-card__actions text-left text-xs font-semibold text-slate-300 hover:text-white" data-card-details-trigger data-card-details-title="{{ __('ui.home.habitats') }}" aria-haspopup="dialog">
                {{ __('ui.snake.view_details') }}
            </button>
        </div>
        <template data-card-details-template>
            <p class="text-sm leading-7 text-slate-200">{{ __('ui.home.registered_regions') }}</p>
        </template>
    </article>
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
            <article class="snake-card uniform-card p-4" data-card-preview>
                <div class="uniform-card__body gap-3">
                <a href="{{ route('encyclopedia.show', ['ular' => $ular->slug]) }}" class="block overflow-hidden rounded-lg bg-emerald-950/40">
                    @if ($ular->galeris->isNotEmpty())
                        <img src="{{ asset($ular->galeris->first()->url_gambar) }}" alt="{{ $ular->display_name }}" class="h-28 w-full object-cover">
                    @else
                        <div class="flex h-28 items-center justify-center text-5xl" aria-hidden="true">🐍</div>
                    @endif
                </a>
                <h3 class="uniform-card__title text-lg font-bold text-white">
                    <a href="{{ route('encyclopedia.show', ['ular' => $ular->slug]) }}">{{ $ular->display_name }}</a>
                </h3>
                @if ($ular->display_name !== $ular->nama_ilmiah)
                    <p class="truncate text-sm italic text-gray-300">{{ $ular->nama_ilmiah }}</p>
                @endif
                <p class="mt-2 text-xs text-gray-400">
                    {{ $ular->tingkatBisa ? __('ui.venom.'.strtolower(str_replace(' ', '_', $ular->tingkatBisa->kategori))) : __('ui.snake.not_recorded') }}
                </p>
                <div class="uniform-card__actions flex items-center justify-between gap-3">
                    <a href="{{ route('encyclopedia.show', ['ular' => $ular->slug]) }}" class="text-xs font-semibold text-emerald-300 hover:underline">{{ __('ui.snake.detail') }} →</a>
                    <button type="button" class="text-xs font-semibold text-slate-300 hover:text-white" data-card-details-trigger data-card-details-title="{{ $ular->display_name }}" aria-haspopup="dialog">
                        {{ __('ui.snake.view_details') }}
                    </button>
                </div>
                </div>
                <template data-card-details-template>
                    @include('management.ular.partials.card-details', ['ular' => $ular])
                </template>
            </article>
        @empty
            <p class="text-sm text-gray-400">{{ __('ui.snake.empty') }}</p>
        @endforelse
    </div>
</section>
@endsection