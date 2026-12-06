<div>
    <!-- You must be the change you wish to see in the world. - Mahatma Gandhi -->
</div>
@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-4xl rounded-xl border border-gray-200 bg-white p-8 shadow-sm">
    <div class="mb-6 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ __('ui.snake.edit_title') }}</h1>
            <p class="text-sm text-gray-500">{{ $ular->nama_lokal }} · <em>{{ $ular->nama_ilmiah }}</em></p>
        </div>
        <a href="{{ route('management.ular.show', $ular) }}" class="text-sm text-emerald-700 hover:underline">{{ __('ui.snake.detail') }}</a>
    </div>

    <form action="{{ route('management.ular.update', $ular) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <div>
                <label for="nama_lokal" class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.snake.popular_name') }} *</label>
                <input type="text" name="nama_lokal" id="nama_lokal" value="{{ old('nama_lokal', $ular->nama_lokal) }}" required maxlength="100" class="w-full rounded-lg border px-4 py-2 @error('nama_lokal') border-red-500 @enderror">
                @error('nama_lokal') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="nama_ilmiah" class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.snake.scientific_name') }} *</label>
                <input type="text" name="nama_ilmiah" id="nama_ilmiah" value="{{ old('nama_ilmiah', $ular->nama_ilmiah) }}" required maxlength="100" class="w-full rounded-lg border px-4 py-2 @error('nama_ilmiah') border-red-500 @enderror">
                @error('nama_ilmiah') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="nama_inggris" class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.snake.english_name') }}</label>
                <input type="text" name="nama_inggris" id="nama_inggris" value="{{ old('nama_inggris', $ular->nama_inggris) }}" maxlength="100" class="w-full rounded-lg border px-4 py-2">
            </div>
            <div>
                <label for="status_konservasi" class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.snake.conservation_iucn') }}</label>
                <select name="status_konservasi" id="status_konservasi" class="w-full rounded-lg border px-4 py-2">
                    <option value="">-</option>
                    @foreach (['LC', 'NT', 'VU', 'EN', 'CR', 'EW', 'EX'] as $status)
                        <option value="{{ $status }}" @selected(old('status_konservasi', $ular->status_konservasi) === $status)>{{ $status }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="taksonomi_id" class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.snake.taxonomy') }} *</label>
                <select name="taksonomi_id" id="taksonomi_id" required class="w-full rounded-lg border px-4 py-2">
                    @foreach ($taksonomis as $item)
                        <option value="{{ $item->id }}" @selected((int) old('taksonomi_id', $ular->taksonomi_id) === $item->id)>{{ $item->genus }} ({{ $item->famili }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="tingkat_bisa_id" class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.snake.venom_level') }} *</label>
                <select name="tingkat_bisa_id" id="tingkat_bisa_id" required class="w-full rounded-lg border px-4 py-2">
                    @foreach ($tingkatBisas as $item)
                        <option value="{{ $item->id }}" @selected((int) old('tingkat_bisa_id', $ular->tingkat_bisa_id) === $item->id)>{{ __('ui.venom.'.strtolower(str_replace(' ', '_', $item->kategori))) }} - {{ $item->tipe_racun }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <label for="reproduksi_id" class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.snake.reproduction') }} *</label>
                <select name="reproduksi_id" id="reproduksi_id" required class="w-full rounded-lg border px-4 py-2">
                    @foreach ($reproduksis as $item)
                        <option value="{{ $item->id }}" @selected((int) old('reproduksi_id', $ular->reproduksi_id) === $item->id)>{{ $item->tipe_reproduksi }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label for="deskripsi_umum" class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.snake.description') }}</label>
            <textarea name="deskripsi_umum" id="deskripsi_umum" rows="4" class="w-full rounded-lg border px-4 py-2">{{ old('deskripsi_umum', $ular->deskripsi_umum) }}</textarea>
        </div>

        <div class="flex justify-end gap-3 border-t pt-4">
            <a href="{{ route('management.ular.show', $ular) }}" class="rounded-lg border px-5 py-2 text-gray-600 hover:bg-gray-100">{{ __('ui.snake.cancel') }}</a>
            <button type="submit" class="rounded-lg bg-emerald-600 px-5 py-2 font-medium text-white hover:bg-emerald-700">{{ __('ui.snake.update') }}</button>
        </div>
    </form>
</div>
@endsection
