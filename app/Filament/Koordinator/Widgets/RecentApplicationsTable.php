<?php

namespace App\Filament\Koordinator\Widgets;

use Filament\Actions\BulkActionGroup;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class RecentApplicationsTable extends TableWidget
{
    protected static ?int $sort = 3;
    protected int | string | array $columnSpan = 'full';
    protected static ?string $heading = 'Pendaftar Terbaru';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                \App\Models\InternshipApplication::query()
                    ->whereHas('vacancy', function (Builder $q) {
                        $q->where('coordinator_id', \Illuminate\Support\Facades\Auth::id());
                    })
                    ->latest('applied_at')
                    ->limit(5)
            )
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('student.studentProfile.full_name')
                    ->label('Mahasiswa')
                    ->weight('medium'),

                \Filament\Tables\Columns\TextColumn::make('vacancy.mitra.name')
                    ->label('Perusahaan')
                    ->description(fn($record) => $record?->position ? 'Posisi: ' . $record->position : ''),

                \Filament\Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'accepted',
                        'danger' => 'rejected',
                    ])
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'pending' => 'Pending',
                        'accepted' => 'Diterima',
                        'rejected' => 'Ditolak',
                        default => $state,
                    }),

                \Filament\Tables\Columns\TextColumn::make('applied_at')
                    ->label('Tgl Mendaftar')
                    ->dateTime('d M Y'),
            ])
            ->paginated(false);
    }
}
