<div>
    <!-- Nothing worth having comes easy. - Theodore Roosevelt -->
</div>
<p class="rounded-lg border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-900">
    {{ __('ui.snake.translation_instruction') }}
</p>

<div class="grid grid-cols-1 gap-6 md:grid-cols-2">
    <div>
        <label for="nama_lokal" class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.snake.popular_name') }} ({{ __('ui.snake.indonesian_text') }}) *</label>
        <input type="text" name="nama_lokal" id="nama_lokal" value="{{ old('nama_lokal', $ular?->nama_lokal) }}" required maxlength="100" class="w-full rounded-lg border px-4 py-2 @error('nama_lokal') border-red-500 @enderror">
        @error('nama_lokal') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="nama_inggris" class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.snake.english_name') }}</label>
        <input type="text" name="nama_inggris" id="nama_inggris" value="{{ old('nama_inggris', $ular?->nama_inggris) }}" maxlength="100" class="w-full rounded-lg border px-4 py-2 @error('nama_inggris') border-red-500 @enderror">
        @error('nama_inggris') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="nama_ilmiah" class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.snake.scientific_name') }} (Latin) *</label>
        <input type="text" name="nama_ilmiah" id="nama_ilmiah" value="{{ old('nama_ilmiah', $ular?->nama_ilmiah) }}" required maxlength="100" class="w-full rounded-lg border px-4 py-2 @error('nama_ilmiah') border-red-500 @enderror">
        @error('nama_ilmiah') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="status_konservasi" class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.snake.conservation_iucn') }}</label>
        <select name="status_konservasi" id="status_konservasi" class="w-full rounded-lg border px-4 py-2">
            <option value="">-</option>
            @foreach (['LC', 'NT', 'VU', 'EN', 'CR', 'EW', 'EX'] as $status)
                <option value="{{ $status }}" @selected(old('status_konservasi', $ular?->status_konservasi) === $status)>{{ $status }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="taksonomi_id" class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.snake.taxonomy') }} *</label>
        <select name="taksonomi_id" id="taksonomi_id" required class="w-full rounded-lg border px-4 py-2 @error('taksonomi_id') border-red-500 @enderror">
            <option value="">{{ __('ui.snake.choose_taxonomy') }}</option>
            @foreach ($taksonomis as $item)
                <option value="{{ $item->id }}" @selected((int) old('taksonomi_id', $ular?->taksonomi_id) === $item->id)>{{ $item->genus }} ({{ $item->famili }})</option>
            @endforeach
        </select>
        @error('taksonomi_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="tingkat_bisa_id" class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.snake.venom_level') }} *</label>
        <select name="tingkat_bisa_id" id="tingkat_bisa_id" required class="w-full rounded-lg border px-4 py-2 @error('tingkat_bisa_id') border-red-500 @enderror">
            <option value="">{{ __('ui.snake.choose_venom') }}</option>
            @foreach ($tingkatBisas as $item)
                <option value="{{ $item->id }}" @selected((int) old('tingkat_bisa_id', $ular?->tingkat_bisa_id) === $item->id)>{{ __('ui.venom.'.strtolower(str_replace(' ', '_', $item->kategori))) }} - {{ __('ui.venom_type_values.'.$item->tipe_racun) }}</option>
            @endforeach
        </select>
        @error('tingkat_bisa_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>
    <div class="md:col-span-2">
        <label for="reproduksi_id" class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.snake.reproduction') }} *</label>
        <select name="reproduksi_id" id="reproduksi_id" required class="w-full rounded-lg border px-4 py-2 @error('reproduksi_id') border-red-500 @enderror">
            <option value="">{{ __('ui.snake.choose_reproduction') }}</option>
            @foreach ($reproduksis as $item)
                <option value="{{ $item->id }}" @selected((int) old('reproduksi_id', $ular?->reproduksi_id) === $item->id)>{{ $item->tipe_reproduksi }}</option>
            @endforeach
        </select>
        @error('reproduksi_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>
</div>

<div class="grid gap-6 md:grid-cols-2">
    <div>
        <label for="deskripsi_umum" class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.snake.description') }} ({{ __('ui.snake.indonesian_text') }})</label>
        <textarea name="deskripsi_umum" id="deskripsi_umum" rows="5" class="w-full rounded-lg border px-4 py-2 @error('deskripsi_umum') border-red-500 @enderror">{{ old('deskripsi_umum', $ular?->deskripsi_umum) }}</textarea>
        @error('deskripsi_umum') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="deskripsi_umum_en" class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.snake.description') }} ({{ __('ui.snake.english_text') }})</label>
        <textarea name="deskripsi_umum_en" id="deskripsi_umum_en" rows="5" class="w-full rounded-lg border px-4 py-2 @error('deskripsi_umum_en') border-red-500 @enderror">{{ old('deskripsi_umum_en', $ular?->deskripsi_umum_en) }}</textarea>
        @error('deskripsi_umum_en') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>
</div>

<section class="space-y-4 border-t pt-6">
    <div>
        <h2 class="text-lg font-semibold text-gray-900">{{ __('ui.snake.physical_traits') }}</h2>
        <p class="text-sm text-gray-500">{{ __('ui.snake.translation_instruction') }}</p>
    </div>
    <div class="grid gap-5 md:grid-cols-2">
        <div>
            <label for="panjang_rata_rata_cm" class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.snake.average_length') }}</label>
            <input type="number" step="0.01" min="0" max="999.99" name="ciri_fisik[panjang_rata_rata_cm]" id="panjang_rata_rata_cm" value="{{ old('ciri_fisik.panjang_rata_rata_cm', $ular?->ciriFisik?->panjang_rata_rata_cm) }}" class="w-full rounded-lg border px-4 py-2">
            @error('ciri_fisik.panjang_rata_rata_cm') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="panjang_maksimum_cm" class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.snake.maximum_length') }}</label>
            <input type="number" step="0.01" min="0" max="999.99" name="ciri_fisik[panjang_maksimum_cm]" id="panjang_maksimum_cm" value="{{ old('ciri_fisik.panjang_maksimum_cm', $ular?->ciriFisik?->panjang_maksimum_cm) }}" class="w-full rounded-lg border px-4 py-2">
            @error('ciri_fisik.panjang_maksimum_cm') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="warna_dominan" class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.snake.dominant_color') }} ({{ __('ui.snake.indonesian_text') }})</label>
            <input type="text" name="ciri_fisik[warna_dominan]" id="warna_dominan" value="{{ old('ciri_fisik.warna_dominan', $ular?->ciriFisik?->warna_dominan) }}" maxlength="100" class="w-full rounded-lg border px-4 py-2 @error('ciri_fisik.warna_dominan') border-red-500 @enderror">
            @error('ciri_fisik.warna_dominan') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="warna_dominan_en" class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.snake.dominant_color') }} ({{ __('ui.snake.english_text') }})</label>
            <input type="text" name="ciri_fisik[warna_dominan_en]" id="warna_dominan_en" value="{{ old('ciri_fisik.warna_dominan_en', $ular?->ciriFisik?->warna_dominan_en) }}" maxlength="100" class="w-full rounded-lg border px-4 py-2 @error('ciri_fisik.warna_dominan_en') border-red-500 @enderror">
            @error('ciri_fisik.warna_dominan_en') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="pola_tubuh" class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.snake.body_pattern') }} ({{ __('ui.snake.indonesian_text') }})</label>
            <input type="text" name="ciri_fisik[pola_tubuh]" id="pola_tubuh" value="{{ old('ciri_fisik.pola_tubuh', $ular?->ciriFisik?->pola_tubuh) }}" maxlength="100" class="w-full rounded-lg border px-4 py-2 @error('ciri_fisik.pola_tubuh') border-red-500 @enderror">
            @error('ciri_fisik.pola_tubuh') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="pola_tubuh_en" class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.snake.body_pattern') }} ({{ __('ui.snake.english_text') }})</label>
            <input type="text" name="ciri_fisik[pola_tubuh_en]" id="pola_tubuh_en" value="{{ old('ciri_fisik.pola_tubuh_en', $ular?->ciriFisik?->pola_tubuh_en) }}" maxlength="100" class="w-full rounded-lg border px-4 py-2 @error('ciri_fisik.pola_tubuh_en') border-red-500 @enderror">
            @error('ciri_fisik.pola_tubuh_en') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="bentuk_kepala" class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.snake.head_shape') }} ({{ __('ui.snake.indonesian_text') }})</label>
            <input type="text" name="ciri_fisik[bentuk_kepala]" id="bentuk_kepala" value="{{ old('ciri_fisik.bentuk_kepala', $ular?->ciriFisik?->bentuk_kepala) }}" maxlength="50" class="w-full rounded-lg border px-4 py-2 @error('ciri_fisik.bentuk_kepala') border-red-500 @enderror">
            @error('ciri_fisik.bentuk_kepala') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="bentuk_kepala_en" class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.snake.head_shape') }} ({{ __('ui.snake.english_text') }})</label>
            <input type="text" name="ciri_fisik[bentuk_kepala_en]" id="bentuk_kepala_en" value="{{ old('ciri_fisik.bentuk_kepala_en', $ular?->ciriFisik?->bentuk_kepala_en) }}" maxlength="50" class="w-full rounded-lg border px-4 py-2 @error('ciri_fisik.bentuk_kepala_en') border-red-500 @enderror">
            @error('ciri_fisik.bentuk_kepala_en') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="bentuk_pupil" class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.snake.pupil_shape') }}</label>
            <select name="ciri_fisik[bentuk_pupil]" id="bentuk_pupil" class="w-full rounded-lg border px-4 py-2">
                <option value="">-</option>
                @foreach (['Bulat', 'Vertikal', 'Horizontal'] as $shape)
                    <option value="{{ $shape }}" @selected(old('ciri_fisik.bentuk_pupil', $ular?->ciriFisik?->bentuk_pupil) === $shape)>{{ __('ui.pupil_shape_values.'.$shape) }}</option>
                @endforeach
            </select>
            @error('ciri_fisik.bentuk_pupil') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div class="md:col-span-2">
            <label for="ciri_khas_lain" class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.snake.distinctive_features') }} ({{ __('ui.snake.indonesian_text') }})</label>
            <textarea name="ciri_fisik[ciri_khas_lain]" id="ciri_khas_lain" rows="3" class="w-full rounded-lg border px-4 py-2 @error('ciri_fisik.ciri_khas_lain') border-red-500 @enderror">{{ old('ciri_fisik.ciri_khas_lain', $ular?->ciriFisik?->ciri_khas_lain) }}</textarea>
            @error('ciri_fisik.ciri_khas_lain') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div class="md:col-span-2">
            <label for="ciri_khas_lain_en" class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.snake.distinctive_features') }} ({{ __('ui.snake.english_text') }})</label>
            <textarea name="ciri_fisik[ciri_khas_lain_en]" id="ciri_khas_lain_en" rows="3" class="w-full rounded-lg border px-4 py-2 @error('ciri_fisik.ciri_khas_lain_en') border-red-500 @enderror">{{ old('ciri_fisik.ciri_khas_lain_en', $ular?->ciriFisik?->ciri_khas_lain_en) }}</textarea>
            @error('ciri_fisik.ciri_khas_lain_en') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
    </div>
</section>

@if (($includeGallery ?? true) && $ular?->galeris?->isNotEmpty())
    <section class="space-y-4 border-t pt-6">
        <div>
            <h2 class="text-lg font-semibold text-gray-900">{{ __('ui.snake.gallery') }}</h2>
            <p class="text-sm text-gray-500">{{ __('ui.snake.translation_instruction') }}</p>
        </div>
        <div class="space-y-5">
            @foreach ($ular->galeris as $index => $image)
                <div class="grid gap-5 rounded-lg border p-4 md:grid-cols-2">
                    <div class="md:col-span-2">
                        <img src="{{ asset($image->url_gambar) }}" alt="{{ $ular->display_name }}" class="h-40 w-full rounded-lg object-cover md:max-w-sm">
                        <input type="hidden" name="galeris[{{ $index }}][id]" value="{{ $image->getKey() }}">
                    </div>
                    <div>
                        <label for="gallery-caption-{{ $index }}" class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.snake.caption') }} ({{ __('ui.snake.indonesian_text') }})</label>
                        <textarea name="galeris[{{ $index }}][caption]" id="gallery-caption-{{ $index }}" rows="2" maxlength="255" class="w-full rounded-lg border px-4 py-2 @error("galeris.$index.caption") border-red-500 @enderror">{{ old("galeris.$index.caption", $image->caption) }}</textarea>
                        @error("galeris.$index.caption") <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="gallery-caption-en-{{ $index }}" class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.snake.caption') }} ({{ __('ui.snake.english_text') }})</label>
                        <textarea name="galeris[{{ $index }}][caption_en]" id="gallery-caption-en-{{ $index }}" rows="2" maxlength="255" class="w-full rounded-lg border px-4 py-2 @error("galeris.$index.caption_en") border-red-500 @enderror">{{ old("galeris.$index.caption_en", $image->caption_en) }}</textarea>
                        @error("galeris.$index.caption_en") <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endif

<section class="space-y-4 border-t pt-6">
    <div>
        <h2 class="text-lg font-semibold text-gray-900">{{ __('ui.snake.habitat') }}</h2>
        <p class="text-sm text-gray-500">{{ __('ui.snake.translation_instruction') }}</p>
    </div>
    <div class="grid gap-5 md:grid-cols-2">
        <div>
            <label for="tipe_habitat" class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.snake.habitat_type') }} ({{ __('ui.snake.indonesian_text') }})</label>
            <input type="text" name="habitat[tipe_habitat]" id="tipe_habitat" value="{{ old('habitat.tipe_habitat', $ular?->habitat?->tipe_habitat) }}" maxlength="150" class="w-full rounded-lg border px-4 py-2 @error('habitat.tipe_habitat') border-red-500 @enderror">
            @error('habitat.tipe_habitat') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="tipe_habitat_en" class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.snake.habitat_type') }} ({{ __('ui.snake.english_text') }})</label>
            <input type="text" name="habitat[tipe_habitat_en]" id="tipe_habitat_en" value="{{ old('habitat.tipe_habitat_en', $ular?->habitat?->tipe_habitat_en) }}" maxlength="150" class="w-full rounded-lg border px-4 py-2 @error('habitat.tipe_habitat_en') border-red-500 @enderror">
            @error('habitat.tipe_habitat_en') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="ketinggian_mdpl" class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.snake.elevation') }} ({{ __('ui.snake.indonesian_text') }})</label>
            <input type="text" name="habitat[ketinggian_mdpl]" id="ketinggian_mdpl" value="{{ old('habitat.ketinggian_mdpl', $ular?->habitat?->ketinggian_mdpl) }}" maxlength="50" class="w-full rounded-lg border px-4 py-2 @error('habitat.ketinggian_mdpl') border-red-500 @enderror">
            @error('habitat.ketinggian_mdpl') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="ketinggian_mdpl_en" class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.snake.elevation') }} ({{ __('ui.snake.english_text') }})</label>
            <input type="text" name="habitat[ketinggian_mdpl_en]" id="ketinggian_mdpl_en" value="{{ old('habitat.ketinggian_mdpl_en', $ular?->habitat?->ketinggian_mdpl_en) }}" maxlength="50" class="w-full rounded-lg border px-4 py-2 @error('habitat.ketinggian_mdpl_en') border-red-500 @enderror">
            @error('habitat.ketinggian_mdpl_en') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="aktivitas" class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.snake.activity') }}</label>
            <select name="habitat[aktivitas]" id="aktivitas" class="w-full rounded-lg border px-4 py-2">
                <option value="">-</option>
                @foreach (['Diurnal', 'Nokturnal', 'Krepuskular'] as $activity)
                    <option value="{{ $activity }}" @selected(old('habitat.aktivitas', $ular?->habitat?->aktivitas) === $activity)>{{ __('ui.activity_values.'.$activity) }}</option>
                @endforeach
            </select>
            @error('habitat.aktivitas') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="makanan_utama" class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.snake.primary_diet') }} ({{ __('ui.snake.indonesian_text') }})</label>
            <textarea name="habitat[makanan_utama]" id="makanan_utama" rows="3" class="w-full rounded-lg border px-4 py-2 @error('habitat.makanan_utama') border-red-500 @enderror">{{ old('habitat.makanan_utama', $ular?->habitat?->makanan_utama) }}</textarea>
            @error('habitat.makanan_utama') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="makanan_utama_en" class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.snake.primary_diet') }} ({{ __('ui.snake.english_text') }})</label>
            <textarea name="habitat[makanan_utama_en]" id="makanan_utama_en" rows="3" class="w-full rounded-lg border px-4 py-2 @error('habitat.makanan_utama_en') border-red-500 @enderror">{{ old('habitat.makanan_utama_en', $ular?->habitat?->makanan_utama_en) }}</textarea>
            @error('habitat.makanan_utama_en') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div class="md:col-span-2">
            <label for="wilayah_penyebaran" class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.snake.distribution') }} ({{ __('ui.snake.indonesian_text') }})</label>
            <textarea name="habitat[wilayah_penyebaran]" id="wilayah_penyebaran" rows="4" class="w-full rounded-lg border px-4 py-2 @error('habitat.wilayah_penyebaran') border-red-500 @enderror">{{ old('habitat.wilayah_penyebaran', $ular?->habitat?->wilayah_penyebaran) }}</textarea>
            @error('habitat.wilayah_penyebaran') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div class="md:col-span-2">
            <label for="wilayah_penyebaran_en" class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.snake.distribution') }} ({{ __('ui.snake.english_text') }})</label>
            <textarea name="habitat[wilayah_penyebaran_en]" id="wilayah_penyebaran_en" rows="4" class="w-full rounded-lg border px-4 py-2 @error('habitat.wilayah_penyebaran_en') border-red-500 @enderror">{{ old('habitat.wilayah_penyebaran_en', $ular?->habitat?->wilayah_penyebaran_en) }}</textarea>
            @error('habitat.wilayah_penyebaran_en') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
    </div>
</section>
