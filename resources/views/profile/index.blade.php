@extends('layouts.main')

@section('title', 'Profil Mahasiswa — MAGANGIN')

@section('content')
    @php
        /** @var \App\Models\User $user */
        $user = auth()->user();
        $profile = $user->studentProfile;
        $initial = strtoupper(substr($user->username ?? 'MG', 0, 2));
        $active = $user->is_active;
        $profilePhoto = ($profile && $profile->photo_path) ? Storage::url($profile->photo_path) : null;

        $programName = function (?string $name): string {
            return match ($name) {
                'TI' => 'Teknik Informatika',
                'SIB', 'SI' => 'Sistem Informasi Bisnis',
                'MI' => 'Manajemen Informatika',
                'PPLS' => 'Pengembangan Perangkat Lunak Situs',
                default => '-',
            };
        };

        $skillsList = $profile->skills ?? [];
        if (is_string($skillsList)) {
            $skillsList = json_decode($skillsList, true) ?? [];
        }

        $tabItems = [
            'ringkasan' => [
                'label' => 'Ringkasan',
                'description' => 'Profil akademik',
                'href' => route('profile.show', ['tab' => 'ringkasan']),
            ],
            'status' => [
                'label' => 'Status Lamaran',
                'description' => 'Riwayat pendaftaran',
                'href' => route('profile.show', ['tab' => 'status']),
            ],
            'logbooks' => [
                'label' => 'Logbooks',
                'description' => 'Aktivitas magang',
                'href' => route('profile.show', ['tab' => 'logbooks']),
            ],
        ];

        $applicationStatusMap = [
            'pending' => [
                'label' => 'Menunggu Validasi',
                'badge' => 'bg-amber-50 text-amber-700 border-amber-200',
                'dot' => 'bg-amber-500',
                'accent' => 'border-l-amber-400',
                'panel' => 'bg-amber-50 text-amber-700 ring-amber-100',
                'step' => '1/3',
            ],
            'accepted' => [
                'label' => 'Diterima',
                'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                'dot' => 'bg-emerald-500',
                'accent' => 'border-l-emerald-500',
                'panel' => 'bg-emerald-50 text-emerald-700 ring-emerald-100',
                'step' => '3/3',
            ],
            'rejected' => [
                'label' => 'Ditolak',
                'badge' => 'bg-red-50 text-red-700 border-red-200',
                'dot' => 'bg-red-500',
                'accent' => 'border-l-red-500',
                'panel' => 'bg-red-50 text-red-700 ring-red-100',
                'step' => '-',
            ],
        ];

        $logbookStatusMap = [
            'draft' => ['label' => 'Draft', 'badge' => 'bg-slate-100 text-slate-700 border-slate-200', 'dot' => 'bg-slate-400'],
            'submitted' => ['label' => 'Dikirim', 'badge' => 'bg-amber-50 text-amber-700 border-amber-200', 'dot' => 'bg-amber-500'],
            'approved_by_dosen' => ['label' => 'Disetujui', 'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'dot' => 'bg-emerald-500'],
            'approved_by_mentor' => ['label' => 'Disetujui', 'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'dot' => 'bg-emerald-500'],
            'rejected' => ['label' => 'Ditolak', 'badge' => 'bg-red-50 text-red-700 border-red-200', 'dot' => 'bg-red-500'],
        ];

        $profileRows = [
            ['label' => 'Nama Lengkap', 'value' => $profile->full_name ?? '-'],
            ['label' => 'NIM', 'value' => $profile->nim ?? '-'],
            ['label' => 'Email Utama', 'value' => $profile->email ?? '-'],
            ['label' => 'Nomor WhatsApp', 'value' => $profile->no_hp ?? '-'],
            ['label' => 'Program Studi', 'value' => $programName($profile->program_studi ?? null)],
            ['label' => 'Kelas & Angkatan', 'value' => ($profile->kelas ?? '-') . ' | Angkatan ' . ($profile->angkatan ?? '-') . ' | Semester ' . ($profile->semester ?? '-')],
        ];

        $internshipRows = $activeApplication ? [
            ['label' => 'Dosen Pembimbing', 'value' => $activeApplication->lecturer->full_name ?? '-'],
            ['label' => 'Mentor Lapangan', 'value' => $activeApplication->mentor->full_name ?? '-'],
            ['label' => 'Mitra', 'value' => $activeApplication->vacancy->mitra->name ?? '-'],
            ['label' => 'Lokasi', 'value' => $activeApplication->vacancy->mitra->address ?? '-'],
            ['label' => 'Posisi', 'value' => $activeApplication->position ?? '-'],
            ['label' => 'Periode Magang', 'value' => $activeApplication->internshipPeriod->name ?? '-'],
        ] : [];

        $documentItems = [
            ['label' => 'CV ATS', 'path' => $profile->cv_path ?? null, 'empty' => 'Belum diunggah'],
            ['label' => 'KHS', 'path' => $profile->khs_path ?? null, 'empty' => 'Belum diunggah'],
            ['label' => 'Tanda Tangan', 'path' => $profile->signature_path ?? null, 'empty' => 'Belum dibuat'],
        ];

        $portfolioLinks = [
            ['label' => 'Portofolio', 'value' => $profile->portofolio_url ?? null],
            ['label' => 'LinkedIn', 'value' => $profile->linkedin_url ?? null],
            ['label' => 'GitHub', 'value' => $profile->github_url ?? null],
            ['label' => 'Dribbble', 'value' => $profile->dribbble_url ?? null],
            ['label' => 'Kaggle', 'value' => $profile->kaggle_url ?? null],
        ];
    @endphp

    <div class="min-h-screen bg-slate-50 pb-12 text-slate-900 font-['Plus_Jakarta_Sans',sans-serif]">
        <div class="mx-auto w-full max-w-7xl px-4 pt-6 sm:px-6 lg:px-8">
            {{-- Hero --}}
            <section class="relative overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div
                    class="absolute inset-0 opacity-[0.38] [background-image:linear-gradient(#dbeafe_1px,transparent_1px),linear-gradient(90deg,#dbeafe_1px,transparent_1px)] [background-size:28px_28px]">
                </div>
                <div class="absolute right-0 top-0 h-52 w-52 rounded-full bg-blue-100 blur-3xl"></div>

                <div class="relative z-10 grid gap-6 px-5 py-6 sm:px-7 lg:grid-cols-[1fr_auto] lg:px-8 lg:py-8">
                    <div class="flex flex-col gap-5 sm:flex-row sm:items-center">
                        <div class="relative shrink-0">
                            <div
                                class="flex h-24 w-24 items-center justify-center overflow-hidden rounded-2xl bg-blue-700 text-2xl font-semibold text-white shadow-sm ring-4 ring-blue-50">
                                @if($profilePhoto)
                                    <img src="{{ $profilePhoto }}" alt="Foto profil" class="h-full w-full object-cover">
                                @else
                                    {{ $initial }}
                                @endif
                            </div>
                            <span
                                class="absolute -bottom-1 -right-1 flex h-7 w-7 items-center justify-center rounded-full border-4 border-white {{ $active ? 'bg-emerald-500' : 'bg-slate-300' }}"
                                aria-label="{{ $active ? 'Akun aktif' : 'Akun tidak aktif' }}"></span>
                        </div>

                        <div class="min-w-0">
                            <div class="mb-3 flex flex-wrap items-center gap-2">
                                <span
                                    class="inline-flex items-center rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-blue-700 ring-1 ring-blue-100">
                                    Mahasiswa
                                </span>
                                <span
                                    class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-3 py-1 text-xs font-semibold text-slate-600">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $active ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                    {{ $active ? 'Akun Aktif' : 'Akun Nonaktif' }}
                                </span>
                            </div>
                            <h1 class="truncate text-2xl font-semibold tracking-tight text-slate-950 sm:text-3xl">
                                {{ $profile->full_name ?? $user->username }}
                            </h1>
                            <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-2 text-sm font-medium text-slate-600">
                                <span>{{ $profile->nim ?? $user->username }}</span>
                                <span class="hidden h-1 w-1 rounded-full bg-slate-300 sm:block"></span>
                                <span>{{ $programName($profile->program_studi ?? null) }}</span>
                                <span class="hidden h-1 w-1 rounded-full bg-slate-300 sm:block"></span>
                                <span>Semester {{ $profile->semester ?? '-' }}</span>
                                <span class="hidden h-1 w-1 rounded-full bg-slate-300 sm:block"></span>
                                <span>Angkatan {{ $profile->angkatan ?? '-' }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row lg:flex-col lg:justify-center">
                        <a href="{{ route('profile.edit') }}"
                            class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-100">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 20h9" />
                                <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5Z" />
                            </svg>
                            Ubah Profil
                        </a>
                        <div class="grid grid-cols-[auto_1fr] gap-3 sm:flex lg:grid lg:grid-cols-[auto_1fr]">
                            <a href="{{ route('profile.settings') }}"
                                class="inline-flex h-11 w-11 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-700 transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-100"
                                aria-label="Pengaturan akun" title="Pengaturan akun">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.38a2 2 0 0 0-.73-2.73l-.15-.09a2 2 0 0 1-1-1.74v-.51a2 2 0 0 1 1-1.72l.15-.1a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2Z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="inline-flex h-11 w-full items-center justify-center gap-2 rounded-lg border border-red-200 bg-white px-4 text-sm font-semibold text-red-600 transition hover:bg-red-50">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                        <path d="m16 17 5-5-5-5" />
                                        <path d="M21 12H9" />
                                    </svg>
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Tabs --}}
            <div class="mt-6 overflow-x-auto rounded-2xl border border-slate-200 bg-white p-2 shadow-sm">
                <div class="grid min-w-[620px] grid-cols-3 gap-2">
                    @foreach($tabItems as $key => $item)
                        <a href="{{ $item['href'] }}"
                            class="rounded-xl px-4 py-3 transition {{ $tab === $key ? 'bg-blue-700 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-50 hover:text-blue-700' }}">
                            <span class="block text-sm font-semibold">{{ $item['label'] }}</span>
                            <span class="mt-0.5 block text-xs {{ $tab === $key ? 'text-blue-100' : 'text-slate-400' }}">{{ $item['description'] }}</span>
                        </a>
                    @endforeach
                </div>
            </div>

            @if(session('success'))
                <div class="mt-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mt-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Content --}}
            <div class="mt-6">
                @if($tab === 'ringkasan')
                    <div class="grid gap-6 lg:grid-cols-[1fr_360px]">
                        <main class="space-y-6">
                            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                                <div class="mb-5 flex items-start gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-700">
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M18 20a6 6 0 0 0-12 0" />
                                            <circle cx="12" cy="10" r="4" />
                                        </svg>
                                    </div>
                                    <div>
                                        <h2 class="text-base font-semibold text-slate-950">Informasi Pribadi & Akademik</h2>
                                        <p class="mt-1 text-sm leading-6 text-slate-500">Identitas utama mahasiswa dan status
                                            akademik yang digunakan dalam proses magang.</p>
                                    </div>
                                </div>

                                <div class="grid gap-3 sm:grid-cols-2">
                                    @foreach($profileRows as $row)
                                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">{{ $row['label'] }}</p>
                                            <p class="mt-2 break-words text-sm font-semibold leading-6 text-slate-900">{{ $row['value'] }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            </section>

                            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                                <div class="mb-5 flex items-start gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-700">
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z" />
                                            <path d="M14 2v6h6" />
                                        </svg>
                                    </div>
                                    <div>
                                        <h2 class="text-base font-semibold text-slate-950">Dokumen Pendukung</h2>
                                        <p class="mt-1 text-sm leading-6 text-slate-500">Berkas yang dipakai untuk validasi
                                            profil dan kebutuhan pendaftaran magang.</p>
                                    </div>
                                </div>

                                <div class="grid gap-4 md:grid-cols-3">
                                    @foreach($documentItems as $item)
                                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                                            <div class="mb-4 flex items-center justify-between gap-3">
                                                <p class="text-sm font-semibold text-slate-950">{{ $item['label'] }}</p>
                                                <span
                                                    class="h-2.5 w-2.5 rounded-full {{ $item['path'] ? 'bg-emerald-500' : 'bg-slate-300' }}"></span>
                                            </div>
                                            @if($item['path'])
                                                <a href="{{ Storage::url($item['path']) }}" target="_blank" rel="noopener noreferrer"
                                                    class="inline-flex items-center gap-2 rounded-lg bg-white px-3 py-2 text-sm font-semibold text-blue-700 ring-1 ring-slate-200 transition hover:bg-blue-50">
                                                    Lihat Berkas
                                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                        aria-hidden="true">
                                                        <path d="M15 3h6v6" />
                                                        <path d="M10 14 21 3" />
                                                        <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" />
                                                    </svg>
                                                </a>
                                            @else
                                                <p class="text-sm text-slate-500">{{ $item['empty'] }}</p>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </section>

                            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                                <div class="mb-5 flex items-start gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-700">
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M12 2v20" />
                                            <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7H14a3.5 3.5 0 0 1 0 7H6" />
                                        </svg>
                                    </div>
                                    <div>
                                        <h2 class="text-base font-semibold text-slate-950">Keahlian & Tautan Profesional</h2>
                                        <p class="mt-1 text-sm leading-6 text-slate-500">Kemampuan dan profil eksternal yang
                                            dapat mendukung seleksi magang.</p>
                                    </div>
                                </div>

                                <div class="grid gap-5 lg:grid-cols-2">
                                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                                        <p class="mb-3 text-sm font-semibold text-slate-950">Keahlian Mahasiswa</p>
                                        <div class="flex flex-wrap gap-2">
                                            @if(is_array($skillsList) && count($skillsList) > 0)
                                                @foreach($skillsList as $skill)
                                                    <span
                                                        class="rounded-lg border border-blue-100 bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700">{{ $skill }}</span>
                                                @endforeach
                                            @else
                                                <span class="text-sm text-slate-500">Belum ada skill yang ditambahkan.</span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                                        <p class="mb-3 text-sm font-semibold text-slate-950">Tautan Profesional</p>
                                        <div class="grid gap-2">
                                            @foreach($portfolioLinks as $link)
                                                <div class="flex items-center justify-between gap-3 rounded-lg bg-white px-3 py-2 ring-1 ring-slate-200">
                                                    <span class="text-sm font-medium text-slate-600">{{ $link['label'] }}</span>
                                                    @if($link['value'])
                                                        <a href="{{ $link['value'] }}" target="_blank" rel="noopener noreferrer"
                                                            class="text-sm font-semibold text-blue-700 hover:underline">Buka</a>
                                                    @else
                                                        <span class="text-sm text-slate-400">Kosong</span>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </section>
                        </main>

                        <aside class="space-y-6 lg:sticky lg:top-24 lg:self-start">
                            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                                <div class="mb-5 flex items-start gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-700">
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                                            <path d="m3.3 7 8.7 5 8.7-5" />
                                            <path d="M12 22V12" />
                                        </svg>
                                    </div>
                                    <div>
                                        <h2 class="text-base font-semibold text-slate-950">Informasi Magang</h2>
                                        <p class="mt-1 text-sm leading-6 text-slate-500">Penempatan aktif mahasiswa.</p>
                                    </div>
                                </div>

                                @if($activeApplication)
                                    <div class="grid gap-3">
                                        @foreach($internshipRows as $row)
                                            <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">{{ $row['label'] }}</p>
                                                <p class="mt-2 break-words text-sm font-semibold leading-6 text-slate-900">{{ $row['value'] }}</p>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50 px-4 py-8 text-center">
                                        <p class="text-sm font-semibold text-slate-800">Belum ada magang aktif</p>
                                        <p class="mt-1 text-xs leading-5 text-slate-500">Penempatan aktif akan tampil setelah
                                            lamaran diterima.</p>
                                    </div>
                                @endif
                            </section>
                        </aside>
                    </div>
                @elseif($tab === 'status')
                    <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <div class="flex flex-col gap-5 border-b border-slate-100 p-5 sm:p-6 lg:flex-row lg:items-center lg:justify-between">
                            <div class="flex items-start gap-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-700">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5.586a1 1 0 0 1 .707.293l5.414 5.414a1 1 0 0 1 .293.707V19a2 2 0 0 1-2 2Z" />
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="text-base font-semibold text-slate-950">Riwayat Lamaran</h2>
                                    <p class="mt-1 text-sm leading-6 text-slate-500">Pantau setiap lamaran magang berdasarkan
                                        periode dan status validasi.</p>
                                </div>
                            </div>

                            <form method="GET" action="{{ route('profile.show') }}" class="grid gap-3 sm:grid-cols-2 lg:min-w-[420px]">
                                <input type="hidden" name="tab" value="status">
                                <select name="period_id" onchange="this.form.submit()"
                                    class="rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-blue-700 focus:ring-4 focus:ring-blue-100">
                                    <option value="">Semua Periode</option>
                                    @foreach($periods as $p)
                                        <option value="{{ $p->id }}" {{ request('period_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                                    @endforeach
                                </select>
                                <select name="filter_status" onchange="this.form.submit()"
                                    class="rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-blue-700 focus:ring-4 focus:ring-blue-100">
                                    <option value="">Semua Status</option>
                                    <option value="pending" {{ request('filter_status') === 'pending' ? 'selected' : '' }}>Menunggu Validasi</option>
                                    <option value="accepted" {{ request('filter_status') === 'accepted' ? 'selected' : '' }}>Diterima</option>
                                    <option value="rejected" {{ request('filter_status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                                </select>
                            </form>
                        </div>

                        <div class="p-5 sm:p-6">
                            <div class="grid gap-4">
                                @forelse($applications as $app)
                                    @php
                                        $statusInfo = $applicationStatusMap[$app->status] ?? $applicationStatusMap['pending'];
                                        $lecturer = $app->lecturer;
                                        $lecturerSkills = $lecturer?->skills ?? [];
                                        if (is_string($lecturerSkills)) {
                                            $lecturerSkills = json_decode($lecturerSkills, true) ?? [];
                                        }
                                    @endphp
                                    <article
                                        class="rounded-2xl border border-l-4 border-slate-200 {{ $statusInfo['accent'] }} bg-slate-50 p-5 transition hover:border-blue-200 hover:bg-white hover:shadow-sm">
                                        <div class="min-w-0">
                                            <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                                                <div class="min-w-0">
                                                    <div class="flex flex-wrap items-center gap-2">
                                                        <span
                                                            class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1 text-xs font-semibold {{ $statusInfo['badge'] }}">
                                                            <span class="h-1.5 w-1.5 rounded-full {{ $statusInfo['dot'] }}"></span>
                                                            {{ $statusInfo['label'] }}
                                                        </span>
                                                        <span class="text-xs font-medium text-slate-500">
                                                            Lamar {{ $app->applied_at ? $app->applied_at->format('d M Y') : '-' }}
                                                        </span>
                                                    </div>
                                                    <h3 class="mt-3 text-lg font-semibold text-slate-950">
                                                        {{ $app->vacancy->mitra->name ?? '-' }}
                                                    </h3>
                                                    <p class="mt-1 text-sm font-medium text-blue-700">{{ $app->position ?? 'Posisi Umum' }}</p>
                                                </div>
                                                <div class="flex shrink-0 items-center gap-2 rounded-xl px-3 py-2 text-sm font-semibold ring-1 {{ $statusInfo['panel'] }}">
                                                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-white/80 text-xs">
                                                        {{ $statusInfo['step'] }}
                                                    </span>
                                                    <div>
                                                        <p>{{ $statusInfo['label'] }}</p>
                                                        <p class="mt-0.5 text-xs font-medium opacity-80">
                                                            @if($app->status === 'pending')
                                                                Lamaran sedang menunggu proses validasi.
                                                            @elseif($app->status === 'accepted')
                                                                Lamaran sudah diterima dan data pembimbing dapat dilihat.
                                                            @else
                                                                Lamaran tidak diterima pada proses validasi.
                                                            @endif
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                                @if($app->status === 'rejected' && filled($app->notes))
                                                    <div class="mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3">
                                                        <div class="flex items-start gap-3">
                                                            <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white text-red-600 ring-1 ring-red-100">
                                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                                    stroke-linejoin="round" aria-hidden="true">
                                                                    <path d="M12 9v4" />
                                                                    <path d="M12 17h.01" />
                                                                    <path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z" />
                                                                </svg>
                                                            </div>
                                                            <div class="min-w-0">
                                                                <p class="text-sm font-semibold text-red-800">Catatan Penolakan</p>
                                                                <p class="mt-1 whitespace-pre-line break-words text-sm leading-6 text-red-700">{{ $app->notes }}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif
                                                <div class="mt-4 grid gap-3 text-sm text-slate-600 sm:grid-cols-2 xl:grid-cols-4">
                                                    <div class="rounded-xl bg-white px-4 py-3 ring-1 ring-slate-200">
                                                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Periode</p>
                                                        <p class="mt-1 font-semibold text-slate-800">{{ $app->internshipPeriod->name ?? '-' }}</p>
                                                    </div>
                                                    <div class="group relative rounded-xl bg-white px-4 py-3 ring-1 ring-slate-200 transition hover:ring-blue-200 focus-within:ring-blue-200"
                                                        tabindex="0">
                                                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Dosen Pembimbing</p>
                                                        <p class="mt-1 font-semibold text-slate-800">{{ $lecturer->full_name ?? '-' }}</p>

                                                        @if($lecturer)
                                                            <div
                                                                class="pointer-events-none absolute left-0 top-full z-30 mt-3 w-[min(22rem,calc(100vw-3rem))] translate-y-1 rounded-xl border border-slate-200 bg-white p-4 text-left opacity-0 shadow-xl ring-1 ring-slate-900/5 transition duration-150 group-hover:pointer-events-auto group-hover:translate-y-0 group-hover:opacity-100 group-focus-within:pointer-events-auto group-focus-within:translate-y-0 group-focus-within:opacity-100">
                                                                <div class="flex items-start gap-3">
                                                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-sm font-semibold text-blue-700">
                                                                        {{ strtoupper(substr($lecturer->full_name ?? 'D', 0, 1)) }}
                                                                    </div>
                                                                    <div class="min-w-0">
                                                                        <p class="truncate text-sm font-semibold text-slate-950">{{ $lecturer->full_name }}</p>
                                                                        <p class="mt-0.5 text-xs font-medium text-slate-500">Dosen Pembimbing</p>
                                                                    </div>
                                                                </div>

                                                                <div class="mt-4 grid gap-2 text-xs text-slate-600">
                                                                    <div class="flex items-start justify-between gap-3">
                                                                        <span class="font-medium text-slate-400">NIP</span>
                                                                        <span class="text-right font-semibold text-slate-800">{{ $lecturer->nip ?? '-' }}</span>
                                                                    </div>
                                                                    <div class="flex items-start justify-between gap-3">
                                                                        <span class="font-medium text-slate-400">Program Studi</span>
                                                                        <span class="text-right font-semibold text-slate-800">{{ $programName($lecturer->program_studi ?? null) }}</span>
                                                                    </div>
                                                                    <div class="flex items-start justify-between gap-3">
                                                                        <span class="font-medium text-slate-400">Telepon</span>
                                                                        <span class="text-right font-semibold text-slate-800">{{ $lecturer->phone ?? '-' }}</span>
                                                                    </div>
                                                                </div>

                                                                <div class="mt-4 border-t border-slate-100 pt-3">
                                                                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Keahlian</p>
                                                                    <div class="mt-2 flex flex-wrap gap-1.5">
                                                                        @forelse($lecturerSkills as $skill)
                                                                            <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-700">{{ $skill }}</span>
                                                                        @empty
                                                                            <span class="text-xs font-medium text-slate-500">Belum ada data keahlian.</span>
                                                                        @endforelse
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <div class="rounded-xl bg-white px-4 py-3 ring-1 ring-slate-200">
                                                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Mentor</p>
                                                        <p class="mt-1 font-semibold text-slate-800">{{ $app->mentor->full_name ?? '-' }}</p>
                                                    </div>
                                                    <div class="rounded-xl bg-white px-4 py-3 ring-1 ring-slate-200">
                                                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Status</p>
                                                        <p class="mt-1 font-semibold text-slate-800">{{ $statusInfo['label'] }}</p>
                                                    </div>
                                                </div>
                                        </div>
                                    </article>
                                @empty
                                    <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50 px-5 py-14 text-center">
                                        <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-white text-slate-400 ring-1 ring-slate-200">
                                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                stroke-width="1.5" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5.586a1 1 0 0 1 .707.293l5.414 5.414a1 1 0 0 1 .293.707V19a2 2 0 0 1-2 2Z" />
                                            </svg>
                                        </div>
                                        <h3 class="text-sm font-semibold text-slate-900">Belum ada data lamaran</h3>
                                        <p class="mt-1 text-sm text-slate-500">Anda belum melamar lowongan magang atau tidak
                                            ada data yang sesuai dengan filter.</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </section>
                @elseif($tab === 'logbooks')
                    <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <div class="flex flex-col gap-5 border-b border-slate-100 p-5 sm:p-6 lg:flex-row lg:items-center lg:justify-between">
                            <div class="flex items-start gap-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-700">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="text-base font-semibold text-slate-950">Logbooks Magang</h2>
                                    <p class="mt-1 text-sm leading-6 text-slate-500">Catat aktivitas harian, pantau approval,
                                        dan buka detail laporan mingguan.</p>
                                </div>
                            </div>
                            @if($canCreateLogbook)
                                <a href="{{ route('profile.logbooks.create') }}"
                                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-100">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                                        aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                                    </svg>
                                    Buat Logbook
                                </a>
                            @endif
                        </div>

                        <form method="GET" action="{{ route('profile.show') }}"
                            class="grid gap-4 border-b border-slate-100 bg-slate-50 p-5 sm:grid-cols-2 lg:grid-cols-[1fr_1fr_auto] lg:p-6">
                            <input type="hidden" name="tab" value="logbooks">
                            <div>
                                <label class="mb-2 block text-xs font-semibold uppercase tracking-wide text-slate-400">Periode</label>
                                <select name="period_id"
                                    class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-blue-700 focus:ring-4 focus:ring-blue-100">
                                    <option value="">Semua Periode</option>
                                    @foreach($periods as $period)
                                        <option value="{{ $period->id }}" {{ request('period_id') == $period->id ? 'selected' : '' }}>
                                            {{ $period->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="mb-2 block text-xs font-semibold uppercase tracking-wide text-slate-400">Status</label>
                                <select name="filter_status"
                                    class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-blue-700 focus:ring-4 focus:ring-blue-100">
                                    <option value="">Semua Status</option>
                                    <option value="draft" {{ request('filter_status') === 'draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="submitted" {{ request('filter_status') === 'submitted' ? 'selected' : '' }}>Dikirim</option>
                                    <option value="approved_by_dosen" {{ request('filter_status') === 'approved_by_dosen' ? 'selected' : '' }}>Disetujui</option>
                                    <option value="rejected" {{ request('filter_status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                                </select>
                            </div>
                            <div class="flex items-end gap-2 sm:col-span-2 lg:col-span-1">
                                <button type="submit"
                                    class="inline-flex flex-1 items-center justify-center rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800 lg:flex-none">
                                    Filter
                                </button>
                                <a href="{{ route('profile.show', ['tab' => 'logbooks']) }}"
                                    class="inline-flex flex-1 items-center justify-center rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 lg:flex-none">
                                    Reset
                                </a>
                            </div>
                        </form>

                        <div class="p-5 sm:p-6">
                            @if($logbooks->isEmpty())
                                <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50 px-5 py-14 text-center">
                                    <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-white text-slate-400 ring-1 ring-slate-200">
                                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                            stroke-width="1.5" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                        </svg>
                                    </div>
                                    <h3 class="text-sm font-semibold text-slate-900">Belum ada logbook</h3>
                                    <p class="mt-1 text-sm text-slate-500">Mulai catat aktivitas magang dengan membuat
                                        logbook baru.</p>
                                </div>
                            @else
                                <div class="grid gap-4">
                                    @foreach($logbooks as $logbook)
                                        @php
                                            $s = $logbookStatusMap[$logbook->status] ?? $logbookStatusMap['draft'];
                                            $preview = $logbook->activities->take(2);
                                            $remaining = $logbook->activities->count() - 2;
                                        @endphp
                                        <a href="{{ route('profile.logbooks.show', $logbook->id) }}"
                                            class="group block rounded-2xl border border-slate-200 bg-slate-50 p-5 transition hover:border-blue-200 hover:bg-white hover:shadow-sm">
                                            <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                                                <div class="min-w-0 flex-1">
                                                    <div class="flex flex-wrap items-center gap-2">
                                                        <span
                                                            class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1 text-xs font-semibold {{ $s['badge'] }}">
                                                            <span class="h-1.5 w-1.5 rounded-full {{ $s['dot'] }}"></span>
                                                            {{ $s['label'] }}
                                                        </span>
                                                        <span class="text-xs font-semibold text-slate-500">
                                                            {{ $logbook->activities->count() }} aktivitas
                                                        </span>
                                                    </div>
                                                    <h3 class="mt-4 text-base font-semibold text-slate-950">
                                                        {{ $logbook->start_date->isoFormat('D MMM YYYY') }}
                                                        <span class="text-slate-400">s.d.</span>
                                                        {{ $logbook->end_date->isoFormat('D MMM YYYY') }}
                                                    </h3>

                                                    @if($preview->isNotEmpty())
                                                        <div class="mt-4 grid gap-2">
                                                            @foreach($preview as $activity)
                                                                <div class="grid gap-1 rounded-xl bg-white px-4 py-3 ring-1 ring-slate-200 sm:grid-cols-[120px_1fr]">
                                                                    <span class="text-xs font-semibold text-slate-500">
                                                                        {{ \Carbon\Carbon::parse($activity->date)->isoFormat('ddd, D MMM') }}
                                                                    </span>
                                                                    <span class="line-clamp-1 text-sm font-medium text-slate-700">{{ $activity->activity ?: '-' }}</span>
                                                                </div>
                                                            @endforeach
                                                            @if($remaining > 0)
                                                                <p class="text-xs font-medium text-slate-500">+{{ $remaining }} aktivitas lainnya</p>
                                                            @endif
                                                        </div>
                                                    @else
                                                        <p class="mt-4 text-sm italic text-slate-500">Belum ada entri aktivitas.</p>
                                                    @endif
                                                </div>

                                                <div class="grid gap-2 sm:grid-cols-2 lg:w-56 lg:grid-cols-1">
                                                    @if($logbook->status != "draft")
                                                    <div class="flex items-center gap-2 rounded-xl bg-white px-3 py-2 ring-1 ring-slate-200">
                                                        <svg class="h-5 w-5 {{ $logbook->dosen_approved_at ? 'text-emerald-500' : 'text-slate-300' }}"
                                                            fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                            stroke-width="2" aria-hidden="true">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                                        </svg>
                                                        <span class="text-xs font-semibold text-slate-600">Dosen Pembimbing</span>
                                                    </div>
                                                    <div class="flex items-center gap-2 rounded-xl bg-white px-3 py-2 ring-1 ring-slate-200">
                                                        <svg class="h-5 w-5 {{ $logbook->mentor_approved_at ? 'text-emerald-500' : 'text-slate-300' }}"
                                                            fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                            stroke-width="2" aria-hidden="true">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                                        </svg>
                                                        <span class="text-xs font-semibold text-slate-600">Mentor</span>
                                                    </div>
                                                    @endif
                                                    <div class="flex items-center justify-end gap-2 rounded-xl bg-blue-50 px-3 py-2 text-blue-700 ring-1 ring-blue-100 sm:col-span-2 lg:col-span-1 lg:bg-transparent lg:ring-0">
                                                        <span class="text-sm font-semibold">Detail</span>
                                                        <svg class="h-5 w-5 transition group-hover:translate-x-0.5" fill="none"
                                                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                                                            aria-hidden="true">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7" />
                                                        </svg>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </section>
                @endif
            </div>
        </div>
    </div>
@endsection
