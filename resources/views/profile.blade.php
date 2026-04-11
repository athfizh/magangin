{{--
| resources/views/profile.blade.php
| Halaman profil mahasiswa — desain mirip Dribbble
| Route: GET /profile (middleware: auth, role:student)
--}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Profil Saya — MAGANGIN">
    <title>Profil Saya — MAGANGIN</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="{{ asset("css/profile.css") }}">
</head>

<body>

    @php
        /** @var \App\Models\User $user */
        $user = auth()->user();
        $initial = strtoupper(substr($user->username, 0, 2));
        $active = $user->is_active;
    @endphp

    {{-- Navbar --}}
    @include('components.navbar')

    {{-- ══════════════════════
    PROFILE HERO
    ══════════════════════ --}}
    <section class="profile-hero">
        <div class="hero-inner">

            {{-- Avatar --}}
            <div class="avatar-wrap">
                <div class="avatar">{{ $initial }}</div>
                @if($active)
                    <div class="avatar-status-dot"></div>
                @endif
            </div>

            <div class="profile-info">
                {{-- Nama & meta --}}
                <div class="profile-name">{{ $user->username }}</div>

                <div class="profile-meta">
                    <span>Semester 5</span>
                    <span class="profile-meta-sep"></span>
                    <span>D-IV Teknik Informatika</span>
                </div>

                {{-- Actions --}}
                <div class="profile-actions">
                    <button class="btn btn-primary">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                        </svg>
                        Edit Profil
                    </button>
                    <button class="btn btn-outline">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="1" />
                            <circle cx="19" cy="12" r="1" />
                            <circle cx="5" cy="12" r="1" />
                        </svg>
                        Lainnya
                    </button>
                </div>
            </div>



            {{-- Stats strip --}}
            <!-- <div class="stats-strip">
                <div class="stat-item">
                    <div class="stat-num">0</div>
                    <div class="stat-label">Laporan</div>
                </div>
                <div class="stat-item">
                    <div class="stat-num">0</div>
                    <div class="stat-label">Hari Magang</div>
                </div>
                <div class="stat-item">
                    <div class="stat-num">—</div>
                    <div class="stat-label">Nilai</div>
                </div>
            </div> -->

        </div>
    </section>

    {{-- ══════════════════════
    TABS
    ══════════════════════ --}}
    <div class="tabs-bar">
        <a href="{{ route('profile') }}" class="tab active">Ringkasan</a>
        <a href="#" class="tab">Laporan Magang</a>
        <a href="#" class="tab">Jadwal</a>
        <a href="#" class="tab">Notifikasi</a>
    </div>

    {{-- ══════════════════════
    CONTENT
    ══════════════════════ --}}
    <div class="content-area">

        {{-- Kolom kiri --}}
        <div>
            {{-- Informasi Akun --}}
            <div class="card">
                <div class="card-heading">Informasi Akun</div>

                <div class="info-row">
                    <span class="info-key">Username</span>
                    <span class="info-val">{{ $user->username }}</span>
                </div>

                <div class="info-row">
                    <span class="info-key">Role</span>
                    <span class="badge badge-blue">Mahasiswa</span>
                </div>

                <div class="info-row">
                    <span class="info-key">Status Akun</span>
                    @if($active)
                        <span class="badge badge-green">Aktif</span>
                    @else
                        <span class="badge badge-red">Nonaktif</span>
                    @endif
                </div>

                <div class="info-row">
                    <span class="info-key">Bergabung sejak</span>
                    <span class="info-val">
                        {{ $user->created_at?->translatedFormat('d F Y') ?? '-' }}
                    </span>
                </div>

                <div class="info-row">
                    <span class="info-key">Terakhir diperbarui</span>
                    <span class="info-val">
                        {{ $user->updated_at?->translatedFormat('d F Y') ?? '-' }}
                    </span>
                </div>
            </div>

            {{-- Aktivitas Terkini --}}
            <div class="card">
                <div class="card-heading">Aktivitas Terkini</div>
                <div class="empty-state">
                    <div class="empty-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#9CA3AF" stroke-width="1.5"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                            <polyline points="14 2 14 8 20 8" />
                            <line x1="16" y1="13" x2="8" y2="13" />
                            <line x1="16" y1="17" x2="8" y2="17" />
                            <polyline points="10 9 9 9 8 9" />
                        </svg>
                    </div>
                    <div class="empty-text">Belum ada aktivitas</div>
                    <div class="empty-sub">Laporan dan logbook kamu akan muncul di sini</div>
                </div>
            </div>
        </div>

        {{-- Kolom kanan (sidebar) --}}
        <div style="display: flex; flex-direction: column; gap: 1rem;">

            {{-- Status Magang --}}
            <div class="card">
                <div class="card-heading">Status Magang</div>
                <div class="sidebar-item">
                    <span class="sidebar-item-label">Periode berjalan</span>
                    <span class="sidebar-item-val muted">Belum Mulai</span>
                </div>
            </div>

            {{-- Dosen Pembimbing --}}
            <div class="card">
                <div class="card-heading">Dosen Pembimbing</div>
                <div class="sidebar-item">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#D1D5DB" stroke-width="1.5"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                    </svg>
                    <span class="sidebar-item-val muted">Belum ditentukan</span>
                </div>
            </div>

            {{-- Tempat Magang --}}
            <div class="card">
                <div class="card-heading">Tempat Magang</div>
                <div class="sidebar-item">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#D1D5DB" stroke-width="1.5"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                        <polyline points="9 22 9 12 15 12 15 22" />
                    </svg>
                    <span class="sidebar-item-val muted">Belum terdaftar</span>
                </div>
            </div>

            {{-- Logout --}}
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                        <polyline points="16 17 21 12 16 7" />
                        <line x1="21" y1="12" x2="9" y2="12" />
                    </svg>
                    Keluar dari Akun
                </button>
            </form>

        </div>
    </div>

</body>

</html>