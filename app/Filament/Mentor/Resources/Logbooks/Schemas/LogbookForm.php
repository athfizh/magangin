<?php

namespace App\Filament\Mentor\Resources\Logbooks\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class LogbookForm
{
    /**
     * Form review logbook untuk Mentor.
     * Mentor hanya bisa menolak (rejected) beserta catatan.
     */
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Logbook')
                    ->columns(2)
                    ->schema([
                        TextInput::make('student_name')
                            ->label('Nama Mahasiswa')
                            ->formatStateUsing(fn($record) => $record?->application?->student?->studentProfile?->full_name ?? '-')
                            ->disabled(),

                        TextInput::make('student_nim')
                            ->label('NIM')
                            ->formatStateUsing(fn($record) => $record?->application?->student?->studentProfile?->nim ?? '-')
                            ->disabled(),

                        TextInput::make('name')
                            ->label('Nama Mitra / Perusahaan')
                            ->formatStateUsing(fn($record) => $record?->application?->vacancy?->mitra?->name ?? '-')
                            ->disabled(),

                        DatePicker::make('start_date')
                            ->label('Tanggal Mulai')
                            ->disabled(),

                        DatePicker::make('end_date')
                            ->label('Tanggal Akhir')
                            ->disabled(),

                        DateTimePicker::make('student_submitted_at')
                            ->label('Dikirim Pada')
                            ->disabled(),

                        Placeholder::make('current_status')
                            ->label('Status Saat Ini')
                            ->content(fn($record) => match ($record?->status) {
                                'submitted'          => 'Dikirim',
                                'revised'            => 'Revisi Dikirim',
                                'approved_by_mentor' => 'Disetujui Mentor',
                                'approved_by_dosen'  => 'Disetujui Dosen',
                                'rejected'           => 'Ditolak',
                                default              => '-',
                            })
                            ->hiddenOn('edit'),

                        Select::make('status')
                            ->label('Ubah Status')
                            ->options([
                                'approved_by_mentor' => 'Setujui',
                                'rejected'  => 'Tolak',
                            ])
                            ->required()
                            ->rules([
                                fn () => function (string $attribute, $value, \Closure $fail) {
                                    if ($value === 'approved_by_mentor') {
                                        $mentor = auth()->user()->mentor;
                                        if (!$mentor || empty($mentor->signature_path)) {
                                            $fail('Anda tidak dapat menyetujui logbook karena belum mengatur tanda tangan. Silakan atur tanda tangan di menu Profil terlebih dahulu.');
                                        }
                                    }
                                },
                            ])
                            ->live()
                            ->hiddenOn('view'),

                        Textarea::make('rejection_notes')
                            ->label('Catatan Penolakan')
                            ->columnSpanFull()
                            ->hidden(fn($get) => $get('status') !== 'rejected'),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
