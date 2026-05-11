<?php

namespace App\Filament\Koordinator\Resources\Vacancies\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;

class VacancyInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Perusahaan & Status')
                    ->description('Detail mitra perusahaan tempat magang dilaksanakan dan status lowongan.')
                    ->icon('heroicon-o-building-office-2')
                    ->schema([
                        TextEntry::make('active_period')
                            ->label('Periode Magang')
                            ->state(fn($record) => $record && $record->internshipPeriod ? $record->internshipPeriod->name : (\App\Models\InternshipPeriod::where('is_active', true)->value('name') ?? 'Belum ada periode aktif'))
                            ->columnSpanFull(),

                        TextEntry::make('mitra.name')
                            ->label('Mitra Perusahaan')
                            ->columnSpan(1),

                        IconEntry::make('is_active')
                            ->label('Status Aktif')
                            ->boolean()
                            ->columnSpan(1),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Detail Keahlian & Waktu')
                    ->description('Tentukan posisi yang dibuka, kuota peserta, dan batas waktu pendaftaran.')
                    ->icon('heroicon-o-briefcase')
                    ->schema([
                        TextEntry::make('position')
                            ->label('Posisi yang Dibutuhkan')
                            ->badge()
                            ->columnSpanFull(),

                        TextEntry::make('quota')
                            ->label('Kuota Penerimaan')
                            ->numeric()
                            ->columnSpan(1),

                        TextEntry::make('end_date')
                            ->label('Batas Pendaftaran')
                            ->date('d M Y')
                            ->columnSpan(1),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Deskripsi Pekerjaan / Persyaratan')
                    ->description('Penjelasan rinci mengenai tugas dan persyaratan kandidat.')
                    ->icon('heroicon-o-document-text')
                    ->schema([
                        TextEntry::make('description')
                            ->label('Deskripsi Lengkap')
                            ->html()
                            ->columnSpanFull(),
                    ])
                    ->columns(1)
                    ->columnSpanFull(),
            ]);
    }
}
