<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Taksonomi - Snake Encyclopedia</title>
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
                <h2 class="text-xl font-bold text-white">Edit Taksonomi</h2>
            </div>
            <!-- Form Card -->
            <div class="max-w-2xl">
                <div class="bg-slate-900/60 border border-slate-800 rounded-2xl p-6">
                    <form action="{{ route('taxonomy.taksonomi.update', $taksonomi->id) }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-medium text-slate-300 mb-1">Kerajaan <span class="text-red-400">*</span></label>
                                <input type="text" name="kerajaan" value="{{ old('kerajaan', $taksonomi->kerajaan) }}" required class="form-input" placeholder="Kerajaan">
                                @error('kerajaan')
                                    <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-300 mb-1">Filum <span class="text-red-400">*</span></label>
                                <input type="text" name="filum" value="{{ old('filum', $taksonomi->filum) }}" required class="form-input" placeholder="Filum">
                                @error('filum')
                                    <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-300 mb-1">Kelas <span class="text-red-400">*</span></label>
                                <input type="text" name="kelas" value="{{ old('kelas', $taksonomi->kelas) }}" required class="form-input" placeholder="Kelas">
                                @error('kelas')
                                    <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-300 mb-1">Ordo <span class="text-red-400">*</span></label>
                                <input type="text" name="ordo" value="{{ old('ordo', $taksonomi->ordo) }}" required class="form-input" placeholder="Ordo">
                                @error('ordo')
                                    <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-300 mb-1">Subordo</label>
                                <input type="text" name="subordo" value="{{ old('subordo', $taksonomi->subordo) }}" class="form-input" placeholder="Subordo (Opsional)">
                                @error('subordo')
                                    <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-300 mb-1">Famili <span class="text-red-400">*</span></label>
                                <input type="text" name="famili" value="{{ old('famili', $taksonomi->famili) }}" required class="form-input" placeholder="Contoh: Elapidae">
                                @error('famili')
                                    <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-300 mb-1">Subfamili</label>
                                <input type="text" name="subfamili" value="{{ old('subfamili', $taksonomi->subfamili) }}" class="form-input" placeholder="Subfamili (Opsional)">
                                @error('subfamili')
                                    <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-300 mb-1">Genus <span class="text-red-400">*</span></label>
                                <input type="text" name="genus" value="{{ old('genus', $taksonomi->genus) }}" required class="form-input" placeholder="Contoh: Naja">
                                @error('genus')
                                    <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <div class="flex items-center gap-3 pt-4 border-t border-slate-800">
                            <a href="{{ route('taxonomy.taksonomi.index') }}" class="btn-secondary flex-1 text-center">Batal</a>
                            <button type="submit" class="btn-primary flex-1">Perbarui Taksonomi</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @include('layouts.footer')
    </main>
    @include('layouts.modal-logout')
</body>
</html>