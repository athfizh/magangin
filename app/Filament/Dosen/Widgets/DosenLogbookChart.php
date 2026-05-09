<?php

namespace App\Filament\Dosen\Widgets;

use App\Models\Dosen;
use App\Models\Logbook;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Auth;

class DosenLogbookChart extends ChartWidget
{
    protected static ?int $sort = 2;
    protected int|string|array $columnSpan = 'full';
    protected ?string $heading = 'Tren Pengiriman Logbook (30 Hari Terakhir)';

    /**
     * Data grafik logbook yang dikirim mahasiswa bimbingan dalam 30 hari terakhir.
     */
    protected function getData(): array
    {
        $dosen  = Dosen::where('user_id', Auth::id())->first();
        $data   = [];
        $labels = [];

        for ($i = 29; $i >= 0; $i--) {
            $date     = Carbon::today()->subDays($i);
            $labels[] = $date->format('d M');

            $count = $dosen
                ? Logbook::whereHas('application', fn($q) => $q->where('lecturer_id', $dosen->id))
                    ->whereDate('student_submitted_at', $date)
                    ->count()
                : 0;

            $data[] = $count;
        }

        return [
            'datasets' => [
                [
                    'label'           => 'Logbook Dikirim',
                    'data'            => $data,
                    'fill'            => 'start',
                    'backgroundColor' => 'rgba(59,130,246,0.15)',
                    'borderColor'     => 'rgba(59,130,246,0.8)',
                    'tension'         => 0.4,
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
