@extends('layouts.admin')
@section('page_title', __('ui.snake.edit_title'))

@section('content')
<div class="mx-auto max-w-5xl rounded-xl border border-gray-200 bg-white p-8 shadow-sm">
    <div class="mb-6 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ __('ui.snake.edit_title') }}</h1>
            <p class="text-sm text-gray-500">{{ $ular->display_name }} · <em>{{ $ular->nama_ilmiah }}</em></p>
        </div>
        <a href="{{ route('management.ular.show', $ular) }}" class="text-sm text-emerald-700 hover:underline">{{ __('ui.snake.detail') }}</a>
    </div>

    <form action="{{ route('management.ular.update', $ular) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')
        @include('management.ular.partials.fields', ['ular' => $ular])

        <div class="flex justify-end gap-3 border-t pt-4">
            <a href="{{ route('management.ular.show', $ular) }}" class="rounded-lg border px-5 py-2 text-gray-600 hover:bg-gray-100">{{ __('ui.snake.cancel') }}</a>
            <button type="submit" class="rounded-lg bg-emerald-600 px-5 py-2 font-medium text-white hover:bg-emerald-700">{{ __('ui.snake.update') }}</button>
        </div>
    </form>
</div>
@endsection
