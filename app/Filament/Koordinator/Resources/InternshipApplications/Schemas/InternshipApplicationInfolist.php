<?php

namespace App\Filament\Koordinator\Resources\InternshipApplications\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;

class InternshipApplicationInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Pendaftar & Lowongan')
                    ->description('Detail mahasiswa yang mendaftar dan lowongan yang dipilih.')
                    ->icon('heroicon-o-information-circle')
                    ->schema([
                        TextEntry::make('active_period')
                            ->label('Periode Magang')
                            ->state(fn($record) => $record && $record->internshipPeriod ? $record->internshipPeriod->name : (\App\Models\InternshipPeriod::where('is_active', true)->value('name') ?? 'Belum ada periode aktif'))
                            ->columnSpanFull(),

                        TextEntry::make('student_name')
                            ->label('Nama Mahasiswa')
                            ->state(fn($record) => $record?->student?->studentProfile?->full_name ?? '-')
                            ->columnSpan(1),

                        TextEntry::make('student_nim')
                            ->label('NIM')
                            ->state(fn($record) => $record?->student?->username ?? '-')
                            ->columnSpan(1),

                        TextEntry::make('student_email')
                            ->label('Email Mahasiswa')
                            ->state(fn($record) => $record?->student?->studentProfile?->email ?? '-')
                            ->columnSpan(1),

                        TextEntry::make('student_hp')
                            ->label('Nomor WhatsApp / HP')
                            ->state(fn($record) => $record?->student?->studentProfile?->no_hp ?? '-')
                            ->columnSpan(1),

                        TextEntry::make('student_prodi')
                            ->label('Program Studi / Kelas / Angkatan')
                            ->state(function ($record) {
                                $profile = $record?->student?->studentProfile;
                                return $profile ? "{$profile->program_studi} / {$profile->kelas} / Angkatan {$profile->angkatan} (Smt {$profile->semester})" : '-';
                            })
                            ->columnSpan(1),

                        TextEntry::make('vacancy_company')
                            ->label('Perusahaan / Instansi')
                            ->state(fn($record) => $record?->vacancy?->company_name ?? '-')
                            ->columnSpan(1),

                        TextEntry::make('position')
                            ->label('Posisi yang Dilamar')
                            ->state(fn($record) => $record?->position ?? '-')
                            ->columnSpan(1),

                        TextEntry::make('applied_at_info')
                            ->label('Tanggal Mendaftar')
                            ->state(fn($record) => $record?->applied_at ? $record->applied_at->format('d M Y, H:i') : '-')
                            ->columnSpan(1),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Keahlian & Berkas Mahasiswa')
                    ->description('Keahlian dan dokumen pendukung mahasiswa.')
                    ->icon('heroicon-o-document-text')
                    ->schema([
                        TextEntry::make('skills')
                            ->label('Keahlian (Skills)')
                            ->state(fn($record) => $record?->student?->studentProfile?->skills ? implode(', ', $record->student->studentProfile->skills) : '-')
                            ->columnSpanFull(),

                        TextEntry::make('portofolio_url')
                            ->label('Portofolio')
                            ->state(function ($record) {
                                $url = $record?->student?->studentProfile?->portofolio_url;
                                if ($url) {
                                    return new \Illuminate\Support\HtmlString("<a href='{$url}' target='_blank' style='color: rgb(37, 99, 235); text-decoration: underline;'>Lihat Portofolio</a>");
                                }
                                return '-';
                            })
                            ->columnSpan(1),

                        TextEntry::make('cv_path')
                            ->label('CV / Resume')
                            ->state(function ($record) {
                                $path = $record?->student?->studentProfile?->cv_path;
                                if ($path) {
                                    $url = \Illuminate\Support\Facades\Storage::disk('public')->url($path);
                                    return new \Illuminate\Support\HtmlString("<a href='{$url}' target='_blank' style='color: rgb(37, 99, 235); text-decoration: underline;'>Lihat / Download CV</a>");
                                }
                                return '-';
                            })
                            ->columnSpan(1),

                        TextEntry::make('khs_path')
                            ->label('KHS')
                            ->state(function ($record) {
                                $path = $record?->student?->studentProfile?->khs_path;
                                if ($path) {
                                    $url = \Illuminate\Support\Facades\Storage::disk('public')->url($path);
                                    return new \Illuminate\Support\HtmlString("<a href='{$url}' target='_blank' style='color: rgb(37, 99, 235); text-decoration: underline;'>Lihat / Download KHS</a>");
                                }
                                return '-';
                            })
                            ->columnSpan(1),
                    ])
                    ->columns(3)
                    ->columnSpanFull(),

                Section::make('Evaluasi & Keputusan')
                    ->description('Informasi hasil evaluasi pendaftaran.')
                    ->icon('heroicon-o-check-badge')
                    ->schema([
                        TextEntry::make('status')
                            ->badge()->formatStateUsing(fn(string $state) => match ($state) {
                                'pending' => 'Pending',
                                'accepted' => 'Diterima',
                                'rejected' => 'Ditolak',
                            }),
                        TextEntry::make('lecturer.full_name')
                            ->label('Dosen Pembimbing'),
                        TextEntry::make('mentor.full_name')
                            ->label('Pembimbing Lapangan (Mentor)'),

                        TextEntry::make('notes')
                            ->label('Catatan Koordinator')
                            ->placeholder('-'),
                    ])
                    ->columns(1)
                    ->columnSpanFull(),
            ]);
    }
}
