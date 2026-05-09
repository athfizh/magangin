<?php

namespace App\Filament\Koordinator\Widgets;

use Filament\Widgets\ChartWidget;

class KoordinatorApplicationsChart extends ChartWidget
{
    protected static ?int $sort = 2;
    protected int | string | array $columnSpan = 'full';
    protected ?string $heading = 'Grafik Pendaftaran Magang';

    protected function getData(): array
    {
        $userId = \Illuminate\Support\Facades\Auth::id();
        $data = [];
        $labels = [];

        // Last 30 days
        for ($i = 29; $i >= 0; $i--) {
            $date = \Carbon\Carbon::today()->subDays($i);
            $labels[] = $date->format('d M');
            
            $count = \App\Models\InternshipApplication::whereHas('vacancy', function ($query) use ($userId) {
                $query->where('coordinator_id', $userId);
            })->whereDate('applied_at', $date)->count();
            
            $data[] = $count;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Pendaftar',
                    'data' => $data,
                    'fill' => 'start',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
