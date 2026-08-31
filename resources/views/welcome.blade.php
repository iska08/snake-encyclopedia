@extends('layouts.app')

@section('content')

<!-- 1. Dazzle Hero Section -->
<section class="text-center py-12 mb-12">
    <span class="text-xs font-bold uppercase tracking-widest text-emerald-500 bg-emerald-950/60 px-4 py-1.5 rounded-full border border-emerald-800/40">
        🌿 Exploring Nature's Most Misunderstood Creatures
    </span>
    <h1 class="dazzle-title text-5xl md:text-6xl mt-4 mb-4">
        SNAKE ENCYCLOPEDIA
    </h1>
    <p class="text-gray-400 max-w-2xl mx-auto text-base">
        Panduan komprehensif spesies ular, tingkat berbisa, persebaran habitat, dan pertolongan pertama berbasis data real-time.
    </p>
</section>

<!-- 2. Ringkasan Beberapa Tabel (Summary Cards) -->
<section class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-16">
    <div class="snake-card p-6">
        <div class="text-gray-400 text-xs font-bold tracking-wider uppercase mb-1">Total Spesies</div>
        <div class="text-3xl font-extrabold text-white">{{ $totalSpecies ?? 128 }}</div>
        <div class="text-xs text-emerald-400 mt-2 flex items-center gap-1">
            <span>↑</span> Data Terverifikasi
        </div>
    </div>

    <div class="snake-card p-6">
        <div class="text-gray-400 text-xs font-bold tracking-wider uppercase mb-1">Berbisa Tinggi</div>
        <div class="text-3xl font-extrabold text-rose-500">{{ $venomousCount ?? 42 }}</div>
        <div class="text-xs text-rose-400/80 mt-2">Penanganan Khusus</div>
    </div>

    <div class="snake-card p-6">
        <div class="text-gray-400 text-xs font-bold tracking-wider uppercase mb-1">Cakupan Habitat</div>
        <div class="text-3xl font-extrabold text-amber-500">{{ $habitatCount ?? 18 }}</div>
        <div class="text-xs text-amber-400/80 mt-2">Wilayah Terdaftar</div>
    </div>

    <div class="snake-card p-6">
        <div class="text-gray-400 text-xs font-bold tracking-wider uppercase mb-1">Status WebSockets</div>
        <div class="text-3xl font-extrabold text-emerald-400">Reverb ON</div>
        <div class="text-xs text-emerald-400/80 mt-2">Listening Port 8080</div>
    </div>
</section>

<!-- 3. Auto Horizontal Scroll (Infinite Marquee) Spesies Ular -->
<section class="mb-16">
    <div class="flex justify-between items-end mb-6">
        <div>
            <h2 class="text-2xl font-bold text-white">Spesies Unggulan</h2>
            <p class="text-xs text-gray-400">Sorot kursor pada kartu untuk menghentikan gulir otomatis</p>
        </div>
    </div>

    <div class="marquee-container">
        <!-- Loop Set 1 -->
        <div class="marquee-content">
            <!-- Card 1 -->
            <div class="snake-card w-72 p-4 flex-shrink-0">
                <div class="h-40 rounded-lg overflow-hidden mb-3 bg-emerald-950/40 relative">
                    <img src="https://images.unsplash.com/photo-1531386151447-fd76ad50012f?auto=format&fit=crop&w=500&q=80" alt="King Cobra" class="w-full h-full object-cover">
                    <span class="absolute top-2 right-2 badge-venom text-[10px] font-bold px-2 py-0.5 rounded-full">Berbisa Tinggi</span>
                </div>
                <h3 class="font-bold text-white text-lg">Ophiophagus hannah</h3>
                <p class="text-xs text-gray-400 mb-3">King Cobra • Hutan Tropis</p>
            </div>

            <!-- Card 2 -->
            <div class="snake-card w-72 p-4 flex-shrink-0">
                <div class="h-40 rounded-lg overflow-hidden mb-3 bg-emerald-950/40 relative">
                    <img src="https://images.unsplash.com/photo-1570481662006-a3a1374699e8?auto=format&fit=crop&w=500&q=80" alt="Green Tree Python" class="w-full h-full object-cover">
                    <span class="absolute top-2 right-2 badge-safe text-[10px] font-bold px-2 py-0.5 rounded-full">Tidak Berbisa</span>
                </div>
                <h3 class="font-bold text-white text-lg">Morelia viridis</h3>
                <p class="text-xs text-gray-400 mb-3">Sanca Hijau • Pepohonan</p>
            </div>

            <!-- Card 3 -->
            <div class="snake-card w-72 p-4 flex-shrink-0">
                <div class="h-40 rounded-lg overflow-hidden mb-3 bg-emerald-950/40 relative">
                    <img src="https://images.unsplash.com/photo-1568152950566-c1bf43f4ab28?auto=format&fit=crop&w=500&q=80" alt="Viper" class="w-full h-full object-cover">
                    <span class="absolute top-2 right-2 badge-venom text-[10px] font-bold px-2 py-0.5 rounded-full">Berbisa Tinggi</span>
                </div>
                <h3 class="font-bold text-white text-lg">Trimeresurus insularis</h3>
                <p class="text-xs text-gray-400 mb-3">Viper Hijau • Semak Belukar</p>
            </div>
        </div>

        <!-- Duplikasi Set 2 (Agar Scroll Menyambung Halus / Seamless) -->
        <div class="marquee-content" aria-hidden="true">
            <div class="snake-card w-72 p-4 flex-shrink-0">
                <div class="h-40 rounded-lg overflow-hidden mb-3 bg-emerald-950/40 relative">
                    <img src="https://images.unsplash.com/photo-1531386151447-fd76ad50012f?auto=format&fit=crop&w=500&q=80" alt="King Cobra" class="w-full h-full object-cover">
                    <span class="absolute top-2 right-2 badge-venom text-[10px] font-bold px-2 py-0.5 rounded-full">Berbisa Tinggi</span>
                </div>
                <h3 class="font-bold text-white text-lg">Ophiophagus hannah</h3>
                <p class="text-xs text-gray-400 mb-3">King Cobra • Hutan Tropis</p>
            </div>

            <div class="snake-card w-72 p-4 flex-shrink-0">
                <div class="h-40 rounded-lg overflow-hidden mb-3 bg-emerald-950/40 relative">
                    <img src="https://images.unsplash.com/photo-1570481662006-a3a1374699e8?auto=format&fit=crop&w=500&q=80" alt="Green Tree Python" class="w-full h-full object-cover">
                    <span class="absolute top-2 right-2 badge-safe text-[10px] font-bold px-2 py-0.5 rounded-full">Tidak Berbisa</span>
                </div>
                <h3 class="font-bold text-white text-lg">Morelia viridis</h3>
                <p class="text-xs text-gray-400 mb-3">Sanca Hijau • Pepohonan</p>
            </div>

            <div class="snake-card w-72 p-4 flex-shrink-0">
                <div class="h-40 rounded-lg overflow-hidden mb-3 bg-emerald-950/40 relative">
                    <img src="https://images.unsplash.com/photo-1568152950566-c1bf43f4ab28?auto=format&fit=crop&w=500&q=80" alt="Viper" class="w-full h-full object-cover">
                    <span class="absolute top-2 right-2 badge-venom text-[10px] font-bold px-2 py-0.5 rounded-full">Berbisa Tinggi</span>
                </div>
                <h3 class="font-bold text-white text-lg">Trimeresurus insularis</h3>
                <p class="text-xs text-gray-400 mb-3">Viper Hijau • Semak Belukar</p>
            </div>
        </div>
    </div>
</section>

@endsection