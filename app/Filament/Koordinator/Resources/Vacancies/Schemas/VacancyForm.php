<?php

namespace App\Filament\Koordinator\Resources\Vacancies\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Illuminate\Support\Facades\Auth;

class VacancyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Perusahaan & Status')
                    ->description('Detail mitra perusahaan tempat magang dilaksanakan dan status lowongan.')
                    ->icon('heroicon-o-building-office-2')
                    ->schema([
                        Hidden::make('coordinator_id')
                            ->default(fn() => Auth::id()),

                        Hidden::make('period_id')
                            ->default(fn() => \App\Models\InternshipPeriod::where('is_active', true)->value('id')),

                        Placeholder::make('active_period')
                            ->label('Periode Magang')
                            ->content(fn($record) => $record && $record->internshipPeriod ? $record->internshipPeriod->name : (\App\Models\InternshipPeriod::where('is_active', true)->value('name') ?? 'Belum ada periode aktif'))
                            ->columnSpanFull(),

                        Select::make('mitra_id')
                            ->label('Mitra Perusahaan')
                            ->relationship('mitra', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->columnSpan(1),

                        Toggle::make('is_active')
                            ->label('Status Aktif')
                            ->default(true)
                            ->helperText('Jika aktif, lowongan dapat dilihat dan dilamar oleh mahasiswa.')
                            ->inline(false)
                            ->columnSpan(1),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Detail Keahlian & Waktu')
                    ->description('Tentukan posisi yang dibuka, kuota peserta, dan batas waktu pendaftaran.')
                    ->icon('heroicon-o-briefcase')
                    ->schema([
                        TagsInput::make('position')
                            ->label('Posisi yang Dibutuhkan')
                            ->placeholder('Ketik nama posisi, lalu Enter...')
                            ->required()
                            ->columnSpanFull(),

                        TextInput::make('quota')
                            ->label('Kuota Penerimaan')
                            ->placeholder('Contoh: 3')
                            ->required()
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(100),

                        DatePicker::make('end_date')
                            ->label('Batas Pendaftaran')
                            ->required()
                            ->native(false)
                            ->displayFormat('d M Y')
                            ->placeholder('Pilih tanggal'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Deskripsi Pekerjaan / Persyaratan')
                    ->description('Penjelasan rinci mengenai tugas dan persyaratan kandidat.')
                    ->icon('heroicon-o-document-text')
                    ->schema([
                        RichEditor::make('description')
                            ->label('Deskripsi Lengkap')
                            ->placeholder('Tuliskan deskripsi pekerjaan, kriteria mahasiswa, dan informasi penting lainnya...')
                            ->required()
                            ->columnSpanFull(),
                    ])
                    ->columns(1)
                    ->columnSpanFull(),
            ]);
    }
}
