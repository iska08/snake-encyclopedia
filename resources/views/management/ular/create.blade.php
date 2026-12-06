@extends('layouts.app')
@section('content')
<div class="max-w-4xl mx-auto bg-white p-8 rounded-xl shadow-sm border border-gray-200">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">{{ __('ui.snake.create_title') }}</h2>
        <p class="text-sm text-gray-500">{{ __('ui.snake.create_description') }}</p>
    </div>
    <form action="{{ route('management.ular.store') }}" method="POST" class="space-y-6">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Nama Lokal -->
            <div>
                <label for="nama_lokal" class="block text-sm font-medium text-gray-700 mb-1">{{ __('ui.snake.popular_name') }} *</label>
                <input type="text" name="nama_lokal" id="nama_lokal" value="{{ old('nama_lokal') }}" required class="w-full px-4 py-2 border rounded-lg focus:ring-emerald-500 focus:border-emerald-500 @error('nama_lokal') border-red-500 @enderror" placeholder="{{ __('ui.snake.local_name') }} (e.g. Javan Spitting Cobra)">
                @error('nama_lokal') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
            </div>
            <!-- Nama Ilmiah -->
            <div>
                <label for="nama_ilmiah" class="block text-sm font-medium text-gray-700 mb-1">{{ __('ui.snake.scientific_name') }} (Latin) *</label>
                <input type="text" name="nama_ilmiah" id="nama_ilmiah" value="{{ old('nama_ilmiah') }}" required class="w-full px-4 py-2 border rounded-lg focus:ring-emerald-500 focus:border-emerald-500 @error('nama_ilmiah') border-red-500 @enderror" placeholder="e.g. Naja sputatrix">
                @error('nama_ilmiah') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
            </div>
            <!-- Nama Inggris -->
            <div>
                <label for="nama_inggris" class="block text-sm font-medium text-gray-700 mb-1">{{ __('ui.snake.english_name') }}</label>
                <input type="text" name="nama_inggris" id="nama_inggris" value="{{ old('nama_inggris') }}" class="w-full px-4 py-2 border rounded-lg focus:ring-emerald-500 focus:border-emerald-500" placeholder="e.g. Javan Spitting Cobra">
            </div>
            <!-- Status Konservasi -->
            <div>
                <label for="status_konservasi" class="block text-sm font-medium text-gray-700 mb-1">{{ __('ui.snake.conservation_iucn') }} *</label>
                <select name="status_konservasi" id="status_konservasi" required class="w-full px-4 py-2 border rounded-lg focus:ring-emerald-500 focus:border-emerald-500">
                    <option value="LC">Least Concern (LC)</option>
                    <option value="NT">Near Threatened (NT)</option>
                    <option value="VU">Vulnerable (VU)</option>
                    <option value="EN">Endangered (EN)</option>
                    <option value="CR">Critically Endangered (CR)</option>
                </select>
            </div>
            <!-- Dropdown Taksonomi -->
            <div>
                <label for="taksonomi_id" class="block text-sm font-medium text-gray-700 mb-1">{{ __('ui.snake.taxonomy') }} *</label>
                <select name="taksonomi_id" id="taksonomi_id" required class="w-full px-4 py-2 border rounded-lg focus:ring-emerald-500 focus:border-emerald-500">
                    <option value="">{{ __('ui.snake.choose_taxonomy') }}</option>
                    @foreach($taksonomis as $item)
                        <option value="{{ $item->id }}">{{ $item->genus }} ({{ $item->famili }})</option>
                    @endforeach
                </select>
            </div>
            <!-- Dropdown Tingkat Bisa -->
            <div>
                <label for="tingkat_bisa_id" class="block text-sm font-medium text-gray-700 mb-1">{{ __('ui.snake.venom_level') }} *</label>
                <select name="tingkat_bisa_id" id="tingkat_bisa_id" required class="w-full px-4 py-2 border rounded-lg focus:ring-emerald-500 focus:border-emerald-500">
                    <option value="">{{ __('ui.snake.choose_venom') }}</option>
                    @foreach($tingkatBisas as $item)
                        <option value="{{ $item->id }}">{{ $item->kategori }} - {{ $item->tipe_racun }}</option>
                    @endforeach
                </select>
            </div>
            <!-- Dropdown Reproduksi -->
            <div class="md:col-span-2">
                <label for="reproduksi_id" class="block text-sm font-medium text-gray-700 mb-1">{{ __('ui.snake.reproduction') }} *</label>
                <select name="reproduksi_id" id="reproduksi_id" required class="w-full px-4 py-2 border rounded-lg focus:ring-emerald-500 focus:border-emerald-500">
                    <option value="">{{ __('ui.snake.choose_reproduction') }}</option>
                    @foreach($reproduksis as $item)
                        <option value="{{ $item->id }}">{{ $item->tipe_reproduksi }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <!-- Deskripsi -->
        <div>
            <label for="deskripsi_umum" class="block text-sm font-medium text-gray-700 mb-1">{{ __('ui.snake.description') }}</label>
            <textarea name="deskripsi_umum" id="deskripsi_umum" rows="4" class="w-full px-4 py-2 border rounded-lg focus:ring-emerald-500 focus:border-emerald-500" placeholder="{{ __('ui.snake.description_placeholder') }}"></textarea>
        </div>
        <!-- Tombol Aksi -->
        <div class="flex justify-end gap-3 pt-4 border-t">
            <a href="{{ route('management.ular.index') }}" class="px-5 py-2 border rounded-lg text-gray-600 hover:bg-gray-100">{{ __('ui.snake.cancel') }}</a>
            <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-medium rounded-lg shadow-sm">
                {{ __('ui.snake.save') }}
            </button>
        </div>
    </form>
</div>
@endsection