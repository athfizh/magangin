<nav class="sticky top-0 z-50 bg-white py-1.5">
    <div class="max-w-[1200px] mx-auto h-[68px] flex items-center justify-between relative">

        {{-- Logo --}}
        <a href="{{ route('home') }}" class="text-2xl font-medium tracking-tight text-slate-900 no-underline shrink-0">
            MAGANGIN.
        </a>

        {{-- Menu tengah (desktop) --}}
        <div class="hidden md:flex items-center gap-12 absolute left-1/2 -translate-x-1/2">

            @php
                $currentRoute = request()->routeIs('home') ? 'home'
<<<<<<< Updated upstream
                    : (request()->routeIs('vacancies.*') ? 'vacancies'
=======
                    : (request()->routeIs('list_lowongan*') ? 'lowongan'
>>>>>>> Stashed changes
                        : (request()->routeIs('perusahaan*') ? 'perusahaan' : ''));
            @endphp

            <a href="{{ route('home') }}"
                class="no-underline text-sm font-normal! flex items-center gap-1.5 transition-colors
                      {{ $currentRoute === 'home' ? 'text-blue-900 font-semibold' : 'text-slate-500 hover:text-blue-800' }}">
                @if($currentRoute === 'home')
                    <span class="w-1 h-auto rounded-full bg-blue-700 shrink-0"></span>
                @endif
                Beranda
            </a>

<<<<<<< Updated upstream
            <a href="{{ route('vacancies.index') }}"
=======
            <a href="{{ route('list_lowongan.index') }}"
>>>>>>> Stashed changes
                class="no-underline text-sm font-normal! flex items-center gap-1.5 transition-colors
                      {{ $currentRoute === 'vacancies' ? 'text-blue-900 font-semibold' : 'text-slate-500 hover:text-blue-800' }}">
                @if($currentRoute === 'vacancies')
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-700 shrink-0"></span>
                @endif
                Cari Lowongan
            </a>

            <a href="#"
                class="no-underline text-sm font-normal flex items-center gap-1.5 transition-colors
                      {{ $currentRoute === 'perusahaan' ? 'text-blue-900 font-semibold' : 'text-slate-500 hover:text-blue-800' }}">
                @if($currentRoute === 'perusahaan')
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-700 shrink-0"></span>
                @endif
                List Perusahaan
            </a>
        </div>

        {{-- CTA kanan --}}
        <div class="flex items-center gap-3">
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
                <a href="{{ $panelUrl }}" class="hidden md:inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-normal! text-white
                              bg-blue-700 border-2 border-black shadow-[4px_6px_0_#000]
                              hover:shadow-[6px_8px_0_#000] hover:-translate-x-0.5 hover:-translate-y-0.5
                              active:shadow-[2px_3px_0_#000] active:translate-x-0.5 active:translate-y-0.5
                              transition-all duration-150 no-underline">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        {!! $icon !!}
                    </svg>
                    {{ $label }}
                </a>
            @else
                <a href="{{ route('login') }}" class="hidden md:inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-normal! text-white
                              bg-blue-700 border-2 border-black shadow-[4px_6px_0_#000]
                              hover:shadow-[6px_8px_0_#000] hover:-translate-x-0.5 hover:-translate-y-0.5
                              active:shadow-[2px_3px_0_#000] active:translate-x-0.5 active:translate-y-0.5
                              transition-all duration-150 no-underline">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                    </svg>
                    Masuk
                </a>
            @endauth

            {{-- Hamburger (mobile) --}}
            <button class="md:hidden p-2 rounded-md text-slate-600 hover:bg-slate-100 transition-colors"
                onclick="toggleMenu()" aria-label="Buka menu">
                <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile menu --}}
    <div class="hidden flex-col md:hidden bg-slate-50 border-t border-slate-100 px-4 pb-4 pt-2 gap-1" id="mobileMenu">

        @php $currentRoute = $currentRoute ?? ''; @endphp

        <a href="{{ route('home') }}"
            class="flex items-center gap-2 px-3 py-2.5 rounded-lg text-sm font-medium no-underline transition-colors
                  {{ $currentRoute === 'home' ? 'text-blue-900 font-semibold bg-blue-50' : 'text-slate-600 hover:bg-slate-100' }}">
            @if($currentRoute === 'home')
                <span class="w-1.5 h-1.5 rounded-full bg-blue-700 shrink-0"></span>
            @endif
            Beranda
        </a>

<<<<<<< Updated upstream
        <a href="{{ route('vacancies.index') }}"
=======
        <a href="{{ route('list_lowongan.index') }}"
>>>>>>> Stashed changes
            class="flex items-center gap-2 px-3 py-2.5 rounded-lg text-sm font-medium no-underline transition-colors
                  {{ $currentRoute === 'vacancies' ? 'text-blue-900 font-semibold bg-blue-50' : 'text-slate-600 hover:bg-slate-100' }}">
            @if($currentRoute === 'vacancies')
                <span class="w-1.5 h-1.5 rounded-full bg-blue-700 shrink-0"></span>
            @endif
            Cari Lowongan
        </a>

        <a href="#"
            class="flex items-center gap-2 px-3 py-2.5 rounded-lg text-sm font-medium no-underline transition-colors
                  {{ $currentRoute === 'perusahaan' ? 'text-blue-900 font-semibold bg-blue-50' : 'text-slate-600 hover:bg-slate-100' }}">
            @if($currentRoute === 'perusahaan')
                <span class="w-1.5 h-1.5 rounded-full bg-blue-700 shrink-0"></span>
            @endif
            List Perusahaan
        </a>

        <div class="pt-2 mt-1 border-t border-slate-200">
            @auth
                <a href="{{ $panelUrl }}" class="flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg text-sm font-semibold text-white
                              bg-blue-700 border-2 border-black shadow-[3px_4px_0_#000] no-underline">
                    {{ $label }}
                </a>
            @else
                <a href="{{ route('login') }}" class="flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg text-sm font-semibold text-white
                              bg-blue-700 border-2 border-black shadow-[3px_4px_0_#000] no-underline">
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