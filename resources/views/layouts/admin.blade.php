<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('page_title', __('ui.dashboard.title')) - {{ __('ui.site.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/dashboard.css', 'resources/js/app.js'])
</head>
<body class="glass-body flex min-h-screen font-['Plus_Jakarta_Sans']">
    @include('layouts.nature-atmosphere')
    @include('layouts.sidebar')

    <main class="relative z-10 flex min-h-screen min-w-0 flex-1 flex-col overflow-y-auto">
        @include('layouts.header')
        <div class="flex-1 space-y-6 p-6 md:p-8">
            @yield('content')
        </div>
        @include('layouts.footer')
    </main>

    @include('layouts.modal-logout')
    @include('layouts.card-details-modal')
    @stack('scripts')
</body>
</html>
