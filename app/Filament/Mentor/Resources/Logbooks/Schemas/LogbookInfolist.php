<?php

namespace App\Filament\Mentor\Resources\Logbooks\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class LogbookInfolist
{
    /**
     * Infolist tampilan detail logbook untuk Mentor.
     */
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Logbook')
                    ->icon('heroicon-o-rectangle-stack')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('application.student.studentProfile.full_name')
                            ->label('Nama Mahasiswa')
                            ->columnSpan(1),

                        TextEntry::make('application.student.studentProfile.nim')
                            ->label('NIM')
                            ->columnSpan(1),

                        TextEntry::make('application.vacancy.mitra.name')
                            ->label('Mitra / Perusahaan')
                            ->columnSpan(1)
                            ->placeholder('-'),

                        TextEntry::make('start_date')
                            ->label('Tanggal Mulai')
                            ->date('d M Y'),

                        TextEntry::make('end_date')
                            ->label('Tanggal Akhir')
                            ->date('d M Y'),

                        TextEntry::make('status')
                            ->label('Status')
                            ->badge()
                            ->color(fn(string $state) => match ($state) {
                                'submitted'          => 'warning',
                                'revised'            => 'warning',
                                'approved_by_mentor' => 'info',
                                'approved_by_dosen'  => 'success',
                                'rejected'           => 'danger',
                                default              => 'gray',
                            })
                            ->formatStateUsing(fn(string $state) => match ($state) {
                                'submitted'          => 'Dikirim',
                                'revised'            => 'Revisi Dikirim',
                                'approved_by_mentor' => 'Disetujui Mentor',
                                'approved_by_dosen'  => 'Disetujui Dosen',
                                'rejected'           => 'Ditolak',
                                default              => ucfirst($state),
                            }),

                        TextEntry::make('student_submitted_at')
                            ->label('Dikirim Pada')
                            ->dateTime('d M Y, H:i')
                            ->placeholder('-'),

                        TextEntry::make('rejection_notes')
                            ->label('Catatan Penolakan')
                            ->columnSpanFull()
                            ->hidden(fn($record): bool => $record?->status !== 'rejected')
                            ->placeholder('-'),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
