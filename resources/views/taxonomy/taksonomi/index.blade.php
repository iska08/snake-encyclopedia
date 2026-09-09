<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Taksonomi - Snake Encyclopedia</title>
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
            <!-- Title & Create Trigger -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-xl font-bold text-white">Manajemen Taksonomi</h2>
                    <p class="text-xs text-slate-400 mt-1">Kelola data hirarki klasifikasi ilmiah ular</p>
                </div>
                <a href="{{ route('taxonomy.taksonomi.create') }}" class="btn-primary flex items-center gap-2 self-start sm:self-auto shadow-lg shadow-emerald-950/50">
                    <span>➕</span>
                    <span>Tambah Taksonomi Baru</span>
                </a>
            </div>
            <!-- Flash Notification -->
            @if(session('success'))
                <div class="p-4 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs rounded-xl flex items-center gap-2">
                    <span>✅</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            <!-- Table Card -->
            <div class="bg-slate-900/60 border border-slate-800 rounded-2xl p-6">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-400">
                        <thead class="bg-slate-900/80 text-slate-300 text-xs uppercase border-b border-slate-800">
                            <tr>
                                <th class="py-3 px-4">#</th>
                                <th class="py-3 px-4">Famili</th>
                                <th class="py-3 px-4">Genus</th>
                                <th class="py-3 px-4">Ordo</th>
                                <th class="py-3 px-4">Kelas</th>
                                <th class="py-3 px-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/60">
                            @forelse($taksonomis as $taksonomi)
                                <tr>
                                    <td class="py-3.5 px-4 text-slate-500">
                                        {{ $loop->iteration }}
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <div>
                                            <span class="text-white font-medium">{{ $taksonomi->famili }}</span>
                                            @if($taksonomi->subfamili)
                                                <span class="text-xs text-slate-500 block">Subfamili: {{ $taksonomi->subfamili }}</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4 text-slate-300">
                                        <span class="px-2.5 py-1 rounded-md text-[11px] font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                            {{ $taksonomi->genus }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        {{ $taksonomi->ordo }}
                                    </td>
                                    <td class="py-3.5 px-4">
                                        {{ $taksonomi->kelas }}
                                    </td>
                                    <td class="py-3.5 px-4 text-right">
                                        <div class="inline-flex items-center gap-2">
                                            <a href="{{ route('taxonomy.taksonomi.show', $taksonomi->id) }}" class="btn-secondary text-xs px-3 py-1.5 border border-slate-700">
                                                Detail
                                            </a>
                                            <a href="{{ route('taxonomy.taksonomi.edit', $taksonomi->id) }}" class="btn-secondary text-xs px-3 py-1.5 border border-slate-700">
                                                Edit
                                            </a>
                                            <button type="button" onclick="openDeleteModal('{{ route('taxonomy.taksonomi.destroy', $taksonomi->id) }}')" class="btn-danger">
                                                Hapus
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-8 text-center text-slate-500 text-xs">
                                        Belum ada data taksonomi. Klik "Tambah Taksonomi Baru" untuk menambahkan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @include('layouts.footer')
    </main>
    <!-- Modal Konfirmasi Hapus -->
    <div id="delete-modal" class="modal-overlay hidden">
        <div class="modal-card mx-4 shadow-2xl space-y-4">
            <div class="text-center">
                <span class="text-4xl block mb-2">🗑️</span>
                <h3 class="text-lg font-bold text-white">Hapus Taksonomi</h3>
                <p class="text-xs text-slate-400 mt-1">Tindakan ini tidak dapat dibatalkan. Apakah Anda yakin?</p>
            </div>
            <form id="delete-form" action="" method="POST" class="flex items-center gap-3 pt-2">
                @csrf
                @method('DELETE')
                <button type="button" onclick="closeDeleteModal()" class="btn-secondary flex-1">Batal</button>
                <button type="submit" class="btn-danger flex-1 py-2.5">Ya, Hapus</button>
            </form>
        </div>
    </div>
    @include('layouts.modal-logout')
    <script>
        function openDeleteModal(actionUrl) {
            document.getElementById('delete-form').action = actionUrl;
            document.getElementById('delete-modal').classList.remove('hidden');
        }
        function closeDeleteModal() {
            document.getElementById('delete-modal').classList.add('hidden');
        }
    </script>
</body>
</html>