<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Magangin - Sistem Magang')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-magangin.png') }}">

    <!-- CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@2.44.0/tabler-icons.min.css" />
</head>

<body>

    <x-navbar />

    <main class="font-['Plus_Jakarta_Sans',sans-serif]">
        @yield('content')
    </main>

    <x-footer />

    <!-- <footer>
        <p>&copy; {{ date('Y') }} MAGANGIN. Sistem Informasi Manajemen Magang.</p>
    </footer> -->

    <!-- JS -->
    <script src="https://unpkg.com/lucide@latest"></script>
    @stack('scripts')
</body>

</html>
