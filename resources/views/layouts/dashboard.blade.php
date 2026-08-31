<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Snake Encyclopedia</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex h-screen overflow-hidden">

    <!-- Sidebar -->
    <aside class="w-64 bg-slate-900 text-white flex flex-col justify-between">
        <div>
            <div class="p-5 font-bold text-xl border-b border-slate-800 flex items-center gap-2">
                🐍 Encyclopedia Admin
            </div>

            <!-- Profile Ringkas -->
            <div class="p-4 bg-slate-800/50 m-3 rounded-lg">
                <p class="font-semibold text-sm">{{ auth()->user()->username }}</p>
                <span class="inline-block px-2 py-0.5 text-xs font-semibold rounded bg-emerald-500/20 text-emerald-400 capitalize border border-emerald-500/30">
                    {{ auth()->user()->role }}
                </span>
            </div>

            <!-- Menu Navigation -->
            <nav class="px-3 space-y-1">
                <a href="{{ route('dashboard') }}" class="block px-4 py-2.5 rounded hover:bg-slate-800 {{ request()->routeIs('dashboard') ? 'bg-slate-800 text-emerald-400 font-medium' : 'text-gray-300' }}">
                    📊 Dashboard
                </a>

                <!-- Akses Manajemen Data Ular (Semua Role) -->
                <a href="{{ route('management.ular.index') }}" class="block px-4 py-2.5 rounded hover:bg-slate-800 {{ request()->routeIs('management.ular.*') ? 'bg-slate-800 text-emerald-400 font-medium' : 'text-gray-300' }}">
                    🐍 Data Ular
                </a>

                <!-- Khusus Admin & Editor -->
                @if(auth()->user()->hasRole(['admin', 'editor']))
                <a href="#" class="block px-4 py-2.5 text-gray-300 rounded hover:bg-slate-800">
                    🏷️ Taksonomi
                </a>
                <a href="#" class="block px-4 py-2.5 text-gray-300 rounded hover:bg-slate-800">
                    🏥 Penanganan Gigitan
                </a>
                @endif

                <!-- Khusus Admin saja -->
                @if(auth()->user()->hasRole('admin'))
                <div class="pt-4 pb-1 text-xs text-slate-500 uppercase px-4 font-semibold">Pengaturan Sistem</div>
                <a href="#" class="block px-4 py-2.5 text-gray-300 rounded hover:bg-slate-800">
                    👥 Manajemen User
                </a>
                @endif
            </nav>
        </div>

        <!-- Tombol Logout -->
        <div class="p-3 border-t border-slate-800">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-400 hover:bg-slate-800 rounded flex items-center gap-2">
                    🚪 Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 overflow-y-auto p-8">
        @yield('content')
    </main>

</body>
</html>