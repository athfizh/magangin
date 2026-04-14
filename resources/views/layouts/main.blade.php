<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Magangin - Sistem Magang')</title>

    <!-- CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Google+Sans:ital,opsz,wght@0,17..18,400..700;1,17..18,400..700&display=swap"
        rel="stylesheet">
</head>

<body>

    <x-navbar />

    <main class="font-['Google_Sans',sans-serif]">
        @yield('content')
    </main>

    <!-- <footer>
        <p>&copy; {{ date('Y') }} MAGANGIN. Sistem Informasi Manajemen Magang.</p>
    </footer> -->

    <!-- JS -->
    <script src="https://unpkg.com/lucide@latest"></script>
    @stack('scripts')
</body>

</html>