@extends('layouts.admin')
@section('page_title', __('ui.first_aid_page.title'))

@section('content')
<section class="space-y-6">
    <header>
        <p class="text-sm font-semibold uppercase tracking-[0.16em] text-emerald-300">{{ __('ui.dashboard.panel') }}</p>
        <h2 class="mt-2 text-2xl font-bold text-white">{{ __('ui.first_aid_page.title') }}</h2>
        <p class="mt-2 max-w-2xl text-sm text-slate-300">{{ __('ui.first_aid_page.description') }}</p>
    </header>

    <div class="rounded-2xl border border-red-200/20 bg-red-400/10 p-5 text-sm leading-6 text-red-100">
        <p class="font-semibold">{{ __('ui.first_aid_page.emergency') }}</p>
        <p class="mt-2 text-red-100/80">{{ __('ui.first_aid_page.draft_notice') }}</p>
    </div>

    @if ($draftCount > 0)
        <div class="glass-panel p-5 text-sm leading-6 text-slate-200">
            {{ __('ui.first_aid_page.draft_count', ['count' => $draftCount]) }}
        </div>
    @else
        <div class="glass-panel p-8 text-center text-sm text-slate-300">{{ __('ui.first_aid_page.empty') }}</div>
    @endif

    <a href="https://www.who.int/news-room/fact-sheets/detail/snakebite-envenoming" target="_blank" rel="noopener noreferrer" class="inline-flex text-sm font-medium text-emerald-200 hover:text-emerald-100 hover:underline">
        {{ __('ui.first_aid_page.source') }}
        <span class="ml-2" aria-hidden="true">↗</span>
    </a>
</section>
@endsection
