<?php

namespace App\Filament\Mentor\Resources\MahasiswaBimbingan\Tables;

use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MahasiswaBimbinganTable
{
    /**
     * Konfigurasi tabel daftar mahasiswa bimbingan.
     */
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('student.studentProfile.nim')
                    ->label('NIM')
                    ->searchable()
                    ->sortable()
                    ->weight('medium'),

                TextColumn::make('student.studentProfile.full_name')
                    ->label('Nama Mahasiswa')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('student.studentProfile.program_studi')
                    ->label('Prodi')
                    ->badge()
                    ->colors([
                        'primary' => fn($state) => in_array($state, ['TI', 'SIB', 'PPLS']),
                    ]),

                TextColumn::make('vacancy.mitra.name')
                    ->label('Perusahaan')
                    ->searchable()
                    ->description(fn($record) => $record?->position ? 'Posisi: ' . $record->position : ''),

                TextColumn::make('processed_at')
                    ->label('Tgl Diterima')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->placeholder('—'),
            ])
            ->recordActions([
                ViewAction::make()->label('Lihat Detail'),
            ])
            ->toolbarActions([])
            ->defaultSort('processed_at', 'desc')
            ->emptyStateHeading('Belum ada mahasiswa bimbingan')
            ->emptyStateDescription('Mahasiswa yang ditugaskan kepada Anda oleh koordinator akan muncul di sini.')
            ->emptyStateIcon('heroicon-o-academic-cap');
    }
}
