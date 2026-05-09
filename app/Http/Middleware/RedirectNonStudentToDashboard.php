<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware: Cegah user non-student mengakses halaman khusus student.
 *
 * Halaman seperti home (/), profile, dan edit profile hanya diperuntukkan
 * bagi role 'student'. Jika user dengan role lain (supervisor, intern_coordinator,
 * admin) mencoba mengakses halaman ini, mereka akan diarahkan ke dashboard
 * panel mereka masing-masing.
 *
 * Guest (belum login) tetap diizinkan mengakses halaman publik seperti home.
 *
 * Penggunaan di routes/web.php:
 *   Route::middleware('student.only')->...
 */
class RedirectNonStudentToDashboard
{
    /**
     * Handle an incoming request.
     *
     * @param  Request  $request
     * @param  Closure(Request): Response  $next
     * @return Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        // Guest atau belum login → lanjutkan (biarkan middleware 'auth' yang handle)
        if (!$user) {
            return $next($request);
        }

        // Student → boleh akses semua halaman di sini
        if ($user->role === 'student') {
            return $next($request);
        }

        // Non-student yang sudah login → redirect ke dashboard panel mereka
        return $this->redirectToDashboard($user->role);
    }

    /**
     * Redirect user ke dashboard panel sesuai role.
     *
     * @param  string  $role
     * @return \Illuminate\Http\RedirectResponse
     */
    private function redirectToDashboard(string $role): \Illuminate\Http\RedirectResponse
    {
        return match ($role) {
            'admin' => redirect('/admin'),
            'supervisor' => redirect('/dosen'),
            'intern_coordinator' => redirect('/koordinator'),
            'mentor' => redirect('/mentor'),
            default => redirect('/profile'), // fallback (seharusnya tidak tercapai)
        };
    }
}
