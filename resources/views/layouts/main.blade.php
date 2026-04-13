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
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
</head>

<body>

    <x-navbar />

    <main>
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