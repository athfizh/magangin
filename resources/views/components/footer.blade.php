<footer class="bg-slate-50 text-slate-700">
    <div class="mx-auto max-w-7xl px-6 py-16">
        <div class="grid gap-10 lg:grid-cols-[1.25fr_2fr]">
            {{-- Brand --}}
            <div>
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3 no-underline">
                    <img src="{{ asset('images/logo-magangin.png') }}" alt="Logo MAGANGIN"
                        class="h-11 w-11 rounded-xl object-contain">
                    <div>
                        <p class="text-lg font-semibold tracking-tight text-slate-950">Magangin</p>
                        <p class="mt-0.5 text-xs font-medium text-slate-500">Sistem Informasi Manajemen Magang</p>
                    </div>
                </a>
                <p class="mt-5 max-w-md text-sm leading-7 text-slate-600">
                    Platform resmi Jurusan Teknologi Informasi Polinema untuk membantu mahasiswa mencari lowongan,
                    mengelola profil, dan memantau proses magang secara terarah.
                </p>
            </div>

            {{-- Menus --}}
            <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <h3 class="text-xs font-semibold uppercase tracking-wide text-slate-400">Navigasi</h3>
                    <ul class="mt-4 space-y-3">
                        <li>
                            <a href="{{ route('home') }}"
                                class="text-sm font-medium text-slate-600 transition hover:text-blue-700 no-underline">Beranda</a>
                        </li>
                        <li>
                            <a href="{{ route('lowongan.index') }}"
                                class="text-sm font-medium text-slate-600 transition hover:text-blue-700 no-underline">Cari Lowongan</a>
                        </li>
                        <li>
                            <a href="{{ route('mitra.index') }}"
                                class="text-sm font-medium text-slate-600 transition hover:text-blue-700 no-underline">Perusahaan Mitra</a>
                        </li>
                        <li>
                            <a href="{{ route('home') }}#how-it-works"
                                class="text-sm font-medium text-slate-600 transition hover:text-blue-700 no-underline">Panduan Magang</a>
                        </li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-xs font-semibold uppercase tracking-wide text-slate-400">Mahasiswa</h3>
                    <ul class="mt-4 space-y-3">
                        @auth
                            <li>
                                <a href="{{ route('profile.show') }}"
                                    class="text-sm font-medium text-slate-600 transition hover:text-blue-700 no-underline">Ringkasan Profil</a>
                            </li>
                            <li>
                                <a href="{{ route('profile.show', ['tab' => 'status']) }}"
                                    class="text-sm font-medium text-slate-600 transition hover:text-blue-700 no-underline">Status Lamaran</a>
                            </li>
                            <li>
                                <a href="{{ route('profile.show', ['tab' => 'logbooks']) }}"
                                    class="text-sm font-medium text-slate-600 transition hover:text-blue-700 no-underline">Logbooks</a>
                            </li>
                            <li>
                                <a href="{{ route('profile.edit') }}"
                                    class="text-sm font-medium text-slate-600 transition hover:text-blue-700 no-underline">Edit Profil</a>
                            </li>
                        @else
                            <li>
                                <a href="{{ route('login') }}"
                                    class="text-sm font-medium text-slate-600 transition hover:text-blue-700 no-underline">Login Mahasiswa</a>
                            </li>
                            <li>
                                <a href="{{ route('lowongan.index') }}"
                                    class="text-sm font-medium text-slate-600 transition hover:text-blue-700 no-underline">Lihat Lowongan</a>
                            </li>
                            <li>
                                <a href="{{ route('home') }}#why-us"
                                    class="text-sm font-medium text-slate-600 transition hover:text-blue-700 no-underline">Keunggulan Platform</a>
                            </li>
                        @endauth
                    </ul>
                </div>

                <div>
                    <h3 class="text-xs font-semibold uppercase tracking-wide text-slate-400">Panel Internal</h3>
                    <ul class="mt-4 space-y-3">
                        <li>
                            <a href="{{ url('/admin/login') }}"
                                class="text-sm font-medium text-slate-600 transition hover:text-blue-700 no-underline">Admin</a>
                        </li>
                        <li>
                            <a href="{{ url('/dosen/login') }}"
                                class="text-sm font-medium text-slate-600 transition hover:text-blue-700 no-underline">Dosen Pembimbing</a>
                        </li>
                        <li>
                            <a href="{{ url('/koordinator/login') }}"
                                class="text-sm font-medium text-slate-600 transition hover:text-blue-700 no-underline">Koordinator</a>
                        </li>
                        <li>
                            <a href="{{ url('/mentor/login') }}"
                                class="text-sm font-medium text-slate-600 transition hover:text-blue-700 no-underline">Mentor</a>
                        </li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-xs font-semibold uppercase tracking-wide text-slate-400">Kontak</h3>
                    <ul class="mt-4 space-y-3">
                        <li class="flex items-start gap-2 text-sm leading-6 text-slate-600">
                            <i class="ti ti-map-pin mt-0.5 text-base text-blue-700"></i>
                            <span>Jl. Soekarno-Hatta No.9, Malang</span>
                        </li>
                        <li class="flex items-center gap-2 text-sm text-slate-600">
                            <i class="ti ti-mail text-base text-blue-700"></i>
                            <span>magang@jti.polinema.ac.id</span>
                        </li>
                    </ul>

                    @auth
                        <a href="{{ route('profile.show') }}"
                            class="mt-5 inline-flex items-center justify-center rounded-lg bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-800 no-underline">
                            Buka Profil
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                            class="mt-5 inline-flex items-center justify-center rounded-lg bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-800 no-underline">
                            Masuk Mahasiswa
                        </a>
                    @endauth
                </div>
            </div>
        </div>

        <div class="mt-12 flex flex-col gap-4 border-t border-slate-200 pt-6 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-xs text-slate-500">
                &copy; {{ date('Y') }} MAGANGIN — Jurusan Teknologi Informasi, Politeknik Negeri Malang.
            </p>
            <div class="flex flex-wrap items-center gap-x-5 gap-y-2">
                <a href="{{ route('home') }}#how-it-works"
                    class="text-xs font-medium text-slate-500 transition hover:text-blue-700 no-underline">Panduan</a>
                <a href="{{ route('home') }}#why-us"
                    class="text-xs font-medium text-slate-500 transition hover:text-blue-700 no-underline">Keunggulan</a>
                <a href="{{ route('mitra.index') }}"
                    class="text-xs font-medium text-slate-500 transition hover:text-blue-700 no-underline">Mitra</a>
            </div>
        </div>
    </div>
</footer>
