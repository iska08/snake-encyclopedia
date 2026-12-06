<dl class="card-details-grid">
    <div>
        <dt>{{ __('ui.snake.local_name') }}</dt>
        <dd>{{ $ular->nama_lokal ?: __('ui.snake.not_recorded') }}</dd>
    </div>
    <div>
        <dt>{{ __('ui.snake.english_name') }}</dt>
        <dd>{{ $ular->nama_inggris ?: __('ui.snake.not_recorded') }}</dd>
    </div>
    <div>
        <dt>{{ __('ui.snake.scientific_name') }}</dt>
        <dd><em>{{ $ular->nama_ilmiah }}</em></dd>
    </div>
    <div>
        <dt>{{ __('ui.snake.conservation') }}</dt>
        <dd>{{ $ular->status_konservasi ?: __('ui.snake.not_recorded') }}</dd>
    </div>
    <div>
        <dt>{{ __('ui.snake.venom_level') }}</dt>
        <dd>
            {{ $ular->tingkatBisa?->kategori ? __('ui.venom.'.strtolower(str_replace(' ', '_', $ular->tingkatBisa->kategori))) : __('ui.snake.not_recorded') }}
            ·
            {{ $ular->tingkatBisa?->tipe_racun ? __('ui.venom_type_values.'.$ular->tingkatBisa->tipe_racun) : __('ui.snake.not_recorded') }}
        </dd>
    </div>
    <div>
        <dt>{{ __('ui.snake.taxonomy') }}</dt>
        <dd>
            {{ $ular->taksonomi?->genus ?: __('ui.snake.not_recorded') }}
            @if ($ular->taksonomi?->famili)
                <span>({{ $ular->taksonomi->famili }})</span>
            @endif
        </dd>
    </div>
    <div>
        <dt>{{ __('ui.snake.reproduction_type') }}</dt>
        <dd>{{ $ular->caraBerkembangBiak?->tipe_reproduksi ?: __('ui.snake.not_recorded') }}</dd>
    </div>
    @if ($ular->localizedContent('deskripsi_umum'))
        <div class="card-details-grid__wide">
            <dt>{{ __('ui.snake.description') }}</dt>
            <dd class="whitespace-pre-line">{{ $ular->localizedContent('deskripsi_umum') }}</dd>
        </div>
    @endif
    @if ($ular->ciriFisik)
        <div>
            <dt>{{ __('ui.snake.average_length') }}</dt>
            <dd>{{ $ular->ciriFisik->panjang_rata_rata_cm ?? __('ui.snake.not_recorded') }}</dd>
        </div>
        <div>
            <dt>{{ __('ui.snake.maximum_length') }}</dt>
            <dd>{{ $ular->ciriFisik->panjang_maksimum_cm ?? __('ui.snake.not_recorded') }}</dd>
        </div>
        <div>
            <dt>{{ __('ui.snake.dominant_color') }}</dt>
            <dd>{{ $ular->ciriFisik->localizedContent('warna_dominan') ?: __('ui.snake.not_recorded') }}</dd>
        </div>
        <div>
            <dt>{{ __('ui.snake.body_pattern') }}</dt>
            <dd>{{ $ular->ciriFisik->localizedContent('pola_tubuh') ?: __('ui.snake.not_recorded') }}</dd>
        </div>
        <div>
            <dt>{{ __('ui.snake.head_shape') }}</dt>
            <dd>{{ $ular->ciriFisik->localizedContent('bentuk_kepala') ?: __('ui.snake.not_recorded') }}</dd>
        </div>
        <div>
            <dt>{{ __('ui.snake.pupil_shape') }}</dt>
            <dd>
                {{ $ular->ciriFisik->bentuk_pupil ? __('ui.pupil_shape_values.'.$ular->ciriFisik->bentuk_pupil) : __('ui.snake.not_recorded') }}
            </dd>
        </div>
        @if ($ular->ciriFisik->localizedContent('ciri_khas_lain'))
            <div class="card-details-grid__wide">
                <dt>{{ __('ui.snake.distinctive_features') }}</dt>
                <dd class="whitespace-pre-line">{{ $ular->ciriFisik->localizedContent('ciri_khas_lain') }}</dd>
            </div>
        @endif
    @endif
    @if ($ular->habitat)
        <div>
            <dt>{{ __('ui.snake.habitat_type') }}</dt>
            <dd>{{ $ular->habitat->localizedContent('tipe_habitat') ?: __('ui.snake.not_recorded') }}</dd>
        </div>
        <div>
            <dt>{{ __('ui.snake.elevation') }}</dt>
            <dd>{{ $ular->habitat->localizedContent('ketinggian_mdpl') ?: __('ui.snake.not_recorded') }}</dd>
        </div>
        <div>
            <dt>{{ __('ui.snake.activity') }}</dt>
            <dd>
                {{ $ular->habitat->aktivitas ? __('ui.activity_values.'.$ular->habitat->aktivitas) : __('ui.snake.not_recorded') }}
            </dd>
        </div>
        <div>
            <dt>{{ __('ui.snake.primary_diet') }}</dt>
            <dd class="whitespace-pre-line">{{ $ular->habitat->localizedContent('makanan_utama') ?: __('ui.snake.not_recorded') }}</dd>
        </div>
        <div class="card-details-grid__wide">
            <dt>{{ __('ui.snake.distribution') }}</dt>
            <dd class="whitespace-pre-line">{{ $ular->habitat->localizedContent('wilayah_penyebaran') ?: __('ui.snake.not_recorded') }}</dd>
        </div>
    @endif
</dl>

@if ($ular->galeris->isNotEmpty())
    <section class="mt-6">
        <h3 class="mb-3 text-sm font-semibold text-emerald-100">{{ __('ui.snake.gallery') }}</h3>
        <div class="grid gap-3 sm:grid-cols-2">
            @foreach ($ular->galeris as $image)
                <figure class="overflow-hidden rounded-xl border border-white/10 bg-black/20">
                    <img src="{{ asset($image->url_gambar) }}" alt="{{ $ular->display_name }}" class="h-40 w-full object-cover">
                    @if ($image->localizedContent('caption'))
                        <figcaption class="p-3 text-sm text-slate-300">{{ $image->localizedContent('caption') }}</figcaption>
                    @endif
                </figure>
            @endforeach
        </div>
    </section>
@endif
