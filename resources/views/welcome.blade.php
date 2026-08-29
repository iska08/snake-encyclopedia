<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Snake Encyclopedia — World of Serpents</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-nature-light text-gray-800 antialiased font-sans">

    <!-- Hero Section / Bolt Style -->
    <section class="min-h-screen flex flex-col justify-center items-center relative overflow-hidden bg-gradient-to-b from-nature-leaf to-nature-dark text-white px-6">
        <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#8b9435_1px,transparent_1px)] [background-size:16px_16px]"></div>
        
        <div class="relative z-10 text-center max-w-3xl">
            <span class="inline-block bg-nature-accent text-xs font-bold uppercase tracking-widest px-3 py-1 rounded-full mb-4">
                🌿 Ensiklopedia Herpetologi
            </span>
            <h1 class="text-5xl md:text-6xl font-extrabold tracking-tight mb-6">
                Snake Encyclopedia
            </h1>
            <p class="text-lg md:text-xl text-gray-200 mb-8 leading-relaxed">
                Platform pusat data taksonomi, morfologi fisik, pemetaan habitat, hingga panduan keselamatan & pertolongan pertama gigitan ular sesuai standar **WHO**.
            </p>

            <!-- Search / Action Bar -->
            <div class="flex flex-col sm:flex-row gap-3 justify-center max-w-md mx-auto">
                <input type="text" placeholder="Cari spesies (contoh: Naja sputatrix)..." 
                       class="px-5 py-3 rounded-lg text-gray-800 focus:outline-none focus:ring-2 focus:ring-nature-accent w-full bg-white">
                <button class="bg-nature-accent hover:bg-yellow-600 text-white font-semibold px-6 py-3 rounded-lg transition duration-200 shadow-lg cursor-pointer">
                    Jelajahi
                </button>
            </div>
        </div>

        <!-- Quick Stats Grid -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mt-16 max-w-4xl w-full text-center relative z-10 border-t border-white/10 pt-8">
            <div>
                <h3 class="text-3xl font-bold text-nature-accent">3,900+</h3>
                <p class="text-xs text-gray-300 uppercase mt-1">Spesies Dunia</p>
            </div>
            <div>
                <h3 class="text-3xl font-bold text-nature-accent">WHO</h3>
                <p class="text-xs text-gray-300 uppercase mt-1">Standar Medis</p>
            </div>
            <div>
                <h3 class="text-3xl font-bold text-nature-accent">100%</h3>
                <p class="text-xs text-gray-300 uppercase mt-1">Data Terverifikasi</p>
            </div>
            <div>
                <h3 class="text-3xl font-bold text-nature-accent">Rescue</h3>
                <p class="text-xs text-gray-300 uppercase mt-1">Panduan Alat</p>
            </div>
        </div>
    </section>

</body>
</html>
