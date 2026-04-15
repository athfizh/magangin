<?php

namespace App\Providers;

use App\Http\Responses\LogoutResponse;
use Filament\Auth\Http\Responses\Contracts\LogoutResponse as LogoutResponseContract;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * Binding custom responses untuk Filament panel:
     * - LogoutResponse: setelah logout dari panel manapun, redirect ke / (home)
     *   bukan ke halaman login panel (default Filament behavior).
     */
    public function register(): void
    {
        // Override Filament's LogoutResponse → redirect ke home (/) setelah logout
        $this->app->bind(LogoutResponseContract::class, LogoutResponse::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
