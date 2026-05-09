<footer class="bg-blue-800 text-white">

    {{-- ── Top section ── --}}
    <div class="max-w-[1400px] mx-auto px-6 md:px-12 lg:px-20 pt-16 pb-12">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 lg:gap-12">

            {{-- Col 1: Brand --}}
            <div class="lg:col-span-1">
                <a href="{{ route('home') }}" class="text-2xl font-extrabold tracking-tight text-white no-underline">
                    MAGANGIN.
                </a>
                <p class="mt-4 text-sm text-blue-200 leading-relaxed max-w-xs">
                    Platform resmi manajemen magang Jurusan Teknologi Informasi Polinema. Menghubungkan mahasiswa dengan
                    peluang karier terbaik.
                </p>

                {{-- Social links --}}
                <div class="flex items-center gap-3 mt-6">
                    <a href="#" aria-label="Instagram MAGANGIN"
                        class="w-9 h-9 rounded-xl bg-white/10 hover:bg-blue-600 flex items-center justify-center transition-colors duration-200 no-underline">
                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                        </svg>
                    </a>
                    <a href="#" aria-label="LinkedIn MAGANGIN"
                        class="w-9 h-9 rounded-xl bg-white/10 hover:bg-blue-600 flex items-center justify-center transition-colors duration-200 no-underline">
                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z" />
                        </svg>
                    </a>
                    <a href="#" aria-label="YouTube MAGANGIN"
                        class="w-9 h-9 rounded-xl bg-white/10 hover:bg-blue-600 flex items-center justify-center transition-colors duration-200 no-underline">
                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z" />
                        </svg>
                    </a>
                </div>
            </div>

            {{-- Col 2: Navigasi --}}
            <div>
                <h3 class="text-xs font-semibold tracking-widest uppercase text-blue-300 mb-5">Navigasi</h3>
                <ul class="space-y-3">
                    <li>
                        <a href="{{ route('home') }}"
                            class="text-sm text-blue-100 hover:text-white transition-colors no-underline">Beranda</a>
                    </li>
                    <li>
                        <a href="{{ route('lowongan.index') }}"
                            class="text-sm text-blue-100 hover:text-white transition-colors no-underline">Cari Lowongan</a>
                    </li>
                    <li>
                        <a href="{{ route('mitra.index') }}"
                            class="text-sm text-blue-100 hover:text-white transition-colors no-underline">List Perusahaan</a>
                    </li>
                    <li>
                        <a href="{{ route('home') }}#how-it-works"
                            class="text-sm text-blue-100 hover:text-white transition-colors no-underline">Cara Mendaftar</a>
                    </li>
                </ul>
            </div>

            {{-- Col 3: Mahasiswa --}}
            <div>
                <h3 class="text-xs font-semibold tracking-widest uppercase text-blue-300 mb-5">Mahasiswa</h3>
                <ul class="space-y-3">
                    <li>
                        @auth
                            <a href="{{ route('profile.show') }}"
                                class="text-sm text-blue-100 hover:text-white transition-colors no-underline">Profil Saya</a>
                        @else
                            <a href="{{ route('login') }}"
                                class="text-sm text-blue-100 hover:text-white transition-colors no-underline">Login Akun JTI</a>
                        @endauth
                    </li>
                    <li>
                        <a href="#"
                            class="text-sm text-blue-100 hover:text-white transition-colors no-underline">Status Lamaran</a>
                    </li>
                    <li>
                        <a href="#"
                            class="text-sm text-blue-100 hover:text-white transition-colors no-underline">Logbook Magang</a>
                    </li>
                </ul>
            </div>

            {{-- Col 4: Kontak & CTA --}}
            <div>
                <h3 class="text-xs font-semibold tracking-widest uppercase text-blue-300 mb-5">Kontak</h3>
                <ul class="space-y-3 mb-7">
                    <li class="flex items-start gap-2.5 text-sm text-blue-100">
                        <svg class="w-4 h-4 mt-0.5 shrink-0 text-blue-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.242-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        Jl. Soekarno-Hatta No.9, Malang, Jawa Timur
                    </li>
                    <li class="flex items-center gap-2.5 text-sm text-blue-100">
                        <svg class="w-4 h-4 shrink-0 text-blue-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        magang@jti.polinema.ac.id
                    </li>
                </ul>

                {{-- CTA button --}}
                <a href="{{ route('login') }}"
                    class="inline-flex items-center gap-2 px-5 py-2.5 bg-white text-blue-700 text-sm font-semibold rounded-xl transition-colors duration-200 no-underline">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                    </svg>
                    Mulai Sekarang
                </a>
            </div>

        </div>
    </div>

    {{-- ── Divider ── --}}
    <div class="border-t border-white/10">
        <div class="max-w-[1400px] mx-auto px-6 md:px-12 lg:px-20 py-6 flex flex-col sm:flex-row items-center justify-between gap-3">
            <p class="text-xs text-blue-300 text-center sm:text-left">
                &copy; {{ date('Y') }} MAGANGIN — Jurusan Teknologi Informasi, Politeknik Negeri Malang.
            </p>
            <div class="flex items-center gap-5">
                <a href="#" class="text-xs text-blue-300 hover:text-white transition-colors no-underline">Kebijakan
                    Privasi</a>
                <a href="#" class="text-xs text-blue-300 hover:text-white transition-colors no-underline">Syarat &
                    Ketentuan</a>
            </div>
        </div>
    </div>

</footer>
