<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware: Pastikan user yang mengakses panel memiliki role yang sesuai.
 *
 * Middleware ini digunakan pada setiap Filament panel untuk memverifikasi
 * bahwa user yang sudah login memiliki role yang diizinkan.
 *
 * Jika role tidak sesuai, user tidak di-logout, melainkan diarahkan ke
 * dashboard panel mereka sendiri (bukan ke /login).
 *
 * Penggunaan di PanelProvider:
 *   ->authMiddleware([
 *       FilamentAuthenticate::class,
 *       EnsureRole::class . ':admin',
 *   ])
 */
class EnsureRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Request  $request
     * @param  Closure(Request): Response  $next
     * @param  string  ...$roles  Role yang diizinkan mengakses panel ini
     * @return Response
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = auth()->user();

        // User belum login → arahkan ke halaman login utama
        if (!$user) {
            return redirect()->route('login');
        }

        // Akun tidak aktif → logout dan beri pesan error
        if (!$user->is_active) {
            // auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['username' => 'Akun tidak aktif. Hubungi administrator.']);
        }

        // Role tidak sesuai panel ini → redirect ke dashboard panel yang benar
        // (user sudah login, tapi mencoba akses panel yang salah)
        if (!in_array($user->role, $roles, true)) {
            return $this->redirectToDashboard($user->role);
        }

        return $next($request);
    }

    /**
     * Redirect user ke dashboard panel sesuai role mereka.
     *
     * Dipanggil ketika user mencoba mengakses panel yang bukan miliknya.
     *
     * @param  string  $role
     * @return \Illuminate\Http\RedirectResponse
     */
    private function redirectToDashboard(string $role): \Illuminate\Http\RedirectResponse
    {
        return match ($role) {
            'admin'              => redirect('/admin'),
            'supervisor'         => redirect('/dosen'),
            'intern_coordinator' => redirect('/koordinator'),
            default              => redirect('/profile'), // student → profile page
        };
    }
}
