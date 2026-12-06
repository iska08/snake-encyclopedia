@extends('layouts.admin')
@section('page_title', __('ui.categories_families.title'))

@section('content')
<section class="space-y-6">
    <header class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.16em] text-emerald-300">{{ __('ui.navigation.taxonomy') }}</p>
            <h2 class="mt-2 text-2xl font-bold text-white">{{ __('ui.categories_families.title') }}</h2>
            <p class="mt-2 max-w-2xl text-sm text-slate-300">{{ __('ui.categories_families.description') }}</p>
        </div>
        <a href="{{ route('taxonomy.taksonomi.index') }}" class="glass-button text-sm">
            {{ __('ui.categories_families.manage_taxonomy') }}
            <span aria-hidden="true">→</span>
        </a>
    </header>

    @if (app()->isLocale('en'))
        <p class="rounded-xl border border-amber-200/15 bg-amber-300/10 px-4 py-3 text-sm text-amber-100">
            {{ __('ui.categories_families.english_notice') }}
        </p>
    @endif

    <section class="space-y-4" aria-labelledby="venom-categories-heading">
        <h3 id="venom-categories-heading" class="text-lg font-semibold text-white">{{ __('ui.categories_families.venom_categories') }}</h3>
        @if ($venomCategories->isNotEmpty())
            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($venomCategories as $category)
                    <article class="glass-card uniform-card p-5" data-card-preview>
                        <div class="uniform-card__body gap-3">
                        <div class="flex items-start justify-between gap-3">
                            <h4 class="font-semibold text-white">
                                {{ __('ui.venom.'.strtolower(str_replace(' ', '_', $category->kategori))) }}
                            </h4>
                            <span class="rounded-full border border-emerald-200/15 bg-emerald-300/10 px-2.5 py-1 text-xs text-emerald-100">
                                {{ __('ui.venom_type_values.'.$category->tipe_racun) }}
                            </span>
                        </div>
                        @unless (app()->isLocale('en'))
                            @if ($category->deskripsi_efek)
                                <p class="uniform-card__text text-sm leading-6 text-slate-300">
                                    <span class="font-medium text-slate-200">{{ __('ui.categories_families.effect') }}:</span>
                                    {{ $category->deskripsi_efek }}
                                </p>
                            @endif
                        @endunless
                        <p class="text-xs text-slate-400">
                            {{ __('ui.categories_families.species_count', ['count' => $category->ular_count]) }}
                        </p>
                        <button type="button" class="uniform-card__actions text-left text-xs font-semibold text-slate-300 hover:text-white" data-card-details-trigger data-card-details-title="{{ __('ui.venom.'.strtolower(str_replace(' ', '_', $category->kategori))) }}" aria-haspopup="dialog">
                            {{ __('ui.snake.view_details') }}
                        </button>
                        </div>
                        <template data-card-details-template>
                            <dl class="card-details-grid">
                                <div>
                                    <dt>{{ __('ui.categories_families.venom_categories') }}</dt>
                                    <dd>{{ __('ui.venom.'.strtolower(str_replace(' ', '_', $category->kategori))) }}</dd>
                                </div>
                                <div>
                                    <dt>{{ __('ui.snake.venom_type') }}</dt>
                                    <dd>{{ __('ui.venom_type_values.'.$category->tipe_racun) }}</dd>
                                </div>
                                <div>
                                    <dt>{{ __('ui.categories_families.species_count', ['count' => $category->ular_count]) }}</dt>
                                    <dd>{{ $category->ular_count }}</dd>
                                </div>
                                @if (!app()->isLocale('en') && $category->deskripsi_efek)
                                    <div class="card-details-grid__wide">
                                        <dt>{{ __('ui.categories_families.effect') }}</dt>
                                        <dd class="whitespace-pre-line">{{ $category->deskripsi_efek }}</dd>
                                    </div>
                                @endif
                            </dl>
                        </template>
                    </article>
                @endforeach
            </div>
        @else
            <div class="glass-panel p-6 text-sm text-slate-300">{{ __('ui.categories_families.empty_categories') }}</div>
        @endif
    </section>

    <section class="space-y-4" aria-labelledby="families-heading">
        <h3 id="families-heading" class="text-lg font-semibold text-white">{{ __('ui.categories_families.families') }}</h3>
        @if ($families->isNotEmpty())
            <div class="grid gap-4 lg:grid-cols-2">
                @foreach ($families as $familyName => $genera)
                    <article class="glass-card uniform-card p-5" data-card-preview>
                        <div class="uniform-card__body gap-4">
                        <div class="flex flex-wrap items-baseline justify-between gap-2">
                            <h4 class="text-lg font-semibold italic text-emerald-100">{{ $familyName }}</h4>
                            <span class="text-xs text-slate-400">
                                {{ __('ui.categories_families.genera_count', ['count' => $genera->count()]) }}
                                ·
                                {{ __('ui.categories_families.species_count', ['count' => $genera->sum('ular_count')]) }}
                            </span>
                        </div>
                        <ul class="flex flex-wrap gap-2 overflow-hidden">
                            @foreach ($genera->take(5) as $taxon)
                                <li class="rounded-lg border border-white/10 bg-white/5 px-3 py-2 text-sm text-slate-200">
                                    <span class="block max-w-36 truncate italic">{{ $taxon->genus }}</span>
                                    <span class="ml-1 text-xs text-slate-400">
                                        ({{ __('ui.categories_families.species_count', ['count' => $taxon->ular_count]) }})
                                    </span>
                                </li>
                            @endforeach
                            @if ($genera->count() > 5)
                                <li class="self-center text-xs text-slate-400">… +{{ $genera->count() - 5 }}</li>
                            @endif
                        </ul>
                        <button type="button" class="uniform-card__actions text-left text-xs font-semibold text-slate-300 hover:text-white" data-card-details-trigger data-card-details-title="{{ $familyName }}" aria-haspopup="dialog">
                            {{ __('ui.snake.view_details') }}
                        </button>
                        </div>
                        <template data-card-details-template>
                            <dl class="card-details-grid">
                                <div>
                                    <dt>{{ __('ui.categories_families.families') }}</dt>
                                    <dd>{{ $familyName }}</dd>
                                </div>
                                <div>
                                    <dt>{{ __('ui.categories_families.genera_count', ['count' => $genera->count()]) }}</dt>
                                    <dd>{{ $genera->count() }}</dd>
                                </div>
                                <div>
                                    <dt>{{ __('ui.categories_families.species_count', ['count' => $genera->sum('ular_count')]) }}</dt>
                                    <dd>{{ $genera->sum('ular_count') }}</dd>
                                </div>
                            </dl>
                            <div class="mt-4 flex flex-wrap gap-2">
                                @foreach ($genera as $taxon)
                                    <span class="rounded-lg border border-white/10 bg-white/5 px-3 py-2 text-sm text-slate-200">
                                        <span class="italic">{{ $taxon->genus }}</span>
                                        <span class="ml-1 text-xs text-slate-400">
                                            ({{ __('ui.categories_families.species_count', ['count' => $taxon->ular_count]) }})
                                        </span>
                                    </span>
                                @endforeach
                            </div>
                        </template>
                    </article>
                @endforeach
            </div>
        @else
            <div class="glass-panel p-6 text-sm text-slate-300">{{ __('ui.categories_families.empty_families') }}</div>
        @endif
    </section>
</section>
@endsection
