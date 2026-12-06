<div>
    <!-- Simplicity is the consequence of refined emotions. - Jean D'Alembert -->
</div>
@extends('layouts.app')

@section('content')
<section class="space-y-8">
    <div class="flex flex-col gap-5 md:flex-row md:items-end md:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-widest text-emerald-400">{{ __('ui.site.name') }}</p>
            <h1 class="mt-2 text-3xl font-bold text-white md:text-4xl">{{ __('ui.snake.catalog_title') }}</h1>
            <p class="mt-2 max-w-2xl text-sm text-gray-400">{{ __('ui.snake.catalog_description') }}</p>
        </div>

        <form action="{{ route('encyclopedia.index') }}" method="GET" class="flex w-full gap-2 md:max-w-md">
            <label for="q" class="sr-only">{{ __('ui.snake.search_placeholder') }}</label>
            <input id="q" name="q" type="search" value="{{ $search }}" placeholder="{{ __('ui.snake.search_placeholder') }}"
                class="min-w-0 flex-1 rounded-lg border border-slate-700 bg-slate-900 px-4 py-2.5 text-sm text-white placeholder:text-gray-500 focus:border-emerald-500 focus:outline-none">
            <button type="submit" class="rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-500">
                {{ __('ui.snake.search') }}
            </button>
        </form>
    </div>

    @if ($search !== '')
        <div class="flex items-center justify-between gap-3 text-sm text-gray-400">
            <p>{{ __('ui.snake.search') }}: <span class="font-medium text-white">{{ $search }}</span></p>
            <a href="{{ route('encyclopedia.index') }}" class="text-emerald-400 hover:underline">{{ __('ui.snake.clear_search') }}</a>
        </div>
    @endif

    @if ($ulars->isNotEmpty())
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($ulars as $ular)
                <article class="overflow-hidden rounded-xl border border-slate-800 bg-slate-900/80 transition hover:border-emerald-700">
                    <a href="{{ route('encyclopedia.show', ['ular' => $ular->slug]) }}" class="block">
                        <div class="h-48 bg-emerald-950/40">
                            @if ($ular->galeris->isNotEmpty())
                                <img src="{{ asset($ular->galeris->first()->url_gambar) }}" alt="{{ $ular->nama_lokal }}" class="h-full w-full object-cover">
                            @else
                                <div class="flex h-full items-center justify-center text-6xl" aria-hidden="true">🐍</div>
                            @endif
                        </div>
                        <div class="space-y-3 p-5">
                            <div>
                                <h2 class="text-lg font-bold text-white">{{ $ular->nama_lokal }}</h2>
                                <p class="text-sm italic text-gray-400">{{ $ular->nama_ilmiah }}</p>
                                @if ($ular->nama_inggris)
                                    <p class="text-xs text-gray-500">{{ $ular->nama_inggris }}</p>
                                @endif
                            </div>
                            <div class="flex flex-wrap gap-2 text-xs">
                                @if ($ular->tingkatBisa)
                                    <span class="rounded-full bg-emerald-950 px-3 py-1 text-emerald-300">
                                        {{ __('ui.venom.'.strtolower(str_replace(' ', '_', $ular->tingkatBisa->kategori))) }}
                                    </span>
                                @endif
                                @if ($ular->status_konservasi)
                                    <span class="rounded-full bg-slate-800 px-3 py-1 text-gray-300">{{ $ular->status_konservasi }}</span>
                                @endif
                            </div>
                            @if ($ular->deskripsi_umum)
                                <p class="line-clamp-3 text-sm text-gray-400">{{ $ular->deskripsi_umum }}</p>
                            @endif
                            <span class="inline-flex text-sm font-semibold text-emerald-400">{{ __('ui.snake.view_details') }} →</span>
                        </div>
                    </a>
                </article>
            @endforeach
        </div>

        <div class="text-gray-300">
            {{ $ulars->links() }}
        </div>
    @else
        <div class="rounded-xl border border-slate-800 bg-slate-900/70 p-10 text-center">
            @if ($search === '')
                <p class="text-gray-300">{{ __('ui.snake.empty') }}</p>
            @else
                <p class="text-gray-300">{{ __('ui.snake.no_results') }}</p>
            @endif
        </div>
    @endif
</section>
@endsection
