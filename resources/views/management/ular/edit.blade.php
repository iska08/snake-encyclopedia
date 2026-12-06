@extends('layouts.admin')
@section('page_title', __('ui.snake.edit_title'))

@section('content')
<section class="glass-panel snake-form-page mx-auto max-w-5xl p-6 md:p-8">
    <div class="mb-6 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-bold text-white">{{ __('ui.snake.edit_title') }}</h1>
            <p class="text-sm text-slate-400">{{ $ular->display_name }} · <em>{{ $ular->nama_ilmiah }}</em></p>
        </div>
        <a href="{{ route('management.ular.show', $ular) }}" class="text-sm text-emerald-300 hover:underline">{{ __('ui.snake.detail') }}</a>
    </div>

    <form action="{{ route('management.ular.update', $ular) }}" method="POST" class="snake-form space-y-6">
        @csrf
        @method('PUT')
        @include('management.ular.partials.fields', ['ular' => $ular])

        <div class="flex flex-col-reverse justify-end gap-3 border-t border-white/10 pt-4 sm:flex-row">
            <a href="{{ route('management.ular.show', $ular) }}" class="btn-secondary">{{ __('ui.snake.cancel') }}</a>
            <button type="submit" class="btn-primary">{{ __('ui.snake.update') }}</button>
        </div>
    </form>
</section>
@endsection
