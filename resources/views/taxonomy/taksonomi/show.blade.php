<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Taksonomi - Snake Encyclopedia</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/dashboard.css', 'resources/css/pages/taksonomi.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex font-['Plus_Jakarta_Sans']">
    @include('layouts.sidebar')
    <main class="flex-1 flex flex-col min-w-0 min-h-screen overflow-y-auto">
        @include('layouts.header')
        <div class="p-6 md:p-8 space-y-6 flex-1">
            <!-- Title & Back Button -->
            <div class="flex items-center gap-4">
                <a href="{{ route('taxonomy.taksonomi.index') }}" class="text-slate-400 hover:text-white transition-colors">
                    ← Kembali
                </a>
                <h2 class="text-xl font-bold text-white">Detail Taksonomi</h2>
            </div>
            <!-- Detail Card -->
            <div class="max-w-3xl">
                <div class="bg-slate-900/60 border border-slate-800 rounded-2xl p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs font-medium text-slate-400 uppercase tracking-wider">Kerajaan</label>
                                <p class="text-white font-medium mt-1">{{ $taksonomi->kerajaan }}</p>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-400 uppercase tracking-wider">Filum</label>
                                <p class="text-white font-medium mt-1">{{ $taksonomi->filum }}</p>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-400 uppercase tracking-wider">Kelas</label>
                                <p class="text-white font-medium mt-1">{{ $taksonomi->kelas }}</p>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-400 uppercase tracking-wider">Ordo</label>
                                <p class="text-white font-medium mt-1">{{ $taksonomi->ordo }}</p>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs font-medium text-slate-400 uppercase tracking-wider">Subordo</label>
                                <p class="text-white font-medium mt-1">{{ $taksonomi->subordo ?? '-' }}</p>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-400 uppercase tracking-wider">Famili</label>
                                <p class="text-white font-medium mt-1">
                                    <span class="px-3 py-1 rounded-md bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                        {{ $taksonomi->famili }}
                                    </span>
                                </p>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-400 uppercase tracking-wider">Subfamili</label>
                                <p class="text-white font-medium mt-1">{{ $taksonomi->subfamili ?? '-' }}</p>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-400 uppercase tracking-wider">Genus</label>
                                <p class="text-white font-medium mt-1">
                                    <span class="px-3 py-1 rounded-md bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                        {{ $taksonomi->genus }}
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>
                    <!-- Data Ular Terkait -->
                    @if($taksonomi->ular && $taksonomi->ular->count() > 0)
                        <div class="mt-6 pt-6 border-t border-slate-800">
                            <h4 class="text-sm font-semibold text-slate-300 mb-3">🐍 Ular dengan Taksonomi Ini</h4>
                            <div class="flex flex-wrap gap-2">
                                @foreach($taksonomi->ular as $ular)
                                    <span class="px-3 py-1.5 bg-slate-800/60 border border-slate-700 rounded-lg text-xs text-slate-300">
                                        {{ $ular->nama_umum ?? $ular->nama_ilmiah ?? 'Ular' }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    <div class="flex items-center gap-3 mt-6 pt-4 border-t border-slate-800">
                        <a href="{{ route('taxonomy.taksonomi.index') }}" class="btn-secondary flex-1 text-center">Kembali</a>
                        <a href="{{ route('taxonomy.taksonomi.edit', $taksonomi->id) }}" class="btn-primary flex-1 text-center">Edit Taksonomi</a>
                    </div>
                </div>
            </div>
        </div>
        @include('layouts.footer')
    </main>
    @include('layouts.modal-logout')
</body>
</html>