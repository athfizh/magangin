<?php

namespace App\Filament\Koordinator\Widgets;

use App\Models\Vacancy;
use App\Models\InternshipApplication;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class KoordinatorStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $userId = Auth::id();

        $activeVacanciesCount = Vacancy::where('coordinator_id', $userId)
            ->where('is_active', true)
            ->count();

        $totalApplications = InternshipApplication::whereHas('vacancy', function ($query) use ($userId) {
            $query->where('coordinator_id', $userId);
        })->count();

        $pendingApplications = InternshipApplication::whereHas('vacancy', function ($query) use ($userId) {
            $query->where('coordinator_id', $userId);
        })->where('status', 'pending')->count();

        $mitrasCount = Vacancy::where('coordinator_id', $userId)
            ->distinct('mitra_id')
            ->count('mitra_id');

        return [
            Stat::make('Total Lowongan Aktif', $activeVacanciesCount)
                ->description('Lowongan yang sedang dibuka')
                ->descriptionIcon('heroicon-m-briefcase')
                ->color('success'),
            
            Stat::make('Total Pelamar', $totalApplications)
                ->description('Keseluruhan pelamar')
                ->descriptionIcon('heroicon-m-users')
                ->color('info'),

            Stat::make('Pelamar Pending', $pendingApplications)
                ->description('Menunggu aksi persetujuan')
                ->descriptionIcon('heroicon-m-clock')
                ->color($pendingApplications > 0 ? 'warning' : 'success'),

            Stat::make('Mitra Terlibat', $mitrasCount)
                ->description('Perusahaan mitra aktif')
                ->descriptionIcon('heroicon-m-building-office')
                ->color('primary'),
        ];
    }
}
