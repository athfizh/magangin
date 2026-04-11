@props(['user' => auth()->user()])

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="MAGANGIN — Sistem Informasi Manajemen Magang. Platform digital untuk pengelolaan program magang mahasiswa secara efisien dan terintegrasi.">
    <title>MAGANGIN — Sistem Informasi Manajemen Magang</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset("css/home.css") }}">
</head>

<body>

    {{-- Navbar --}}
    @include('components.navbar')

    {{-- Hero --}}
    <section class="hero">
        <div class="hero-inner">
            <div>
                <div class="hero-badge">Platform Magang Digital</div>
                <h1 class="hero-title">
                    Kelola Magang<br>
                    dengan <span class="accent">MAGANGIN</span>
                </h1>
                <p class="hero-desc">
                    Sistem Informasi Manajemen Magang yang memudahkan mahasiswa,
                    dosen pembimbing, dan koordinator dalam mengelola seluruh
                    proses magang secara digital dan terintegrasi.
                </p>
                <div class="hero-cta">
                    @auth
                        @php
                            $role = auth()->user()->role;
                            $url = match ($role) {
                                'admin' => '/admin',
                                'supervisor' => '/dosen',
                                'intern_coordinator' => '/koordinator',
                                default => '/profile',
                            };
                            $label = $role === 'student' ? 'Lihat Profil' : 'Buka Dashboard';
                        @endphp
                        <a href="{{ $url }}" class="btn-hero-primary">{{ $label }} →</a>
                    @else
                        <a href="{{ route('login') }}" class="btn-hero-primary">Mulai Sekarang →</a>
                    @endauth
                </div>
            </div>
            <div class="hero-image-wrap">
                <img src="{{ asset('images/magangin_hero.png') }}" alt="Ilustrasi Platform MAGANGIN">
            </div>
        </div>
    </section>

    {{-- Features --}}
    <section class="features">
        <div class="features-inner">
            <p class="section-label">Fitur Utama</p>
            <h2 class="section-title">Semua yang Anda butuhkan</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">📋</div>
                    <h3>Manajemen Laporan</h3>
                    <p>Kelola laporan magang mahasiswa secara digital, mulai dari pengajuan hingga persetujuan akhir.
                    </p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">👥</div>
                    <h3>Monitoring Real-time</h3>
                    <p>Pantau progres magang seluruh mahasiswa secara real-time dalam satu dashboard terpadu.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🔔</div>
                    <h3>Notifikasi Otomatis</h3>
                    <p>Terima pemberitahuan otomatis untuk setiap aktivitas penting dalam proses magang.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📊</div>
                    <h3>Laporan &amp; Statistik</h3>
                    <p>Analisis data magang dengan visualisasi dan laporan yang komprehensif untuk pengambilan
                        keputusan.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🔒</div>
                    <h3>Keamanan Data</h3>
                    <p>Data Anda terlindungi dengan sistem autentikasi berbasis peran dan enkripsi end-to-end.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📱</div>
                    <h3>Responsif</h3>
                    <p>Akses dari perangkat apa pun — desktop, tablet, maupun smartphone dengan tampilan yang optimal.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="cta-section">
        <h2>Siap memulai magang Anda?</h2>
        <p>Bergabung dengan MAGANGIN dan rasakan kemudahan pengelolaan magang secara digital.</p>
        @guest
            <a href="{{ route('login') }}" class="btn-cta">Login ke Sistem →</a>
        @endguest
        @auth
            @php
                $role = auth()->user()->role;
                $dashUrl = match ($role) {
                    'admin' => '/admin',
                    'supervisor' => '/dosen',
                    'intern_coordinator' => '/koordinator',
                    default => '/profile',
                };
            @endphp
            <a href="{{ $dashUrl }}" class="btn-cta">Buka Dashboard →</a>
        @endauth
    </section>

    <footer>
        <p>&copy; {{ date('Y') }} MAGANGIN — Sistem Informasi Manajemen Magang. All rights reserved.</p>
    </footer>

</body>

</html>