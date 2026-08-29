<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Snake Encyclopedia - Panel Admin</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800">

    <div class="flex min-h-screen">
        <!-- Sidebar Navigasi Berkelompok -->
        <aside class="w-64 bg-slate-900 text-white p-5 flex flex-col gap-6">
            <h1 class="text-xl font-bold tracking-wider text-emerald-400">SNAKE ENCYC</h1>
            
            <nav class="flex flex-col gap-4 text-sm">
                <!-- Group Management -->
                <div>
                    <span class="text-xs uppercase text-slate-400 font-semibold tracking-wider">Management</span>
                    <a href="{{ route('management.ular.index') }}" class="block py-2 px-3 mt-1 rounded hover:bg-slate-800">Data Ular</a>
                    <a href="{{ route('management.ciri-fisik.index') }}" class="block py-2 px-3 rounded hover:bg-slate-800">Ciri Fisik</a>
                    <a href="{{ route('management.habitat.index') }}" class="block py-2 px-3 rounded hover:bg-slate-800">Habitat</a>
                    <a href="{{ route('management.galeri.index') }}" class="block py-2 px-3 rounded hover:bg-slate-800">Galeri Foto</a>
                </div>

                <!-- Group Taxonomy -->
                <div>
                    <span class="text-xs uppercase text-slate-400 font-semibold tracking-wider">Taksonomi</span>
                    <a href="{{ route('taxonomy.taksonomi.index') }}" class="block py-2 px-3 mt-1 rounded hover:bg-slate-800">Taksonomi Hirarki</a>
                    <a href="{{ route('taxonomy.tingkat-bisa.index') }}" class="block py-2 px-3 rounded hover:bg-slate-800">Tingkat Bisa</a>
                    <a href="{{ route('taxonomy.cara-berkembang-biak.index') }}" class="block py-2 px-3 rounded hover:bg-slate-800">Reproduksi</a>
                </div>

                <!-- Group Rescue -->
                <div>
                    <span class="text-xs uppercase text-slate-400 font-semibold tracking-wider">Rescue & Safety</span>
                    <a href="{{ route('rescue.alat-rescue.index') }}" class="block py-2 px-3 mt-1 rounded hover:bg-slate-800">Alat Rescue</a>
                    <a href="{{ route('rescue.ular-alat-rescue.index') }}" class="block py-2 px-3 rounded hover:bg-slate-800">Pemetaan Alat</a>
                </div>

                <!-- Group Education -->
                <div>
                    <span class="text-xs uppercase text-slate-400 font-semibold tracking-wider">Edukasi & Medis</span>
                    <a href="{{ route('education.penanganan-gigitan.index') }}" class="block py-2 px-3 mt-1 rounded hover:bg-slate-800">Penanganan Gigitan</a>
                </div>
            </nav>
        </aside>

        <!-- Main Content Area -->
        <main class="flex-1 p-8">
            <!-- Toast Notification Realtime -->
            <div id="realtime-toast" class="hidden fixed top-5 right-5 bg-emerald-600 text-white px-5 py-3 rounded-lg shadow-lg z-50 transition-all">
                <span id="toast-message">Data diperbarui secara real-time!</span>
            </div>

            @yield('content')
        </main>
    </div>

    <!-- Integration Reverb WebSocket Client Script -->
    <script src="https://js.pusher.com/8.0/pusher.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.15.3/dist/echo.iife.js"></script>
    <script>
        // Konfigurasi Client WebSocket Real-time Echo
        window.Pusher = Pusher;
        window.Echo = new Echo({
            broadcaster: 'reverb',
            key: '{{ env("REVERB_APP_KEY") }}',
            wsHost: '{{ env("REVERB_HOST", "127.0.0.1") }}',
            wsPort: {{ env("REVERB_PORT", 8080) }},
            forceTLS: false,
            enabledTransports: ['ws', 'wss'],
        });

        // Mendengarkan siaran perubahan data global
        window.Echo.channel('snake-encyclopedia-channel')
            .listen('.database.updated', (event) => {
                console.log('Realtime Event Received:', event);
                
                // Tampilkan notifikasi melayang
                const toast = document.getElementById('realtime-toast');
                const toastMsg = document.getElementById('toast-message');
                toastMsg.innerText = `[REALTIME UPDATE] Terdapat perubahan pada data ${event.module.toUpperCase()} (${event.action}).`;
                toast.classList.remove('hidden');

                setTimeout(() => {
                    toast.classList.add('hidden');
                }, 4000);

                // Menjalankan callback khusus jika halaman view menyediakan pembaruan tabel tanpa reload
                if (typeof window.onRealtimeUpdate === 'function') {
                    window.onRealtimeUpdate(event);
                }
            });
    </script>
    @stack('scripts')
</body>
</html>