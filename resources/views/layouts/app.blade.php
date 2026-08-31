<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Snake Encyclopedia - Nature & Wild Edition</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">

    <!-- Vite Assets (Cache Busting Integrated) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col">

    <!-- Header Navigation -->
    <header class="py-6 px-8 border-b border-emerald-900/30 backdrop-blur-md sticky top-0 z-50 bg-[#0f1412]/80">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div class="flex items-center gap-3">
                <span class="text-2xl">🐍</span>
                <span class="text-xl font-bold tracking-wider text-emerald-400">SERPENTIA</span>
            </div>
            <nav class="flex gap-6 text-sm font-semibold text-gray-400">
                <a href="#" class="hover:text-emerald-400 transition">Beranda</a>
                <a href="#" class="hover:text-emerald-400 transition">Ensiklopedi</a>
                <a href="#" class="hover:text-emerald-400 transition">Habitat</a>
                <a href="#" class="hover:text-emerald-400 transition">Penanganan Gigitan</a>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow py-10 px-4 max-w-7xl mx-auto w-full">
        @yield('content')
    </main>

</body>
</html>