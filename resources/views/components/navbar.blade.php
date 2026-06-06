<nav class="sticky top-0 z-50 border-b border-slate-100 bg-white/95 backdrop-blur">
    <div class="relative mx-auto flex h-16 max-w-[1200px] items-center justify-between px-4 sm:px-6 lg:px-0">

        {{-- Logo --}}
        <a href="{{ route('home') }}" class="flex items-center gap-2.5 no-underline shrink-0">
            <img src="{{ asset('images/logo-magangin.png') }}" alt="Logo MAGANGIN"
                class="h-9 w-9 object-contain sm:h-10 sm:w-10">
            <span class="hidden text-xl font-semibold tracking-tight text-slate-950 sm:inline">
                Magangin
            </span>
        </a>

        {{-- Menu tengah (desktop) --}}
        <div class="hidden md:flex items-center gap-12 absolute left-1/2 -translate-x-1/2">

            @php
            $currentRoute = request()->routeIs('home') ? 'home'
                : (request()->routeIs('lowongan.*') ? 'lowongan'
                    : (request()->routeIs('mitra.*') ? 'perusahaan' : ''));
        @endphp

            <a href="{{ route('home') }}"
                class="no-underline text-sm font-normal! flex items-center gap-1.5 transition-colors
                      {{ $currentRoute === 'home' ? 'text-blue-800' : 'text-slate-500 hover:text-blue-800' }}">
                Beranda
            </a>

            <a href="{{ route('lowongan.index') }}"
                class="no-underline text-sm font-normal! flex items-center gap-1.5 transition-colors
                      {{ $currentRoute === 'lowongan' ? 'text-blue-800' : 'text-slate-500 hover:text-blue-800' }}">

                Cari Lowongan
            </a>

            <a href="{{ route('mitra.index') }}"
                class="no-underline text-sm font-normal flex items-center gap-1.5 transition-colors
                      {{ $currentRoute === 'perusahaan' ? 'text-blue-800 ' : 'text-slate-500 hover:text-blue-800' }}">
                List Perusahaan
            </a>
        </div>

        {{-- CTA kanan --}}
        <div class="flex items-center gap-2 sm:gap-3">
            @auth
                @php
                    $role = auth()->user()->role;
                    $panelUrl = match ($role) {
                        'admin' => '/admin',
                        'supervisor' => '/dosen',
                        'intern_coordinator' => '/koordinator',
                        default => '/profile',
                    };
                    $label = $role === 'student' ? 'Profil' : 'Dashboard';
                    $icon = $role === 'student'
                        ? '<path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>'
                        : '<path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>';
                @endphp
                <a href="{{ $panelUrl }}"
                    class="hidden items-center gap-2 rounded-lg bg-blue-700 px-4 py-2.5 text-sm font-medium text-white no-underline transition-all hover:bg-blue-800 hover:shadow-[0_8px_20px_rgba(29,78,216,0.22)] focus:outline-none focus:ring-4 focus:ring-blue-100 sm:flex">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        {!! $icon !!}
                    </svg>
                    {{ $label }}
                </a>
            @else
                <a href="{{ route('login') }}"
                    class="hidden items-center gap-2 rounded-lg bg-blue-700 px-4 py-2.5 text-sm font-medium text-white no-underline transition-all hover:bg-blue-800 hover:shadow-[0_8px_20px_rgba(29,78,216,0.22)] focus:outline-none focus:ring-4 focus:ring-blue-100 sm:flex">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                    </svg>
                    Masuk
                </a>
            @endauth

            {{-- Hamburger (mobile) --}}
            <button class="md:hidden flex h-10 w-10 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-700 shadow-sm transition-colors hover:bg-slate-50"
                onclick="toggleMenu()" aria-label="Buka menu">
                <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile menu --}}
    <div class="hidden flex-col gap-1 border-t border-slate-100 bg-white px-4 pb-4 pt-3 shadow-[0_12px_30px_rgba(15,23,42,0.08)] md:hidden"
        id="mobileMenu">

        @php $currentRoute = $currentRoute ?? ''; @endphp

        <a href="{{ route('home') }}"
            class="flex items-center gap-2 rounded-lg px-3 py-3 text-sm font-medium no-underline transition-colors
                  {{ $currentRoute === 'home' ? 'text-blue-900 font-semibold bg-blue-50' : 'text-slate-600 hover:bg-slate-100' }}">
            <i class="ti ti-home text-lg"></i>
            Beranda
        </a>

        <a href="{{ route('lowongan.index') }}"
            class="flex items-center gap-2 rounded-lg px-3 py-3 text-sm font-medium no-underline transition-colors
                  {{ $currentRoute === 'lowongan' ? 'text-blue-900 font-semibold bg-blue-50' : 'text-slate-600 hover:bg-slate-100' }}">
            <i class="ti ti-briefcase text-lg"></i>
            Cari Lowongan
        </a>

        <a href="{{ route('mitra.index') }}"
            class="flex items-center gap-2 rounded-lg px-3 py-3 text-sm font-medium no-underline transition-colors
                  {{ $currentRoute === 'perusahaan' ? 'text-blue-900 font-semibold bg-blue-50' : 'text-slate-600 hover:bg-slate-100' }}">
            <i class="ti ti-building text-lg"></i>
            List Perusahaan
        </a>

        <div class="mt-2 border-t border-slate-100 pt-3">
            @auth
                <a href="{{ $panelUrl }}"
                    class="flex items-center justify-center gap-2 rounded-lg bg-blue-700 px-4 py-3 text-sm font-medium text-white no-underline transition-all hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-100">
                    {{ $label }}
                </a>
            @else
                <a href="{{ route('login') }}"
                    class="flex items-center justify-center gap-2 rounded-lg bg-blue-700 px-4 py-3 text-sm font-medium text-white no-underline transition-all hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-100">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                    </svg>
                    Masuk
                </a>
            @endauth
        </div>
    </div>
</nav>

<script>
    function toggleMenu() {
        const menu = document.getElementById('mobileMenu');
        menu.classList.toggle('hidden');
        menu.classList.toggle('flex');
    }
</script>
