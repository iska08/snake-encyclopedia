<div>
    <!-- You must be the change you wish to see in the world. - Mahatma Gandhi -->
</div>
@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-5xl space-y-6">
    <a href="{{ route('management.ular.index') }}" class="inline-flex items-center gap-2 text-sm text-emerald-700 hover:underline">
        ← {{ __('ui.snake.back_to_list') }}
    </a>

    <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('ui.snake.detail_title') }}</p>
                <p class="text-sm font-medium text-emerald-700">{{ $ular->nama_lokal }}</p>
                <h1 class="mt-1 text-3xl font-bold text-gray-900">{{ $ular->nama_ilmiah }}</h1>
                @if ($ular->nama_inggris)
                    <p class="mt-1 text-sm text-gray-500">{{ $ular->nama_inggris }}</p>
                @endif
            </div>
            @if (auth()->user()->hasRole(['admin', 'editor']))
                <a href="{{ route('management.ular.edit', $ular) }}" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
                    {{ __('ui.snake.edit') }}
                </a>
            @endif
        </div>

        <div class="mt-6 grid gap-5 border-t border-gray-100 pt-6 sm:grid-cols-2 lg:grid-cols-3">
            <div>
                <h2 class="text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('ui.snake.venom_level') }}</h2>
                <p class="mt-1 font-medium text-gray-900">{{ $ular->tingkatBisa?->kategori ? __('ui.venom.'.strtolower(str_replace(' ', '_', $ular->tingkatBisa->kategori))) : '-' }}</p>
                <p class="mt-1 text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('ui.snake.venom_type') }}</p>
                <p class="text-sm text-gray-600">{{ $ular->tingkatBisa?->tipe_racun ?? '-' }}</p>
            </div>
            <div>
                <h2 class="text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('ui.snake.conservation') }}</h2>
                <p class="mt-1 font-medium text-gray-900">{{ $ular->status_konservasi ?? '-' }}</p>
            </div>
            <div>
                <h2 class="text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('ui.navigation.taxonomy') }}</h2>
                <p class="mt-1 font-medium text-gray-900">{{ $ular->taksonomi?->genus }} ({{ $ular->taksonomi?->famili }})</p>
            </div>
            <div>
                <h2 class="text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('ui.snake.reproduction_type') }}</h2>
                <p class="mt-1 font-medium text-gray-900">{{ $ular->caraBerkembangBiak?->tipe_reproduksi ?? '-' }}</p>
            </div>
            @if ($ular->deskripsi_umum)
                <div class="sm:col-span-2 lg:col-span-3">
                    <h2 class="text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('ui.snake.description') }}</h2>
                    <p class="mt-1 whitespace-pre-line text-gray-700">{{ $ular->deskripsi_umum }}</p>
                </div>
            @endif
        </div>
    </section>

    @if ($ular->ciriFisik)
        <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-gray-900">{{ __('ui.snake.physical_traits') }}</h2>
            <dl class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('ui.snake.average_length') }}</dt>
                    <dd class="mt-1 text-gray-800">{{ $ular->ciriFisik->panjang_rata_rata_cm ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('ui.snake.maximum_length') }}</dt>
                    <dd class="mt-1 text-gray-800">{{ $ular->ciriFisik->panjang_maksimum_cm ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('ui.snake.dominant_color') }}</dt>
                    <dd class="mt-1 text-gray-800">{{ $ular->ciriFisik->warna_dominan ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('ui.snake.body_pattern') }}</dt>
                    <dd class="mt-1 text-gray-800">{{ $ular->ciriFisik->pola_tubuh ?? '-' }}</dd>
                </div>
            </dl>
        </section>
    @endif

    @if ($ular->habitat)
        <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-gray-900">{{ __('ui.snake.habitat') }}</h2>
            <p class="mt-3 text-sm text-gray-700">{{ $ular->habitat->tipe_habitat }}</p>
            <p class="mt-1 text-sm text-gray-600">{{ $ular->habitat->wilayah_penyebaran }}</p>
        </section>
    @endif

    <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold text-gray-900">{{ __('ui.snake.gallery') }}</h2>
        @if ($ular->galeris->isNotEmpty())
            <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($ular->galeris as $image)
                    <figure>
                        <img src="{{ asset($image->url_gambar) }}" alt="{{ $image->caption ?? $ular->nama_lokal }}" class="h-48 w-full rounded-lg object-cover">
                        @if ($image->caption)
                            <figcaption class="mt-2 text-sm text-gray-600">{{ $image->caption }}</figcaption>
                        @endif
                    </figure>
                @endforeach
            </div>
        @else
            <p class="mt-3 text-sm text-gray-500">{{ __('ui.snake.no_images') }}</p>
        @endif
    </section>
</div>
@endsection
