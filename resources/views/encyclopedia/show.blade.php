<div>
    <!-- Simplicity is the consequence of refined emotions. - Jean D'Alembert -->
</div>
@extends('layouts.app')

@section('content')
<article class="mx-auto max-w-5xl space-y-6">
    <a href="{{ route('encyclopedia.index') }}" class="inline-flex items-center gap-2 text-sm text-emerald-400 hover:underline">
        ← {{ __('ui.snake.back_to_catalog') }}
    </a>

    <section class="glass-panel overflow-hidden">
        @if ($ular->galeris->isNotEmpty())
            <div class="grid gap-3 bg-black/20 p-3 sm:grid-cols-2">
                @foreach ($ular->galeris as $image)
                    <figure>
                        <img src="{{ asset($image->url_gambar) }}" alt="{{ $ular->display_name }}" class="h-64 w-full rounded-lg object-cover">
                        @if ($image->localizedContent('caption') || $image->fotografer)
                            <figcaption class="flex flex-wrap justify-between gap-2 px-1 pt-2 text-xs text-gray-400">
                                <span>{{ $image->localizedContent('caption') }}</span>
                                @if ($image->fotografer)
                                    <span>{{ __('ui.snake.photographer') }}: {{ $image->fotografer }}</span>
                                @endif
                            </figcaption>
                        @endif
                    </figure>
                @endforeach
            </div>
        @endif

        <div class="space-y-6 p-6 md:p-8">
            <div>
                <p class="text-sm font-semibold uppercase tracking-widest text-emerald-400">{{ __('ui.snake.detail_title') }}</p>
                <h1 class="mt-2 text-3xl font-bold text-white md:text-4xl">{{ $ular->display_name }}</h1>
                @if ($ular->display_name !== $ular->nama_ilmiah)
                    <p class="mt-1 text-lg italic text-gray-300">{{ $ular->nama_ilmiah }}</p>
                @endif
            </div>

            @if ($ular->localizedContent('deskripsi_umum'))
                <div class="border-t border-slate-800 pt-5">
                    <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-400">{{ __('ui.snake.description') }}</h2>
                    <p class="mt-2 whitespace-pre-line leading-relaxed text-gray-200">{{ $ular->localizedContent('deskripsi_umum') }}</p>
                </div>
            @endif

            <dl class="grid gap-5 border-t border-slate-800 pt-5 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('ui.snake.venom_level') }}</dt>
                    <dd class="mt-1 font-medium text-white">
                        {{ $ular->tingkatBisa?->kategori ? __('ui.venom.'.strtolower(str_replace(' ', '_', $ular->tingkatBisa->kategori))) : __('ui.snake.not_recorded') }}
                    </dd>
                    <dt class="mt-3 text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('ui.snake.venom_type') }}</dt>
                    <dd class="mt-1 text-sm text-gray-300">
                        {{ $ular->tingkatBisa?->tipe_racun ? __('ui.venom_type_values.'.$ular->tingkatBisa->tipe_racun) : __('ui.snake.not_recorded') }}
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('ui.snake.conservation') }}</dt>
                    <dd class="mt-1 font-medium text-white">{{ $ular->status_konservasi ?? __('ui.snake.not_recorded') }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('ui.navigation.taxonomy') }}</dt>
                    <dd class="mt-1 font-medium text-white">
                        {{ $ular->taksonomi?->genus ?? __('ui.snake.not_recorded') }}
                        @if ($ular->taksonomi?->famili)
                            <span class="text-sm text-gray-400">({{ $ular->taksonomi->famili }})</span>
                        @endif
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('ui.snake.reproduction_type') }}</dt>
                    <dd class="mt-1 text-sm text-gray-300">{{ $ular->caraBerkembangBiak?->tipe_reproduksi ?? __('ui.snake.not_recorded') }}</dd>
                </div>
            </dl>
        </div>
    </section>

    @if ($ular->ciriFisik)
        <section class="glass-panel p-6 md:p-8">
            <h2 class="text-xl font-bold text-white">{{ __('ui.snake.physical_traits') }}</h2>
            <dl class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('ui.snake.average_length') }}</dt>
                    <dd class="mt-1 text-gray-200">{{ $ular->ciriFisik->panjang_rata_rata_cm ?? __('ui.snake.not_recorded') }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('ui.snake.maximum_length') }}</dt>
                    <dd class="mt-1 text-gray-200">{{ $ular->ciriFisik->panjang_maksimum_cm ?? __('ui.snake.not_recorded') }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('ui.snake.dominant_color') }}</dt>
                    <dd class="mt-1 text-gray-200">{{ $ular->ciriFisik->localizedContent('warna_dominan') ?? __('ui.snake.not_recorded') }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('ui.snake.body_pattern') }}</dt>
                    <dd class="mt-1 text-gray-200">{{ $ular->ciriFisik->localizedContent('pola_tubuh') ?? __('ui.snake.not_recorded') }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('ui.snake.head_shape') }}</dt>
                    <dd class="mt-1 text-gray-200">{{ $ular->ciriFisik->localizedContent('bentuk_kepala') ?? __('ui.snake.not_recorded') }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('ui.snake.pupil_shape') }}</dt>
                    <dd class="mt-1 text-gray-200">{{ $ular->ciriFisik->bentuk_pupil ? __('ui.pupil_shape_values.'.$ular->ciriFisik->bentuk_pupil) : __('ui.snake.not_recorded') }}</dd>
                </div>
                @if ($ular->ciriFisik->localizedContent('ciri_khas_lain'))
                    <div class="sm:col-span-2 lg:col-span-3">
                        <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('ui.snake.distinctive_features') }}</dt>
                        <dd class="mt-1 whitespace-pre-line text-gray-200">{{ $ular->ciriFisik->localizedContent('ciri_khas_lain') }}</dd>
                    </div>
                @endif
            </dl>
        </section>
    @endif

    @if ($ular->habitat)
        <section class="glass-panel p-6 md:p-8">
            <h2 class="text-xl font-bold text-white">{{ __('ui.snake.habitat') }}</h2>
            <dl class="mt-5 grid gap-5 sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('ui.snake.habitat_type') }}</dt>
                    <dd class="mt-1 text-gray-200">{{ $ular->habitat->localizedContent('tipe_habitat') ?? __('ui.snake.not_recorded') }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('ui.snake.elevation') }}</dt>
                    <dd class="mt-1 text-gray-200">{{ $ular->habitat->localizedContent('ketinggian_mdpl') ?? __('ui.snake.not_recorded') }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('ui.snake.activity') }}</dt>
                    <dd class="mt-1 text-gray-200">{{ $ular->habitat->aktivitas ? __('ui.activity_values.'.$ular->habitat->aktivitas) : __('ui.snake.not_recorded') }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('ui.snake.primary_diet') }}</dt>
                    <dd class="mt-1 whitespace-pre-line text-gray-200">{{ $ular->habitat->localizedContent('makanan_utama') ?? __('ui.snake.not_recorded') }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('ui.snake.distribution') }}</dt>
                    <dd class="mt-1 whitespace-pre-line text-gray-200">{{ $ular->habitat->localizedContent('wilayah_penyebaran') ?? __('ui.snake.not_recorded') }}</dd>
                </div>
            </dl>
        </section>
    @endif
</article>
@endsection
