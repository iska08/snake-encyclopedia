<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Snake Encyclopedia</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Vite Assets -->
    @vite(['resources/css/dashboard.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex font-['Plus_Jakarta_Sans']">

    <!-- Sidebar Navbar -->
    <aside class="w-64 bg-slate-900 border-r border-slate-800 flex flex-col justify-between hidden md:flex shrink-0">
        <div>
            <!-- App Logo -->
            <div class="p-6 border-b border-slate-800 flex items-center gap-3">
                <span class="text-3xl">🐍</span>
                <div>
                    <h2 class="font-bold text-base text-white leading-tight">Snake Pedia</h2>
                    <span class="text-xs text-slate-400">Management Panel</span>
                </div>
            </div>

            <!-- Profile Info Card -->
            <div class="p-4 bg-slate-950/50 m-4 rounded-xl border border-slate-800/60 flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-emerald-500/20 border border-emerald-500/30 text-emerald-400 font-bold flex items-center justify-center uppercase shrink-0">
                    {{ substr(auth()->user()->username ?? 'U', 0, 1) }}
                </div>
                <div class="overflow-hidden">
                    <p class="font-semibold text-sm text-white truncate">{{ auth()->user()->username ?? 'Admin' }}</p>
                    <span class="inline-block px-2 py-0.5 text-[10px] font-semibold rounded bg-emerald-500/10 text-emerald-400 uppercase tracking-wider border border-emerald-500/20">
                        {{ auth()->user()->role ?? 'Administrator' }}
                    </span>
                </div>
            </div>

            <!-- Navigation Links -->
            <nav class="px-4 space-y-1 mt-2">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-emerald-500/10 text-emerald-400 font-medium border border-emerald-500/20 text-sm">
                    <span>📊</span>
                    <span>Dashboard</span>
                </a>

                <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:text-slate-100 hover:bg-slate-800/60 transition-colors text-sm">
                    <span>🐍</span>
                    <span>Kelola Data Ular</span>
                </a>

                <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:text-slate-100 hover:bg-slate-800/60 transition-colors text-sm">
                    <span>🏷️</span>
                    <span>Kategori & Famili</span>
                </a>

                <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:text-slate-100 hover:bg-slate-800/60 transition-colors text-sm">
                    <span>🏥</span>
                    <span>Pertolongan Pertama</span>
                </a>
            </nav>
        </div>

        <!-- Logout Action -->
        <div class="p-4 border-t border-slate-800">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 text-sm font-medium text-red-400 hover:bg-red-500/10 rounded-xl transition-colors">
                    <span>🚪</span>
                    <span>Keluar (Logout)</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col min-w-0 overflow-y-auto">
        
        <!-- Header Topbar -->
        <header class="h-16 border-b border-slate-800 bg-slate-900/50 backdrop-blur px-6 flex items-center justify-between sticky top-0 z-10">
            <h1 class="font-bold text-lg text-white">Dashboard Overview</h1>

            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" target="_blank" class="px-3.5 py-1.5 text-xs font-medium text-slate-300 bg-slate-800 hover:bg-slate-700 border border-slate-700 rounded-lg transition-colors flex items-center gap-2">
                    <span>🌐</span>
                    <span>Buka Portal Utama</span>
                </a>
            </div>
        </header>

        <!-- Dashboard Body -->
        <div class="p-6 md:p-8 space-y-8">

            <!-- Welcome Banner -->
            <div class="p-6 md:p-8 rounded-2xl bg-gradient-to-r from-emerald-950/70 via-slate-900 to-slate-900 border border-emerald-500/20 relative overflow-hidden">
                <div class="relative z-10">
                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 inline-block mb-3">
                        Panel Administrasi
                    </span>
                    <h2 class="text-2xl md:text-3xl font-bold text-white mb-2">
                        Selamat Datang Kembali, {{ auth()->user()->username ?? 'User' }}! 👋
                    </h2>
                    <p class="text-slate-400 text-sm max-w-2xl leading-relaxed">
                        Anda telah masuk ke panel pengelolaan Snake Encyclopedia. Dari sini Anda dapat mengolah data spesies, famili, serta panduan pertolongan pertama pada gigitan ular.
                    </p>
                </div>
            </div>

            <!-- Quick Summary / Navigasi Pintas -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                
                <div class="p-6 rounded-2xl bg-slate-900/60 border border-slate-800 hover:border-emerald-500/30 transition-all group">
                    <div class="w-12 h-12 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                        🐍
                    </div>
                    <h3 class="text-lg font-bold text-white mb-1">Manajemen Ular</h3>
                    <p class="text-xs text-slate-400 leading-relaxed mb-4">
                        Tambah, edit, atau hapus koleksi data spesies ular beserta gambar dan kategorinya.
                    </p>
                    <a href="#" class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-400 hover:underline">
                        Buka Kelola Data →
                    </a>
                </div>

                <div class="p-6 rounded-2xl bg-slate-900/60 border border-slate-800 hover:border-teal-500/30 transition-all group">
                    <div class="w-12 h-12 rounded-xl bg-teal-500/10 border border-teal-500/20 text-teal-400 text-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                        🏷️
                    </div>
                    <h3 class="text-lg font-bold text-white mb-1">Taksonomi & Famili</h3>
                    <p class="text-xs text-slate-400 leading-relaxed mb-4">
                        Pengelompokan famili ular untuk mempermudah klasifikasi spesies di sistem.
                    </p>
                    <a href="#" class="inline-flex items-center gap-1 text-xs font-semibold text-teal-400 hover:underline">
                        Kelola Famili →
                    </a>
                </div>

                <div class="p-6 rounded-2xl bg-slate-900/60 border border-slate-800 hover:border-amber-500/30 transition-all group">
                    <div class="w-12 h-12 rounded-xl bg-amber-500/10 border border-amber-500/20 text-amber-400 text-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                        🏥
                    </div>
                    <h3 class="text-lg font-bold text-white mb-1">Pertolongan Pertama</h3>
                    <p class="text-xs text-slate-400 leading-relaxed mb-4">
                        Atur petunjuk pertolongan pertama penanganan gigitan ular berbisa & tidak berbisa.
                    </p>
                    <a href="#" class="inline-flex items-center gap-1 text-xs font-semibold text-amber-400 hover:underline">
                        Kelola Edukasi →
                    </a>
                </div>

            </div>

        </div>
    </main>

</body>
</html>