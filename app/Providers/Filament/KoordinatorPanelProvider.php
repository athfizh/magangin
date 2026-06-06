<?php

namespace App\Providers\Filament;

use App\Filament\Auth\Login;
use App\Http\Middleware\EnsureRole;
use App\Http\Middleware\FilamentAuthenticate;
use App\Filament\Koordinator\Widgets\UserInfoWidget;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Filament\Actions\Action;

class KoordinatorPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('koordinator')
            ->path('koordinator')
            ->login(Login::class)
            ->colors([
                'primary' => Color::Blue,
            ])
            ->brandName('Koordinator Magang Dashboard')
            ->favicon(asset('images/logo-magangin.png'))
            ->discoverResources(in: app_path('Filament/Koordinator/Resources'), for: 'App\\Filament\\Koordinator\\Resources')
            ->discoverPages(in: app_path('Filament/Koordinator/Pages'), for: 'App\\Filament\\Koordinator\\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Koordinator/Widgets'), for: 'App\\Filament\\Koordinator\\Widgets')
            ->widgets([
                \App\Filament\Koordinator\Widgets\KoordinatorStatsOverview::class,
                \App\Filament\Koordinator\Widgets\KoordinatorApplicationsChart::class,
                \App\Filament\Koordinator\Widgets\RecentApplicationsTable::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                FilamentAuthenticate::class,
                EnsureRole::class . ':intern_coordinator',
            ])->userMenuItems([
                    Action::make('switch_to_dosen')
                        ->label('Masuk Panel Dosen')
                        ->url('/dosen')
                        ->icon('heroicon-o-academic-cap')
                        ->visible(fn(): bool => auth()->user()->dosen()->exists()),
                ]);
    }
}
