<?php

namespace App\Filament\Dosen\Resources\Logbooks\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class ActivitiesRelationManager extends RelationManager
{
    protected static string $relationship = 'activities';
    
    protected static ?string $title = 'Detail Aktivitas';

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

    public function isReadOnly(): bool
    {
        return true; // Dosen hanya bisa melihat (read-only)
    }
}
