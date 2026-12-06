@extends('layouts.admin')
@section('page_title', __('ui.snake.create_title'))

@section('content')
<section class="glass-panel snake-form-page mx-auto max-w-5xl p-6 md:p-8">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-white">{{ __('ui.snake.create_title') }}</h1>
        <p class="text-sm text-slate-400">{{ __('ui.snake.create_description') }}</p>
    </div>

    <form action="{{ route('management.ular.store') }}" method="POST" class="snake-form space-y-6">
        @csrf
        @include('management.ular.partials.fields', ['ular' => null])

        <div class="flex flex-col-reverse justify-end gap-3 border-t border-white/10 pt-4 sm:flex-row">
            <a href="{{ route('management.ular.index') }}" class="btn-secondary">{{ __('ui.snake.cancel') }}</a>
            <button type="submit" class="btn-primary">{{ __('ui.snake.save') }}</button>
        </div>
    </form>
</section>
@endsection
