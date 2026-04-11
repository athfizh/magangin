<nav>
    <div class="nav-inner">
        <a href="{{ route('home') }}" class="nav-brand">SIMA<span>GANG</span></a>

        <div>
            @auth
                @php
                    $role = auth()->user()->role;
                    $panelUrl = match($role) {
                        'admin'              => '/admin',
                        'supervisor'         => '/dosen',
                        'intern_coordinator' => '/koordinator',
                        default              => '/profile',
                    };
                    $label = $role === 'student' ? '&#128100; Profil' : '&#9783; Dashboard';
                @endphp
                <a href="{{ $panelUrl }}" class="btn-nav btn-primary">{!! $label !!}</a>
            @else
                <a href="{{ route('login') }}" class="btn-nav btn-primary">Login</a>
            @endauth
        </div>
    </div>
</nav>
