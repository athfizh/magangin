<nav class="sticky top-0 z-50 bg-white">
    <div class="max-w-[1200px] mx-auto h-[72px] flex items-center justify-between">
        <a href="{{ route('home') }}" class="text-[1.5rem] font-medium text-slate-900 no-underline tracking-[-0.02em] flex items-center">
            MAGANGIN
        </a>

        <div class="hidden md:flex items-center gap-10 ml-auto mr-10">
            <a href="{{ route('home') }}" class="no-underline text-blue-600 font-medium text-sm transition-colors hover:text-blue-600">Beranda</a>
            <a href="#" class="no-underline text-gray-500 font-normal text-sm transition-colors hover:text-blue-600">Cari Lowongan</a>
            <a href="#" class="no-underline text-gray-500 font-normal text-sm transition-colors hover:text-blue-600">List Perusahaan</a>
        </div>

        <div class="flex items-center gap-4">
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
                @endphp
                <a href="{{ $panelUrl }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-medium text-slate-900 border border-gray-300  hover:bg-slate-100 hover:-translate-y-0.5 hover:shadow-[0_4px_12px_rgba(37,99,235,0.25)] transition-all duration-200 no-underline">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    {!! $label !!}
                </a>
            @else
                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-medium text-slate-900 border border-gray-300  hover:bg-slate-100 hover:-translate-y-0.5 hover:shadow-[0_4px_12px_rgba(37,99,235,0.25)] transition-all duration-200 no-underline">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1">
                        </path>
                    </svg>
                    Masuk
                </a>
            @endauth

            <button class="md:hidden block bg-transparent border-none text-gray-800 cursor-pointer p-2" onclick="toggleMenu()">
                <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>
    </div>

    <div class="hidden flex-col py-4 border-t border-blue-100" id="mobileMenu">
        <a href="{{ route('home') }}" class="no-underline text-blue-600 bg-blue-50 px-4 py-3 text-base font-medium rounded-md transition-colors">Beranda</a>
        <a href="#" class="no-underline text-gray-700 px-4 py-3 text-base font-medium rounded-md transition-colors hover:bg-blue-50 hover:text-blue-600">Cari Lowongan</a>
        <a href="#" class="no-underline text-gray-700 px-4 py-3 text-base font-medium rounded-md transition-colors hover:bg-blue-50 hover:text-blue-600">List Perusahaan</a>
    </div>
</nav>

<script>
    function toggleMenu() {
        const menu = document.getElementById('mobileMenu');
        if (menu.classList.contains('hidden')) {
            menu.classList.remove('hidden');
            menu.classList.add('flex');
        } else {
            menu.classList.add('hidden');
            menu.classList.remove('flex');
        }
    }
</script>