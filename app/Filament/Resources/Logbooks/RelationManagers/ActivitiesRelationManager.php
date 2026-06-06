<?php

namespace App\Filament\Resources\Logbooks\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ActivitiesRelationManager extends RelationManager
{
    protected static string $relationship = 'activities';

    protected static ?string $title = 'Detail Aktivitas';

    /**
     * Tabel aktivitas logbook read-only untuk admin.
     */
    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('date')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('start_time')
                    ->label('Masuk')
                    ->time('H:i'),

                TextColumn::make('end_time')
                    ->label('Pulang')
                    ->time('H:i'),

                TextColumn::make('activity')
                    ->label('Deskripsi')
                    ->wrap(),
            ])
            ->defaultSort('date', 'asc')
            ->recordActions([])
            ->toolbarActions([])
            ->emptyStateHeading('Belum ada aktivitas')
            ->emptyStateDescription('Aktivitas yang sudah ditambahkan akan muncul di sini.');
    }

    /**
     * Admin hanya melihat detail aktivitas logbook dari halaman detail.
     */
    public function isReadOnly(): bool
    {
        return true;
    }
}
