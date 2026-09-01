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

    <!-- Include Sidebar -->
    @include('layouts.sidebar')

    <!-- Main Container -->
    <main class="flex-1 flex flex-col min-w-0 min-h-screen overflow-y-auto">
        
        <!-- Include Header -->
        @include('layouts.header')

        <!-- Dashboard Body Content -->
        <div class="p-6 md:p-8 space-y-8 flex-1">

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

        <!-- Include Footer -->
        @include('layouts.footer')

    </main>

    <!-- Include Toggle Modal Logout -->
    @include('layouts.modal-logout')

</body>
</html>