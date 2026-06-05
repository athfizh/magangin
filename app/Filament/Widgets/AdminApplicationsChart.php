<?php

namespace App\Filament\Widgets;

use App\Models\InternshipApplication;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;

class AdminApplicationsChart extends ChartWidget
{
    protected static ?int $sort = 2;
    protected int | string | array $columnSpan = 'full';
    protected ?string $heading = 'Grafik Pendaftaran Magang';
    protected function getData(): array
    {
        $data = [];
        $labels = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $labels[] = $date->format('d M');
            $data[] = InternshipApplication::whereDate('applied_at', $date)->count();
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

    /**
     * Tentukan tipe chart yang digunakan.
     */
    protected function getType(): string
    {
        return 'line';
    }
}
