<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('ui.taxonomy.detail_title') }} - {{ __('ui.site.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/dashboard.css', 'resources/css/taxonomy/taksonomi.css', 'resources/js/app.js'])
</head>
<body class="glass-body min-h-screen flex font-['Plus_Jakarta_Sans']">
    @include('layouts.nature-atmosphere')
    @include('layouts.sidebar')
    <main class="relative z-10 flex-1 flex flex-col min-w-0 min-h-screen overflow-y-auto">
        @include('layouts.header')
        <div class="p-6 md:p-8 space-y-6 flex-1">
            <!-- Title & Back Button -->
            <div class="flex items-center gap-4">
                <a href="{{ route('taxonomy.taksonomi.index') }}" class="taksonomi-back">
                    ← {{ __('ui.taxonomy.back') }}
                </a>
                <h2 class="taksonomi-title">{{ __('ui.taxonomy.detail_title') }}</h2>
            </div>
            <!-- Flash Notification -->
            @if(session('success'))
                <div class="taksonomi-flash-success">
                    <span>✅</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="taksonomi-flash-error">
                    <span>❌</span>
                    <span>{{ session('error') }}</span>
                </div>
            @endif
            <!-- Detail Card -->
            <div class="max-w-3xl">
                <div class="taksonomi-card">
                    <div class="taksonomi-detail-grid">
                        <div class="space-y-4">
                            <div class="taksonomi-detail-item">
                                <span class="taksonomi-detail-label">{{ __('ui.taxonomy.kingdom') }}</span>
                                <p class="taksonomi-detail-value">{{ $taksonomi->kerajaan }}</p>
                            </div>
                            <div class="taksonomi-detail-item">
                                <span class="taksonomi-detail-label">{{ __('ui.taxonomy.phylum') }}</span>
                                <p class="taksonomi-detail-value">{{ $taksonomi->filum }}</p>
                            </div>
                            <div class="taksonomi-detail-item">
                                <span class="taksonomi-detail-label">{{ __('ui.taxonomy.class') }}</span>
                                <p class="taksonomi-detail-value">{{ $taksonomi->kelas }}</p>
                            </div>
                            <div class="taksonomi-detail-item">
                                <span class="taksonomi-detail-label">{{ __('ui.taxonomy.order') }}</span>
                                <p class="taksonomi-detail-value">{{ $taksonomi->ordo }}</p>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div class="taksonomi-detail-item">
                                <span class="taksonomi-detail-label">{{ __('ui.taxonomy.suborder') }}</span>
                                <p class="taksonomi-detail-value">{{ $taksonomi->subordo ?? '-' }}</p>
                            </div>
                            <div class="taksonomi-detail-item">
                                <span class="taksonomi-detail-label">{{ __('ui.taxonomy.family') }}</span>
                                <p class="taksonomi-detail-value">
                                    <span class="taksonomi-detail-value-highlight">
                                        {{ $taksonomi->famili }}
                                    </span>
                                </p>
                            </div>
                            <div class="taksonomi-detail-item">
                                <span class="taksonomi-detail-label">{{ __('ui.taxonomy.subfamily') }}</span>
                                <p class="taksonomi-detail-value">{{ $taksonomi->subfamili ?? '-' }}</p>
                            </div>
                            <div class="taksonomi-detail-item">
                                <span class="taksonomi-detail-label">{{ __('ui.taxonomy.genus') }}</span>
                                <p class="taksonomi-detail-value">
                                    <span class="taksonomi-detail-value-highlight">
                                        {{ $taksonomi->genus }}
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>
                    <!-- Data Ular Terkait -->
                    @if($taksonomi->ular && $taksonomi->ular->count() > 0)
                        <div class="taksonomi-divider">
                            <h4 class="text-sm font-semibold text-slate-300 mb-3">🐍 {{ __('ui.taxonomy.related_snakes') }}</h4>
                            <div class="taksonomi-ular-list">
                                @foreach($taksonomi->ular as $ular)
                                    <span class="taksonomi-ular-item">
                                        {{ $ular->nama_umum ?? $ular->nama_ilmiah ?? 'Ular' }}
                                    </span>
                                @endforeach
                            </div>
                            <p class="text-xs text-slate-500 mt-2">
                                {{ __('ui.taxonomy.species_count', ['count' => $taksonomi->ular->count()]) }}
                            </p>
                        </div>
                    @else
                        <div class="taksonomi-divider">
                            <p class="text-sm text-slate-400 text-center">
                                {{ __('ui.taxonomy.no_snakes') }}
                            </p>
                        </div>
                    @endif
                    <!-- Tombol Kembali (tanpa tombol Edit) -->
                    <div class="flex items-center gap-3 mt-6 pt-4 border-t border-slate-800">
                        <a href="{{ route('taxonomy.taksonomi.index') }}" class="btn-primary flex-1 text-center">
                            ← {{ __('ui.taxonomy.back') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @include('layouts.footer')
    </main>
    @include('layouts.modal-logout')
</body>
</html>