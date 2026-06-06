<?php

namespace App\Providers\Filament;

use App\Filament\Auth\Login;
use App\Http\Middleware\EnsureRole;
use App\Http\Middleware\FilamentAuthenticate;
use App\Filament\Dosen\Widgets\UserInfoWidget;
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

class DosenPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('dosen')
            ->path('dosen')
            ->login(Login::class)
            ->colors([
                'primary' => Color::Blue,
            ])
            ->brandName('Dosen Dashboard')
            ->favicon(asset('images/logo-magangin.png'))
            ->discoverResources(in: app_path('Filament/Dosen/Resources'), for: 'App\\Filament\\Dosen\\Resources')
            ->discoverPages(in: app_path('Filament/Dosen/Pages'), for: 'App\\Filament\\Dosen\\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Dosen/Widgets'), for: 'App\\Filament\\Dosen\\Widgets')
            ->widgets([
                \App\Filament\Dosen\Widgets\DosenStatsOverview::class,
                \App\Filament\Dosen\Widgets\DosenLogbookChart::class,
                \App\Filament\Dosen\Widgets\RecentLogbooksTable::class,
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
                EnsureRole::class . ':supervisor,intern_coordinator',
            ])->userMenuItems([
                    Action::make('switch_to_koordinator')
                        ->label('Masuk Panel Koordinator')
                        ->url('/koordinator')
                        ->icon('heroicon-o-academic-cap')
                        ->visible(fn(): bool => auth()->user()->role === 'intern_coordinator'),
                ]);
    }
}
