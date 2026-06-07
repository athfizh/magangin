<?php

namespace App\Filament\Koordinator\Resources\InternshipApplications\Schemas;


use App\Models\Mentor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;
use App\Models\Dosen;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Filament\Forms\Components\TextInput;

class InternshipApplicationForm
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
                                    return new HtmlString("<a href='{$url}' target='_blank' style='color: rgb(37, 99, 235); text-decoration: underline;'>Lihat Portofolio</a>");
                                }
                                return '-';
                            })
                            ->columnSpan(1),

                        TextEntry::make('cv_path')
                            ->label('CV / Resume')
                            ->state(function ($record) {
                                $path = $record?->student?->studentProfile?->cv_path;
                                if ($path) {
                                    $url = Storage::disk('public')->url($path);
                                    return new HtmlString("<a href='{$url}' target='_blank' style='color: rgb(37, 99, 235); text-decoration: underline;'>Lihat / Download CV</a>");
                                }
                                return '-';
                            })
                            ->columnSpan(1),

                        TextEntry::make('khs_path')
                            ->label('KHS')
                            ->state(function ($record) {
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

                Section::make('Evaluasi & Keputusan')
                    ->description('Tentukan status pendaftaran dan pilih Dosen Pembimbing jika diterima.')
                    ->icon('heroicon-o-check-badge')
                    ->schema([
                        Select::make('status')
                            ->label('Status Pendaftaran')
                            ->options([
                                'pending' => 'Pending',
                                'accepted' => 'Diterima',
                                'rejected' => 'Ditolak',
                            ])
                            ->required()
                            ->live() // Memicu re-render komponen yang bergantung padanya
                            ->columnSpanFull(),

                        Select::make('lecturer_id')
                            ->label('Dosen Pembimbing')
                            ->placeholder('Cari nama atau NIP dosen...')
                            ->searchable()->options(
                                fn($record) => Dosen::query()
                                    ->when(
                                        $record?->student?->studentProfile?->program_studi,
                                        fn(Builder $query, string $programStudi) => $query->where('program_studi', $programStudi)
                                    )
                                    ->orderBy('program_studi')
                                    ->orderBy('full_name')
                                    ->limit(50)
                                    ->get()
                                    ->mapWithKeys(fn(Dosen $d) => [
                                        $d->id => "{$d->full_name} — {$d->program_studi} (sisa {$d->quota} slot)",
                                    ])
                                    ->toArray()
                            )
                            ->getSearchResultsUsing(function (string $search, $record): array {
                                return Dosen::where(function (Builder $q) use ($search) {
                                    $q->where('full_name', 'like', "%{$search}%")
                                        ->orWhere('nip', 'like', "%{$search}%");
                                })
                                    ->when(
                                        $record?->student?->studentProfile?->program_studi,
                                        fn(Builder $query, string $programStudi) => $query->where('program_studi', $programStudi)
                                    )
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
                            ->visible(fn(Get $get) => $get('status') === 'accepted')
                            ->required(fn(Get $get) => $get('status') === 'accepted')
                            ->columnSpanFull(),
                        Select::make('mentor_id')
                            ->label('Pembimbing Lapangan (Mentor)')
                            ->placeholder('Cari nama mentor ...')
                            ->searchable()->options(
                                fn($record) => Mentor::query()
                                    ->where('mitra_id', $record->vacancy->mitra_id)
                                    ->orderBy('full_name')
                                    ->limit(50)
                                    ->get()
                                    ->mapWithKeys(fn(Mentor $d) => [
                                        $d->id => "{$d->full_name} — {$d->mitra->name}",
                                    ])
                                    ->toArray()
                            )
                            ->getSearchResultsUsing(function (string $search, $record): array {
                                return Mentor::where(function (Builder $q) use ($search) {
                                    $q->where('full_name', 'like', "%{$search}%");
                                })
                                    ->where('mitra_id', $record->vacancy->mitra_id)
                                    ->orderBy('full_name')
                                    ->get()
                                    ->mapWithKeys(fn(Mentor $d) => [
                                        $d->id => "{$d->full_name} — {$d->mitra->name}",
                                    ])
                                    ->toArray();
                            })
                            ->getOptionLabelUsing(
                                fn($value): ?string => Mentor::find($value)
                                ? Mentor::find($value)->full_name
                                : null
                            )
                            ->createOptionForm([
                                TextInput::make('full_name')
                                    ->label('Nama Lengkap Mentor')
                                    ->required()
                                    ->maxLength(255),
                            ])
                            ->createOptionUsing(function (array $data, $record) {
                                return DB::transaction(function () use ($data, $record) {
                                    // Generate Username (lowercase full_name + random number)
                                    $baseUsername = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $data['full_name']));
                                    $username = $baseUsername . rand(1000, 9999);

                                    // Create User account
                                    $user = User::create([
                                        'username' => $username,
                                        'password' => Hash::make($data['full_name']),
                                        'role' => 'mentor',
                                        'is_active' => true,
                                    ]);
                                    // Create Mentor profile
                                    $mentor = Mentor::create([
                                        'user_id' => $user->id,
                                        'mitra_id' => $record->vacancy->mitra_id,
                                        'full_name' => $data['full_name'],
                                    ]);
                                    return $mentor->id;
                                });
                            })
                            ->helperText('Jika nama mentor belum ada di dalam daftar, Anda dapat menambahkannya langsung melalui tombol "+". Sistem akan otomatis membuat akun untuk mentor tersebut.')
                            ->visible(fn(Get $get) => $get('status') === 'accepted')
                            ->required(fn(Get $get) => $get('status') === 'accepted')
                            ->columnSpanFull(),

                        Textarea::make('notes')
                            ->label('Catatan Koordinator')
                            ->placeholder('Tambahkan catatan atau alasan (opsional)...')
                            ->visible(fn(Get $get) => $get('status') === 'rejected')
                            ->required(fn(Get $get) => $get('status') === 'rejected')
                            ->columnSpanFull(),
                    ])
                    ->columns(1)
                    ->columnSpanFull(),
            ]);
    }
}
