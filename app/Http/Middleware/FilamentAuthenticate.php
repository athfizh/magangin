<?php

namespace App\Http\Middleware;

use Filament\Facades\Filament;
use Filament\Models\Contracts\FilamentUser;
use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Database\Eloquent\Model;

/**
 * Custom Filament authentication middleware.
 *
 * Middleware ini menggantikan FilamentAuthenticate bawaan untuk memastikan:
 * 1. User yang belum login saat mencoba akses Filament panel diarahkan ke
 *    halaman login panel tersebut masing-masing (bukan ke /login global).
 *    - /admin/**     → /admin/login
 *    - /dosen/**     → /dosen/login
 *    - /koordinator/** → /koordinator/login
 *
 * 2. Jika user sudah login tapi tidak memiliki akses ke panel (canAccessPanel()
 *    mengembalikan false), request akan di-abort dengan HTTP 403.
 *
 * Catatan: Redirect ke panel login masing-masing lebih tepat daripada /login
 * global, karena panel admin memiliki login page sendiri (/admin/login).
 */
class FilamentAuthenticate extends Middleware
{
    /**
     * Cek autentikasi user untuk panel Filament aktif.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  array<string>  $guards
     */
    protected function authenticate($request, array $guards): void
    {
        $guard = Filament::auth();

        if (! $guard->check()) {
            $this->unauthenticated($request, $guards);

            return; /** @phpstan-ignore-line */
        }

        $this->auth->shouldUse(Filament::getAuthGuard());

        /** @var Model $user */
        $user = $guard->user();

        $panel = Filament::getCurrentOrDefaultPanel();

        // Batalkan request jika user tidak memiliki akses ke panel ini
        abort_if(
            $user instanceof FilamentUser
                ? (! $user->canAccessPanel($panel))
                : (config('app.env') !== 'local'),
            403,
        );
    }

    /**
     * Redirect user yang belum login ke halaman login yang tepat.
     *
     * Logika redirect berdasarkan panel yang diakses:
     * - Panel admin (/admin/**)        → /admin/login  (halaman login Filament admin)
     * - Panel dosen (/dosen/**)        → /login        (halaman login utama)
     * - Panel koordinator (/koordinator/**) → /login   (halaman login utama)
     *
     * Ini sesuai dengan requirement bahwa supervisor & intern_coordinator
     * login melalui halaman /login, bukan halaman login panel masing-masing.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string
     */
    protected function redirectTo($request): string
    {
        $panel = Filament::getCurrentOrDefaultPanel();

        // Admin panel memiliki halaman login Filament sendiri di /admin/login
        if ($panel && $panel->getId() === 'admin') {
            return Filament::getLoginUrl();
        }

        // Panel lain (dosen, koordinator) diarahkan ke halaman login utama
        return route('login');
    }
}
