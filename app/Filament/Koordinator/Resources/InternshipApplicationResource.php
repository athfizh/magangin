<?php

namespace App\Filament\Koordinator\Resources;

use App\Filament\Koordinator\Resources\InternshipApplicationResource\Pages;
use App\Models\InternshipApplication;
use App\Models\Dosen;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Actions\EditAction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;
use UnitEnum;

class InternshipApplicationResource extends Resource
{
    protected static ?string $model = InternshipApplication::class;
    protected static string|UnitEnum|null $navigationGroup = 'Master Magang';

    protected static ?int $navigationSort = 1;

    public static function getNavigationIcon(): string|\BackedEnum|null
    {
        return 'heroicon-o-document-check';
    }

    public static function getNavigationLabel(): string
    {
        return 'Pendaftaran Magang';
    }

    public static function getModelLabel(): string
    {
        return 'Pendaftaran Magang';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Pendaftaran Magang';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                // ═══════════════════════════════════════
                // 1. INFORMASI PENDAFTAR & LOWONGAN
                // ═══════════════════════════════════════
                Section::make('Informasi Pendaftar & Lowongan')
                    ->description('Detail mahasiswa yang mendaftar dan lowongan yang dipilih.')
                    ->icon('heroicon-o-information-circle')
                    ->schema([
                        Forms\Components\Placeholder::make('active_period')
                            ->label('Periode Magang')
                            ->content(fn($record) => $record && $record->internshipPeriod ? $record->internshipPeriod->name : (\App\Models\InternshipPeriod::where('is_active', true)->value('name') ?? 'Belum ada periode aktif'))
                            ->columnSpanFull(),

                        Forms\Components\Placeholder::make('student_name')
                            ->label('Nama Mahasiswa')
                            ->content(fn($record) => $record?->student?->studentProfile?->full_name ?? '-')
                            ->columnSpan(1),

                        Forms\Components\Placeholder::make('student_nim')
                            ->label('NIM')
                            ->content(fn($record) => $record?->student?->username ?? '-')
                            ->columnSpan(1),

                        Forms\Components\Placeholder::make('student_email')
                            ->label('Email Mahasiswa')
                            ->content(fn($record) => $record?->student?->studentProfile?->email ?? '-')
                            ->columnSpan(1),

                        Forms\Components\Placeholder::make('student_hp')
                            ->label('Nomor WhatsApp / HP')
                            ->content(fn($record) => $record?->student?->studentProfile?->no_hp ?? '-')
                            ->columnSpan(1),

                        Forms\Components\Placeholder::make('student_prodi')
                            ->label('Program Studi / Kelas / Angkatan')
                            ->content(function ($record) {
                                $profile = $record?->student?->studentProfile;
                                return $profile ? "{$profile->program_studi} / {$profile->kelas} / Angkatan {$profile->angkatan} (Smt {$profile->semester})" : '-';
                            })
                            ->columnSpan(1),

                        Forms\Components\Placeholder::make('vacancy_company')
                            ->label('Perusahaan / Instansi')
                            ->content(fn($record) => $record?->vacancy?->company_name ?? '-')
                            ->columnSpan(1),

                        Forms\Components\Placeholder::make('position')
                            ->label('Posisi yang Dilamar')
                            ->content(fn($record) => $record?->position ?? '-')
                            ->columnSpan(1),

                        Forms\Components\Placeholder::make('applied_at_info')
                            ->label('Tanggal Mendaftar')
                            ->content(fn($record) => $record?->applied_at ? $record->applied_at->format('d M Y, H:i') : '-')
                            ->columnSpan(1),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                // ═══════════════════════════════════════
                // 2. KEAHLIAN & BERKAS
                // ═══════════════════════════════════════
                Section::make('Keahlian & Berkas Mahasiswa')
                    ->description('Keahlian dan dokumen pendukung mahasiswa.')
                    ->icon('heroicon-o-document-text')
                    ->schema([
                        Forms\Components\Placeholder::make('skills')
                            ->label('Keahlian (Skills)')
                            ->content(fn($record) => $record?->student?->studentProfile?->skills ? implode(', ', $record->student->studentProfile->skills) : '-')
                            ->columnSpanFull(),

                        Forms\Components\Placeholder::make('portofolio_url')
                            ->label('Portofolio')
                            ->content(function ($record) {
                                $url = $record?->student?->studentProfile?->portofolio_url;
                                if ($url) {
                                    return new HtmlString("<a href='{$url}' target='_blank' style='color: rgb(37, 99, 235); text-decoration: underline;'>Lihat Portofolio</a>");
                                }
                                return '-';
                            })
                            ->columnSpan(1),

                        Forms\Components\Placeholder::make('cv_path')
                            ->label('CV / Resume')
                            ->content(function ($record) {
                                $path = $record?->student?->studentProfile?->cv_path;
                                if ($path) {
                                    $url = Storage::disk('public')->url($path);
                                    return new HtmlString("<a href='{$url}' target='_blank' style='color: rgb(37, 99, 235); text-decoration: underline;'>Lihat / Download CV</a>");
                                }
                                return '-';
                            })
                            ->columnSpan(1),

                        Forms\Components\Placeholder::make('khs_path')
                            ->label('KHS')
                            ->content(function ($record) {
                                $path = $record?->student?->studentProfile?->khs_path;
                                if ($path) {
                                    $url = Storage::disk('public')->url($path);
                                    return new HtmlString("<a href='{$url}' target='_blank' style='color: rgb(37, 99, 235); text-decoration: underline;'>Lihat / Download KHS</a>");
                                }
                                return '-';
                            })
                            ->columnSpan(1),
                    ])
                    ->columns(3)
                    ->columnSpanFull(),

                // ═══════════════════════════════════════
                // 3. KEPUTUSAN & DOSEN PEMBIMBING
                // ═══════════════════════════════════════
                Section::make('Evaluasi & Keputusan')
                    ->description('Tentukan status pendaftaran dan pilih Dosen Pembimbing jika diterima.')
                    ->icon('heroicon-o-check-badge')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->label('Status Pendaftaran')
                            ->options([
                                'pending' => 'Pending',
                                'accepted' => 'Diterima',
                                'rejected' => 'Ditolak',
                            ])
                            ->required()
                            ->live() // Memicu re-render komponen yang bergantung padanya
                            ->columnSpanFull(),

                        Forms\Components\Select::make('lecturer_id')
                            ->label('Dosen Pembimbing')
                            ->placeholder('Cari nama atau NIP dosen...')
                            ->searchable()
                            ->getSearchResultsUsing(function (string $search): array {
                                return Dosen::where(function (Builder $q) use ($search) {
                                    $q->where('full_name', 'like', "%{$search}%")
                                        ->orWhere('nip', 'like', "%{$search}%");
                                })
                                    ->orderBy('program_studi')
                                    ->orderBy('full_name')
                                    ->get()
                                    ->mapWithKeys(fn(Dosen $d) => [
                                        $d->id => "{$d->full_name} — {$d->program_studi} (sisa {$d->quota} slot)",
                                    ])
                                    ->toArray();
                            })
                            ->getOptionLabelUsing(
                                fn($value): ?string => Dosen::find($value)
                                ? Dosen::find($value)->full_name . ' — ' . Dosen::find($value)->program_studi
                                : null
                            )
                            // Hanya tampil jika status accepted
                            ->visible(fn(Get $get) => $get('status') === 'accepted')
                            // Wajib diisi jika status accepted
                            ->required(fn(Get $get) => $get('status') === 'accepted')
                            ->helperText(
                                fn($state) => $state
                                ? (fn(Dosen $d) => "Sisa kuota: {$d->quota} slot | Prodi: {$d->program_studi} | NIP: {$d->nip}")(Dosen::find($state))
                                : 'Ketik nama atau NIP untuk mencari dosen pembimbing.'
                            )
                            ->columnSpanFull(),

                        Forms\Components\Textarea::make('notes')
                            ->label('Catatan Koordinator')
                            ->placeholder('Tambahkan catatan atau alasan (opsional)...')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])
                    ->columns(1)
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            // Filter: Hanya tampilkan aplikasi untuk lowongan milik koordinator ini
            ->modifyQueryUsing(fn(Builder $query) => $query->whereHas('vacancy', function (Builder $q) {
                $q->where('coordinator_id', Auth::id());
            }))
            ->columns([
                Tables\Columns\TextColumn::make('student.studentProfile.full_name')
                    ->label('Mahasiswa')
                    ->searchable()
                    ->sortable()
                    ->weight('medium'),

                Tables\Columns\TextColumn::make('vacancy.company_name')
                    ->label('Lowongan')
                    ->searchable()
                    ->sortable()
                    ->description(fn($record) => $record?->position ? 'Posisi: ' . $record->position : ''),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'accepted',
                        'danger' => 'rejected',
                    ])
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'pending' => 'Pending',
                        'accepted' => 'Diterima',
                        'rejected' => 'Ditolak',
                        default => $state,
                    }),

                Tables\Columns\TextColumn::make('lecturer.full_name')
                    ->label('Dosen')
                    ->placeholder('-'),

                Tables\Columns\TextColumn::make('applied_at')
                    ->label('Tgl Mendaftar')
                    ->dateTime('d M Y')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'accepted' => 'Diterima',
                        'rejected' => 'Ditolak',
                    ]),
            ])
            ->actions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([])
            ->defaultSort('applied_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListInternshipApplications::route('/'),
            'view' => Pages\ViewInternshipApplication::route('/{record}'),
            'edit' => Pages\EditInternshipApplication::route('/{record}/edit'),
        ];
    }
}
