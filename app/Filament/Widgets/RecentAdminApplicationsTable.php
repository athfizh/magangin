<?php

namespace App\Filament\Widgets;

use App\Models\InternshipApplication;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class RecentAdminApplicationsTable extends TableWidget
{
    protected static ?int $sort = 3;
    protected int | string | array $columnSpan = 'full';
    protected static ?string $heading = 'Pendaftar Terbaru';
    public function table(Table $table): Table
    {
        return $table
            ->query(function () {
                return InternshipApplication::with(['student.studentProfile', 'vacancy.mitra'])
                    ->latest('applied_at')
                    ->limit(5);
            })
            ->columns([
                TextColumn::make('student.studentProfile.full_name')
                    ->label('Mahasiswa')
                    ->placeholder('-')
                    ->weight('medium'),

                TextColumn::make('vacancy.mitra.name')
                    ->label('Mitra')
                    ->placeholder('-')
                    ->description(fn (InternshipApplication $record): string => $record->position ? 'Posisi: ' . $record->position : ''),

                BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'accepted',
                        'danger' => 'rejected',
                    ])
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending' => 'Pending',
                        'accepted' => 'Diterima',
                        'rejected' => 'Ditolak',
                        default => $state,
                    }),

                TextColumn::make('applied_at')
                    ->label('Tgl Mendaftar')
                    ->dateTime('d M Y'),
            ])
            ->paginated(false);
    }
}
