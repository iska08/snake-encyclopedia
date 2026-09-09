<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail User - Snake Encyclopedia</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/dashboard.css', 'resources/css/users.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex font-['Plus_Jakarta_Sans']">
    @include('layouts.sidebar')
    <main class="flex-1 flex flex-col min-w-0 min-h-screen overflow-y-auto">
        @include('layouts.header')
        <div class="p-6 md:p-8 space-y-6 flex-1">
            <!-- Title & Back Button -->
            <div class="flex items-center gap-4">
                <a href="{{ route('users.index') }}" class="users-back">
                    ← Kembali ke Daftar User
                </a>
                <h2 class="users-title">Detail Pengguna</h2>
            </div>
            <!-- Flash Notification -->
            @if(session('success'))
                <div class="users-flash-success">
                    <span>✅</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="users-flash-error">
                    <span>❌</span>
                    <span>{{ session('error') }}</span>
                </div>
            @endif
            <!-- Detail Card -->
            <div class="max-w-2xl">
                <div class="users-card">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-16 h-16 rounded-full bg-emerald-500/20 border border-emerald-500/30 text-emerald-400 font-bold flex items-center justify-center text-2xl uppercase">
                            {{ substr($user->name, 0, 1) }}
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-white">{{ $user->name }}</h3>
                            <span class="text-sm text-slate-400">{{ $user->email }}</span>
                        </div>
                    </div>
                    <div class="users-detail-grid">
                        <div class="space-y-4">
                            <div class="users-detail-item">
                                <span class="users-detail-label">Nama Lengkap</span>
                                <p class="users-detail-value">{{ $user->name }}</p>
                            </div>
                            <div class="users-detail-item">
                                <span class="users-detail-label">Username</span>
                                <p class="users-detail-value">{{ $user->username }}</p>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div class="users-detail-item">
                                <span class="users-detail-label">Email</span>
                                <p class="users-detail-value">{{ $user->email }}</p>
                            </div>
                            <div class="users-detail-item">
                                <span class="users-detail-label">Role</span>
                                <p class="users-detail-value">
                                    @php
                                        $badgeClass = 'users-badge';
                                        if ($user->role === 'admin') {
                                            $badgeClass .= ' users-badge-admin';
                                        } elseif ($user->role === 'editor') {
                                            $badgeClass .= ' users-badge-editor';
                                        } else {
                                            $badgeClass .= ' users-badge-contributor';
                                        }
                                    @endphp
                                    <span class="{{ $badgeClass }}">
                                        {{ $user->role ?? 'Contributor' }}
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="users-detail-item mt-4">
                        <span class="users-detail-label">Bergabung Sejak</span>
                        <p class="users-detail-value">
                            @if($user->created_at)
                                @if($user->created_at instanceof \Carbon\Carbon)
                                    {{ $user->created_at->format('d F Y H:i') }}
                                @else
                                    {{ \Carbon\Carbon::parse($user->created_at)->format('d F Y H:i') }}
                                @endif
                            @else
                                -
                            @endif
                        </p>
                    </div>
                    <!-- Tombol Kembali -->
                    <div class="flex items-center gap-3 mt-6 pt-4 border-t border-slate-800">
                        <a href="{{ route('users.index') }}" class="btn-primary flex-1 text-center">
                            ← Kembali ke Daftar
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @include('layouts.footer')
    </main>
    @include('layouts.modal-logout')
    <script>
        // ============================================
        // FUNGSI MODAL LOGOUT
        // ============================================
        function openLogoutModal() {
            const modal = document.getElementById('logout-modal');
            if (modal) {
                modal.classList.remove('hidden');
                document.body.classList.add('modal-open');
            }
        }

        function closeLogoutModal() {
            const modal = document.getElementById('logout-modal');
            if (modal) {
                modal.classList.add('hidden');
                document.body.classList.remove('modal-open');
            }
        }

        function closeLogoutModalOnOutside(event) {
            const modal = document.getElementById('logout-modal');
            if (event.target === modal) {
                closeLogoutModal();
            }
        }

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                const modal = document.getElementById('logout-modal');
                if (modal && !modal.classList.contains('hidden')) {
                    closeLogoutModal();
                }
            }
        });
    </script>
</body>
</html>