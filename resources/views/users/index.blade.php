<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen User - Snake Encyclopedia</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/dashboard.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex font-['Plus_Jakarta_Sans']">
    @include('layouts.sidebar')

    <main class="flex-1 flex flex-col min-w-0 min-h-screen overflow-y-auto">
        @include('layouts.header')

        <div class="p-6 md:p-8 space-y-6 flex-1">

            <!-- Title & Create Trigger -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-xl font-bold text-white">Manajemen Pengguna</h2>
                    <p class="text-xs text-slate-400 mt-1">Kelola data akun, peran akses, dan kredensial pengguna sistem.</p>
                </div>
                <button type="button" 
                        onclick="openCreateModal()"
                        class="btn-primary flex items-center gap-2 self-start sm:self-auto shadow-lg shadow-emerald-950/50">
                    <span>➕</span>
                    <span>Tambah User Baru</span>
                </button>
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
                                <th class="py-3 px-4">Pengguna</th>
                                <th class="py-3 px-4">Username</th>
                                <th class="py-3 px-4">Role</th>
                                <th class="py-3 px-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/60">
                            @forelse($users as $user)
                                <tr>
                                    <td class="py-3.5 px-4 font-medium text-slate-200 flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-emerald-500/20 border border-emerald-500/30 text-emerald-400 font-bold flex items-center justify-center text-xs uppercase">
                                            {{ substr($user->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <span class="block text-white font-semibold">{{ $user->name }}</span>
                                            <span class="text-xs text-slate-500">{{ $user->email }}</span>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4 text-slate-300">
                                        {{ $user->username }}
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <span class="px-2.5 py-1 rounded-md text-[11px] font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 uppercase tracking-wider">
                                            {{ $user->role ?? 'Contributor' }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 text-right">
                                        <div class="inline-flex items-center gap-2">
                                            <button type="button" 
                                                    onclick="openEditModal({{ json_encode($user) }})"
                                                    class="btn-secondary text-xs px-3 py-1.5 border border-slate-700">
                                                Edit
                                            </button>
                                            <button type="button" 
                                                    onclick="openDeleteModal('{{ route('users.destroy', $user->id) }}')"
                                                    class="btn-danger">
                                                Hapus
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-slate-500 text-xs">
                                        Belum ada data user. Klik "Tambah User Baru" untuk menambahkan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($users->hasPages())
                    <div class="mt-4">
                        {{ $users->links() }}
                    </div>
                @endif
            </div>

        </div>

        @include('layouts.footer')
    </main>

    <!-- Modal Form (Tambah / Edit) -->
    <div id="user-form-modal" class="modal-overlay hidden">
        <div class="modal-card max-w-lg mx-4 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                <h3 id="modal-title" class="text-base font-bold text-white">Tambah User Baru</h3>
                <button type="button" onclick="closeUserModal()" class="text-slate-400 hover:text-white">✕</button>
            </div>

            <form id="user-form" action="{{ route('users.store') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" id="form-method" name="_method" value="POST">

                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1">Nama Lengkap</label>
                    <input type="text" id="input-name" name="name" required class="form-input" placeholder="Masukkan nama lengkap">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1">Username</label>
                        <input type="text" id="input-username" name="username" required class="form-input" placeholder="Username">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1">Role</label>
                        <select id="input-role" name="role" class="form-input">
                            <option value="contributor">Contributor</option>
                            <option value="editor">Editor</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1">Email</label>
                    <input type="email" id="input-email" name="email" required class="form-input" placeholder="email@contoh.com">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1">Password <span id="password-hint" class="text-slate-500 text-[10px] hidden">(Kosongkan jika tidak diubah)</span></label>
                    <input type="password" id="input-password" name="password" class="form-input" placeholder="••••••••">
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <button type="button" onclick="closeUserModal()" class="btn-secondary flex-1">Batal</button>
                    <button type="submit" class="btn-primary flex-1">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div id="delete-modal" class="modal-overlay hidden">
        <div class="modal-card mx-4 shadow-2xl space-y-4">
            <div class="text-center">
                <span class="text-4xl block mb-2">🗑️</span>
                <h3 class="text-lg font-bold text-white">Hapus Pengguna</h3>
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

    <!-- JavaScript Handling Modal CRUD -->
    <script>
        function openCreateModal() {
            document.getElementById('modal-title').innerText = 'Tambah User Baru';
            document.getElementById('user-form').action = "{{ route('users.store') }}";
            document.getElementById('form-method').value = 'POST';
            
            document.getElementById('input-name').value = '';
            document.getElementById('input-username').value = '';
            document.getElementById('input-email').value = '';
            document.getElementById('input-role').value = 'contributor';
            document.getElementById('input-password').value = '';
            document.getElementById('input-password').required = true;
            document.getElementById('password-hint').classList.add('hidden');

            document.getElementById('user-form-modal').classList.remove('hidden');
        }

        function openEditModal(user) {
            document.getElementById('modal-title').innerText = 'Edit Data User';
            document.getElementById('user-form').action = `/users/${user.id}`;
            document.getElementById('form-method').value = 'PUT';

            document.getElementById('input-name').value = user.name;
            document.getElementById('input-username').value = user.username;
            document.getElementById('input-email').value = user.email;
            document.getElementById('input-role').value = user.role || 'contributor';
            document.getElementById('input-password').value = '';
            document.getElementById('input-password').required = false;
            document.getElementById('password-hint').classList.remove('hidden');

            document.getElementById('user-form-modal').classList.remove('hidden');
        }

        function closeUserModal() {
            document.getElementById('user-form-modal').classList.add('hidden');
        }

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