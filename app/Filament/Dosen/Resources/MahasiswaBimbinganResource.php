<?php

namespace App\Filament\Dosen\Resources;

use App\Filament\Dosen\Resources\MahasiswaBimbinganResource\Pages;
use App\Models\Dosen;
use App\Models\InternshipApplication;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms;
use Filament\Actions\ViewAction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;
use UnitEnum;

class MahasiswaBimbinganResource extends Resource
{
    protected static ?string $model = InternshipApplication::class;

    /**
     * Ikon navigasi panel Dosen.
     */
    public static function getNavigationIcon(): string|\BackedEnum|null
    {
        return 'heroicon-o-academic-cap';
    }

    protected static string|UnitEnum|null $navigationGroup = 'Master Data';

    protected static ?int $navigationSort = 1;

    /**
     * Label navigasi.
     */
    public static function getNavigationLabel(): string
    {
        return 'Mahasiswa Bimbingan';
    }

    /**
     * Label model tunggal.
     */
    public static function getModelLabel(): string
    {
        return 'Mahasiswa Bimbingan';
    }

    /**
     * Label model jamak.
     */
    public static function getPluralModelLabel(): string
    {
        return 'Mahasiswa Bimbingan';
    }

    /**
     * Form read-only — menampilkan detail lengkap mahasiswa dan lowongan.
     */
    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                // ═════════════════════════════════════════
                // 1. DATA MAHASISWA
                // ═════════════════════════════════════════
                Section::make('Data Mahasiswa')
                    ->description('Informasi profil mahasiswa bimbingan.')
                    ->icon('heroicon-o-user')
                    ->schema([
                        Forms\Components\Placeholder::make('photo')
                            ->label('Foto')
                            ->content(function ($record) {
                                $path = $record?->student?->studentProfile?->photo_path;
                                if ($path) {
                                    $url = Storage::disk('public')->url($path);
                                    return new HtmlString(
                                        "<img src='{$url}' class='rounded-full object-cover ring-2 ring-blue-200' style='width: 6rem; height: 6rem; object-fit: cover;' />"
                                    );
                                }
                                return '—';
                            })
                            ->columnSpanFull(),

                        Forms\Components\Placeholder::make('full_name')
                            ->label('Nama Lengkap')
                            ->content(fn($record) => $record?->student?->studentProfile?->full_name ?? '—')
                            ->columnSpan(1),

                        Forms\Components\Placeholder::make('nim')
                            ->label('NIM')
                            ->content(fn($record) => $record?->student?->username ?? '—')
                            ->columnSpan(1),

                        Forms\Components\Placeholder::make('email')
                            ->label('Email')
                            ->content(fn($record) => $record?->student?->studentProfile?->email ?? '—')
                            ->columnSpan(1),

                        Forms\Components\Placeholder::make('no_hp')
                            ->label('No. WhatsApp / HP')
                            ->content(fn($record) => $record?->student?->studentProfile?->no_hp ?? '—')
                            ->columnSpan(1),

                        Forms\Components\Placeholder::make('prodi')
                            ->label('Program Studi / Kelas / Semester')
                            ->content(function ($record) {
                                $p = $record?->student?->studentProfile;
                                return $p
                                    ? "{$p->program_studi} / {$p->kelas} / Semester {$p->semester}"
                                    : '—';
                            })
                            ->columnSpan(1),

                        Forms\Components\Placeholder::make('angkatan')
                            ->label('Angkatan')
                            ->content(fn($record) => $record?->student?->studentProfile?->angkatan ?? '—')
                            ->columnSpan(1),

                        Forms\Components\Placeholder::make('skills')
                            ->label('Keahlian (Skills)')
                            ->content(function ($record) {
                                $skills = $record?->student?->studentProfile?->skills;
                                return $skills ? implode(', ', $skills) : '—';
                            })
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                // ═════════════════════════════════════════
                // 2. BERKAS MAHASISWA
                // ═════════════════════════════════════════
                Section::make('Berkas Mahasiswa')
                    ->description('CV, KHS, dan portofolio yang diunggah mahasiswa.')
                    ->icon('heroicon-o-document-text')
                    ->schema([
                        Forms\Components\Placeholder::make('cv_path')
                            ->label('CV / Resume')
                            ->content(function ($record) {
                                $path = $record?->student?->studentProfile?->cv_path;
                                if ($path) {
                                    $url = Storage::disk('public')->url($path);
                                    return new HtmlString(
                                        "<a href='{$url}' target='_blank' style='color:rgb(37,99,235);text-decoration:underline;'>Lihat / Download CV</a>"
                                    );
                                }
                                return '—';
                            })
                            ->columnSpan(1),

                        Forms\Components\Placeholder::make('khs_path')
                            ->label('KHS')
                            ->content(function ($record) {
                                $path = $record?->student?->studentProfile?->khs_path;
                                if ($path) {
                                    $url = Storage::disk('public')->url($path);
                                    return new HtmlString(
                                        "<a href='{$url}' target='_blank' style='color:rgb(37,99,235);text-decoration:underline;'>Lihat / Download KHS</a>"
                                    );
                                }
                                return '—';
                            })
                            ->columnSpan(1),

                        Forms\Components\Placeholder::make('portofolio_url')
                            ->label('Portofolio')
                            ->content(function ($record) {
                                $url = $record?->student?->studentProfile?->portofolio_url;
                                if ($url) {
                                    return new HtmlString(
                                        "<a href='{$url}' target='_blank' style='color:rgb(37,99,235);text-decoration:underline;'>Buka Portofolio</a>"
                                    );
                                }
                                return '—';
                            })
                            ->columnSpan(1),
                    ])
                    ->columns(3)
                    ->columnSpanFull(),

                // ═════════════════════════════════════════
                // 3. DETAIL LOWONGAN MAGANG
                // ═════════════════════════════════════════
                Section::make('Lowongan Magang yang Dilamar')
                    ->description('Informasi perusahaan dan posisi tempat mahasiswa magang.')
                    ->icon('heroicon-o-briefcase')
                    ->schema([
                        Forms\Components\Placeholder::make('company_name')
                            ->label('Perusahaan / Instansi')
                            ->content(fn($record) => $record?->vacancy?->mitra->name ?? '—')
                            ->columnSpan(1),

                        Forms\Components\Placeholder::make('position')
                            ->label('Posisi yang Dilamar')
                            ->content(fn($record) => $record?->position ?? '—')
                            ->columnSpan(1),

                        Forms\Components\Placeholder::make('location')
                            ->label('Lokasi')
                            ->content(fn($record) => $record?->vacancy?->mitra->address ?? '—')
                            ->columnSpan(1),

                        Forms\Components\Placeholder::make('applied_at')
                            ->label('Tanggal Diterima')
                            ->content(fn($record) => $record?->processed_at
                                ? $record->processed_at->format('d M Y, H:i')
                                : ($record?->applied_at?->format('d M Y, H:i') ?? '—'))
                            ->columnSpan(1),

                        Forms\Components\Placeholder::make('period')
                            ->label('Periode Magang')
                            ->content(fn($record) => $record?->internshipPeriod?->name ?? '—')
                            ->columnSpan(1),

                        Forms\Components\Placeholder::make('notes')
                            ->label('Catatan Koordinator')
                            ->content(fn($record) => $record?->notes ?? '—')
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }

    /**
     * Tabel daftar mahasiswa bimbingan.
     * Hanya menampilkan data milik dosen yang sedang login.
     */
    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function (Builder $query) {
                $dosenUser = Auth::user();
                $dosen = Dosen::where('user_id', $dosenUser?->id)->first();

                if (!$dosen) {
                    // Jika user bukan dosen terdaftar, kembalikan kosong
                    $query->whereRaw('1 = 0');
                    return;
                }

                $query->where('lecturer_id', $dosen->id)
                    ->where('status', 'accepted');
            })
            ->columns([
                Tables\Columns\TextColumn::make('student.studentProfile.nim')
                    ->label('NIM')
                    ->searchable()
                    ->sortable()
                    ->weight('medium'),

                Tables\Columns\TextColumn::make('student.studentProfile.full_name')
                    ->label('Nama Mahasiswa')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('student.studentProfile.program_studi')
                    ->label('Prodi')
                    ->badge()
                    ->colors([
                        'primary' => fn($state) => in_array($state, ['TI', 'SIB', 'PPLS']),
                    ]),

                Tables\Columns\TextColumn::make('vacancy.company_name')
                    ->label('Perusahaan')
                    ->searchable()
                    ->description(fn($record) => $record?->position ? 'Posisi: ' . $record->position : ''),

                Tables\Columns\TextColumn::make('processed_at')
                    ->label('Tgl Diterima')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->placeholder('—'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('program_studi')
                    ->label('Program Studi')
                    ->options([
                        'TI' => 'Teknik Informatika (TI)',
                        'SIB' => 'Sistem Informasi Bisnis (SIB)',
                        'PPLS' => 'PPLS',
                    ])
                    ->query(
                        fn(Builder $query, array $data) => $data['value']
                        ? $query->whereHas('student.studentProfile', fn($q) => $q->where('program_studi', $data['value']))
                        : $query
                    ),
            ])
            ->actions([
                ViewAction::make()->label('Lihat Detail'),
            ])
            ->bulkActions([])
            ->defaultSort('processed_at', 'desc')
            ->emptyStateHeading('Belum ada mahasiswa bimbingan')
            ->emptyStateDescription('Mahasiswa akan muncul di sini setelah koordinator mendelegasikan mereka kepada Anda.')
            ->emptyStateIcon('heroicon-o-academic-cap');
    }

    /**
     * Halaman-halaman yang tersedia — hanya View (tidak ada Edit/Create).
     */
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMahasiswaBimbingan::route('/'),
            'view' => Pages\ViewMahasiswaBimbingan::route('/{record}'),
        ];
    }
}
