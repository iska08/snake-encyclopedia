<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Taksonomi - Snake Encyclopedia</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/dashboard.css', 'resources/css/taxonomy/taksonomi.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex font-['Plus_Jakarta_Sans']">
    @include('layouts.sidebar')
    <main class="flex-1 flex flex-col min-w-0 min-h-screen overflow-y-auto">
        @include('layouts.header')
        <div class="p-6 md:p-8 space-y-6 flex-1">
            <!-- Title & Back Button -->
            <div class="flex items-center gap-4">
                <a href="{{ route('taxonomy.taksonomi.index') }}" class="taksonomi-back">
                    ← Kembali ke Daftar Taksonomi
                </a>
                <h2 class="taksonomi-title">Detail Taksonomi</h2>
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
                                <span class="taksonomi-detail-label">Kerajaan</span>
                                <p class="taksonomi-detail-value">{{ $taksonomi->kerajaan }}</p>
                            </div>
                            <div class="taksonomi-detail-item">
                                <span class="taksonomi-detail-label">Filum</span>
                                <p class="taksonomi-detail-value">{{ $taksonomi->filum }}</p>
                            </div>
                            <div class="taksonomi-detail-item">
                                <span class="taksonomi-detail-label">Kelas</span>
                                <p class="taksonomi-detail-value">{{ $taksonomi->kelas }}</p>
                            </div>
                            <div class="taksonomi-detail-item">
                                <span class="taksonomi-detail-label">Ordo</span>
                                <p class="taksonomi-detail-value">{{ $taksonomi->ordo }}</p>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div class="taksonomi-detail-item">
                                <span class="taksonomi-detail-label">Subordo</span>
                                <p class="taksonomi-detail-value">{{ $taksonomi->subordo ?? '-' }}</p>
                            </div>
                            <div class="taksonomi-detail-item">
                                <span class="taksonomi-detail-label">Famili</span>
                                <p class="taksonomi-detail-value">
                                    <span class="taksonomi-detail-value-highlight">
                                        {{ $taksonomi->famili }}
                                    </span>
                                </p>
                            </div>
                            <div class="taksonomi-detail-item">
                                <span class="taksonomi-detail-label">Subfamili</span>
                                <p class="taksonomi-detail-value">{{ $taksonomi->subfamili ?? '-' }}</p>
                            </div>
                            <div class="taksonomi-detail-item">
                                <span class="taksonomi-detail-label">Genus</span>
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
                            <h4 class="text-sm font-semibold text-slate-300 mb-3">🐍 Ular dengan Taksonomi Ini</h4>
                            <div class="taksonomi-ular-list">
                                @foreach($taksonomi->ular as $ular)
                                    <span class="taksonomi-ular-item">
                                        {{ $ular->nama_umum ?? $ular->nama_ilmiah ?? 'Ular' }}
                                    </span>
                                @endforeach
                            </div>
                            <p class="text-xs text-slate-500 mt-2">
                                Total: {{ $taksonomi->ular->count() }} spesies ular
                            </p>
                        </div>
                    @else
                        <div class="taksonomi-divider">
                            <p class="text-sm text-slate-400 text-center">
                                Belum ada data ular yang menggunakan taksonomi ini.
                            </p>
                        </div>
                    @endif
                    <!-- Tombol Kembali (tanpa tombol Edit) -->
                    <div class="flex items-center gap-3 mt-6 pt-4 border-t border-slate-800">
                        <a href="{{ route('taxonomy.taksonomi.index') }}" class="btn-primary flex-1 text-center">
                            ← Kembali ke Daftar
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