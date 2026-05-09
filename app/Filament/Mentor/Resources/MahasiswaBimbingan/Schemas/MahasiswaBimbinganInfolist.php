<?php

namespace App\Filament\Mentor\Resources\MahasiswaBimbingan\Schemas;

use Filament\Forms\Components\Placeholder;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;

class MahasiswaBimbinganInfolist
{
    /**
     * Infolist read-only detail mahasiswa bimbingan.
     */
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Data Mahasiswa')
                    ->description('Informasi profil mahasiswa bimbingan.')
                    ->icon('heroicon-o-user')
                    ->schema([
                        TextEntry::make('photo')
                            ->label('Foto')
                            ->state(function ($record) {
                                $path = $record?->student?->studentProfile?->photo_path;
                                if ($path) {
                                    $url = Storage::disk('public')->url($path);
                                    return new HtmlString(
                                        "<img src='{$url}' style='height:100px; width:100px; border-radius:50%; object-fit:cover;' />"
                                    );
                                }
                                return '—';
                            })
                            ->columnSpanFull(),

                        TextEntry::make('student.studentProfile.full_name')
                            ->label('Nama Lengkap')
                            ->columnSpan(1),

                        TextEntry::make('student.username')
                            ->label('NIM')
                            ->columnSpan(1),

                        TextEntry::make('student.studentProfile.email')
                            ->label('Email')
                            ->columnSpan(1)
                            ->placeholder('—'),

                        TextEntry::make('student.studentProfile.no_hp')
                            ->label('No. WhatsApp / HP')
                            ->columnSpan(1)
                            ->placeholder('—'),

                        TextEntry::make('prodi_kelas_semester')
                            ->label('Program Studi / Kelas / Semester')
                            ->state(function ($record) {
                                $p = $record?->student?->studentProfile;
                                return $p
                                    ? "{$p->program_studi} / {$p->kelas} / Semester {$p->semester}"
                                    : '—';
                            })
                            ->columnSpan(1),

                        TextEntry::make('skills')
                            ->label('Keahlian (Skills)')
                            ->state(function ($record) {
                                $skills = $record?->student?->studentProfile?->skills;
                                return $skills ? implode(', ', $skills) : '—';
                            })
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Berkas Mahasiswa')
                    ->description('CV, KHS, dan portofolio yang diunggah mahasiswa.')
                    ->icon('heroicon-o-document-text')
                    ->schema([
                        TextEntry::make('cv')
                            ->label('CV / Resume')
                            ->state(function ($record) {
                                $path = $record?->student?->studentProfile?->cv_path;
                                if ($path) {
                                    $url = Storage::disk('public')->url($path);
                                    return new HtmlString(
                                        "<a href='{$url}' target='_blank' style='color:rgb(217,119,6);text-decoration:underline;'>Lihat / Download CV</a>"
                                    );
                                }
                                return '—';
                            })
                            ->columnSpan(1),

                        TextEntry::make('khs')
                            ->label('KHS')
                            ->state(function ($record) {
                                $path = $record?->student?->studentProfile?->khs_path;
                                if ($path) {
                                    $url = Storage::disk('public')->url($path);
                                    return new HtmlString(
                                        "<a href='{$url}' target='_blank' style='color:rgb(217,119,6);text-decoration:underline;'>Lihat / Download KHS</a>"
                                    );
                                }
                                return '—';
                            })
                            ->columnSpan(1),

                        TextEntry::make('portofolio')
                            ->label('Portofolio')
                            ->state(function ($record) {
                                $url = $record?->student?->studentProfile?->portofolio_url;
                                if ($url) {
                                    return new HtmlString(
                                        "<a href='{$url}' target='_blank' style='color:rgb(217,119,6);text-decoration:underline;'>Buka Portofolio</a>"
                                    );
                                }
                                return '—';
                            })
                            ->columnSpan(1),
                    ])
                    ->columns(3)
                    ->columnSpanFull(),

                Section::make('Lowongan Magang yang Dilamar')
                    ->description('Informasi perusahaan dan posisi tempat mahasiswa magang.')
                    ->icon('heroicon-o-briefcase')
                    ->schema([
                        TextEntry::make('vacancy.mitra.name')
                            ->label('Perusahaan / Instansi')
                            ->columnSpan(1)
                            ->placeholder('—'),

                        TextEntry::make('position')
                            ->label('Posisi yang Dilamar')
                            ->columnSpan(1)
                            ->placeholder('—'),

                        TextEntry::make('processed_at')
                            ->label('Tanggal Diterima')
                            ->dateTime('d M Y, H:i')
                            ->columnSpan(1)
                            ->placeholder('—'),

                        TextEntry::make('internshipPeriod.name')
                            ->label('Periode Magang')
                            ->columnSpan(1)
                            ->placeholder('—'),

                        TextEntry::make('notes')
                            ->label('Catatan Koordinator')
                            ->columnSpanFull()
                            ->placeholder('—'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}
