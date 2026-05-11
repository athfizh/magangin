<?php

namespace App\Filament\Dosen\Resources\Logbooks\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class LogbooksTable
{

    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('application.student.studentProfile.full_name')
                    ->label('Nama Mahasiswa')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('application.student.studentProfile.nim')
                    ->label('NIM')
                    ->searchable(),

                TextColumn::make('start_date')
                    ->label('Tanggal Mulai')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('end_date')
                    ->label('Tanggal Akhir')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('activities_count')
                    ->label('Aktivitas')
                    ->counts('activities')
                    ->alignCenter(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn(string $state) => match ($state) {
                        'submitted' => 'warning',
                        'revised' => 'warning',
                        'approved_by_dosen' => 'success',
                        'approved_by_mentor' => 'success',
                        'rejected' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state) => match ($state) {
                        'submitted' => 'Dikirim',
                        'revised' => 'Revisi Dikirim',
                        'approved_by_dosen' => 'Disetujui Dosen',
                        'approved_by_mentor' => 'Disetujui Mentor',
                        'rejected' => 'Ditolak',
                        default => ucfirst($state),
                    }),

                TextColumn::make('student_submitted_at')
                    ->label('Dikirim Pada')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->placeholder('-'),
            ])
            ->defaultSort('student_submitted_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'submitted' => 'Dikirim',
                        'revised' => 'Revisi Dikirim',
                        'approved_by_dosen' => 'Disetujui',
                        'rejected' => 'Ditolak',
                    ]),
            ])
            ->recordActions([
                ViewAction::make()->label('Lihat'),
                EditAction::make()->label('Edit'),
                // DeleteAction::make()->label('Hapus'),
            ])
            ->toolbarActions([])
            ->emptyStateHeading('Belum ada logbook')
            ->emptyStateDescription('Logbook mahasiswa bimbingan Anda yang sudah dikirim akan muncul di sini.');
    }
}
