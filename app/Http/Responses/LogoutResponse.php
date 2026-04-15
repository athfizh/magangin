<?php

namespace App\Http\Responses;

use Filament\Auth\Http\Responses\Contracts\LogoutResponse as Responsable;
use Illuminate\Http\RedirectResponse;
use Livewire\Features\SupportRedirects\Redirector;

/**
 * Override LogoutResponse Filament untuk semua panel.
 *
 * Setelah logout dari panel manapun (admin, dosen, koordinator),
 * user diarahkan ke halaman utama (/) bukan ke halaman login panel.
 *
 * Didaftarkan di AppServiceProvider::register() via service container binding.
 */
class LogoutResponse implements Responsable
{
    /**
     * Redirect ke halaman home (/) setelah logout.
     *
     * @param  mixed  $request
     * @return RedirectResponse|Redirector
     */
    public function toResponse($request): RedirectResponse|Redirector
    {
        // Redirect ke home, bukan ke /login atau /admin/login
        return redirect()->route('home');
    }
}
