<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use App\Http\Controllers\Controller;

class LoginController extends Controller
{
    /**
     * Tampilkan halaman login utama (untuk student, supervisor, intern_coordinator).
     * Admin tidak dapat menggunakan halaman ini — diarahkan ke /admin/login.
     * Jika user sudah login, langsung diarahkan ke dashboard sesuai role.
     *
     * @return View|RedirectResponse
     */
    public function showLogin(): View|RedirectResponse
    {
        // Sudah login → redirect ke dashboard masing-masing
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user()->role);
        }

        return view('auth.login');
    }

    /**
     * Proses form login dari halaman /login.
     *
     * Hanya role student, supervisor, dan intern_coordinator yang diizinkan.
     * Admin yang mencoba login di sini akan ditolak dan diarahkan ke /admin/login.
     *
     * @param  Request  $request
     * @return RedirectResponse
     *
     * @throws ValidationException
     */
    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        /** @var User|null $user */
        $user = User::where('username', $request->username)->first();

        // Validasi user ada & password cocok (cek dulu sebelum role)
        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'username' => 'Username atau password salah.',
            ]);
        }

        // Tolak admin — admin harus login melalui /admin/login
        if ($user->role === 'admin') {
            throw ValidationException::withMessages([
                'username' => 'Akun admin tidak dapat login di sini. Gunakan halaman /admin/login.',
            ]);
        }

        // Tolak akun yang tidak aktif
        if (!$user->is_active) {
            throw ValidationException::withMessages([
                'username' => 'Akun tidak aktif. Hubungi administrator.',
            ]);
        }

        // Login berhasil — regenerate session untuk mencegah session fixation
        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return $this->redirectByRole($user->role);
    }

    /**
     * Logout user dan redirect ke halaman utama (/).
     *
     * @param  Request  $request
     * @return RedirectResponse
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redirect ke home, bukan ke /login
        return redirect()->route('home');
    }

    /**
     * Tentukan URL redirect berdasarkan role user.
     *
     * Role mapping:
     * - admin             → /admin (Filament admin panel)
     * - supervisor        → /dosen (Filament dosen panel)
     * - intern_coordinator → /koordinator (Filament koordinator panel)
     * - student (default) → /profile
     *
     * @param  string  $role
     * @return RedirectResponse
     */
    private function redirectByRole(string $role): RedirectResponse
    {
        return match ($role) {
            'admin'              => redirect('/admin'),
            'supervisor'         => redirect('/dosen'),
            'intern_coordinator' => redirect('/koordinator'),
            default              => redirect('/profile'),
        };
    }
}
