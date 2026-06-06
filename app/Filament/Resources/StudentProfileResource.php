<?php

namespace App\Filament\Resources;

use App\Filament\Imports\StudentProfileImporter;
use App\Filament\Resources\StudentProfileResource\Pages;
use App\Models\StudentProfile;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\ImportAction;
use Filament\Actions\ViewAction;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

/**
 * Filament v4 Resource for StudentProfile CRUD in Admin Panel.
 * When creating a new profile, a User account is also created automatically
 * with the NIM as the username and a randomly generated password.
 */
class StudentProfileResource extends Resource
{
    protected static ?string $model = StudentProfile::class;

    public static function getNavigationIcon(): string|\BackedEnum|null
    {
        return 'heroicon-o-academic-cap';
    }

    public static function getNavigationLabel(): string
    {
        return 'Mahasiswa';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'DATA MASTER AKTOR';
    }

    public static function getModelLabel(): string
    {
        return 'Mahasiswa';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Mahasiswa';
    }



    // public static function getNavigationGroup(): ?string
    // {
    //     return null;
    // }

    public static function getNavigationSort(): ?int
    {
        return 1;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([

                // ═══════════════════════════════════════
                // 1. AKUN PENGGUNA — full width
                // ═══════════════════════════════════════
                Section::make('Akun Pengguna')
                    ->description('Username diambil otomatis dari NIM. Password di-generate secara acak saat akun pertama kali dibuat.')
                    ->icon('heroicon-o-user-circle')
                    ->schema([
                        Forms\Components\Toggle::make('is_active_user')
                            ->label('Akun Aktif')
                            ->default(true)

                            ->helperText('Jika dinonaktifkan, mahasiswa tidak dapat login.')
                            ->visible(fn($livewire) => $livewire instanceof Pages\CreateStudentProfile),

                        Forms\Components\Placeholder::make('username_info')
                            ->label('Username')
                            ->content(fn($record) => $record?->user?->username ?? '-')
                            ->visible(fn($livewire) => $livewire instanceof Pages\EditStudentProfile),

                        Forms\Components\Placeholder::make('role_info')
                            ->label('Role Akun')
                            ->content(fn($record) => match ($record?->user?->role) {
                                'student' => 'Mahasiswa',
                                'supervisor' => 'Dosen Pembimbing',
                                'intern_coordinator' => 'Koordinator Magang',
                                default => '-',
                            })
                            ->visible(fn($livewire) => $livewire instanceof Pages\EditStudentProfile),
                    ])->hidden(fn($livewire) => $livewire instanceof Pages\ViewStudentProfile)
                    ->columns(2)
                    ->columnSpanFull(),

                // ═══════════════════════════════════════
                // 3. IDENTITAS MAHASISWA — full width
                // ═══════════════════════════════════════
                Section::make('Identitas Mahasiswa')
                    ->description('Informasi pribadi dan data akademik mahasiswa.')
                    ->icon('heroicon-o-identification')
                    ->schema([
                        Forms\Components\Placeholder::make('photo_preview')
                            ->label('Foto Profil Saat Ini')
                            ->content(function (?StudentProfile $record): HtmlString {
                                if (!$record?->photo_path || !Storage::disk('public')->exists($record->photo_path)) {
                                    return new HtmlString('<span class="text-sm text-gray-500 dark:text-gray-400">Belum ada foto profil.</span>');
                                }

                                $url = Storage::disk('public')->url($record->photo_path);
                                $name = e($record->full_name ?? 'Mahasiswa');

                                return new HtmlString(
                                    '<div class="flex items-center gap-4">'
                                    . '<img src="' . e($url) . '" alt="Foto ' . $name . '" class="h-28 w-28 rounded-full object-cover ring-1 ring-gray-200 dark:ring-gray-700">'
                                    . '</div>'
                                );
                            })
                            ->visible(fn($livewire) => $livewire instanceof Pages\EditStudentProfile || $livewire instanceof Pages\ViewStudentProfile)
                            ->columnSpanFull(),

                        Forms\Components\FileUpload::make('photo_path')
                            ->label('Foto Profil')
                            ->image()
                            ->disk('public')
                            ->directory('photos')
                            ->maxSize(2048)
                            ->imageEditor()
                            ->avatar()
                            ->dehydrated(fn($state): bool => filled($state))
                            ->hidden(fn($livewire) => $livewire instanceof Pages\ViewStudentProfile)
                            ->helperText('Maks. 2 MB. Format JPG / PNG.')
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('full_name')
                            ->label('Nama Lengkap')
                            ->placeholder("Mahasiswa JTI 1")
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('nim')
                            ->label('NIM')
                            ->required()
                            ->placeholder("244000000000")
                            ->unique(ignoreRecord: true)
                            ->maxLength(50)
                            ->helperText('NIM akan otomatis menjadi username akun.'),

                        Forms\Components\Select::make('program_studi')
                            ->label('Program Studi')->required()
                            ->options([
                                'TI' => 'Teknik Informatika',
                                'SIB' => 'Sistem Informasi Bisnis',
                                'PPLS' => 'Pengembangan Piranti Lunak Situs ',
                            ])
                            ->native(false)
                            ->placeholder('Pilih Program Studi'),

                        Forms\Components\TextInput::make('kelas')
                            ->label('Kelas')
                            ->required()
                            ->placeholder("2A")
                            ->maxLength(20),

                        Forms\Components\TextInput::make('angkatan')
                            ->label('Angkatan (Tahun Masuk)')
                            ->required()
                            ->numeric()
                            ->placeholder('Misal: 2022')
                            ->minValue(2000)
                            ->maxValue((int) date('Y') + 1),


                        Forms\Components\TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),

                        Forms\Components\TextInput::make('no_hp')
                            ->label('Nomor HP / WhatsApp')
                            ->tel()
                            ->maxLength(20),

                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                // ═══════════════════════════════════════
                // 4. KEAHLIAN — full width
                // ═══════════════════════════════════════
                Section::make('Keahlian')
                    ->description('Tambahkan skill atau kompetensi yang dimiliki mahasiswa.')
                    ->icon('heroicon-o-sparkles')
                    ->schema([
                        Forms\Components\TagsInput::make('skills')
                            ->label('Daftar Keahlian')
                            ->placeholder('Ketik skill lalu tekan Enter...')
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),

                // ═══════════════════════════════════════
                // 5. DOKUMEN MAGANG — full width
                // ═══════════════════════════════════════
                Section::make('Dokumen Magang')
                    ->description('Upload berkas pendukung yang dibutuhkan untuk proses pendaftaran magang.')
                    ->icon('heroicon-o-paper-clip')
                    ->schema([
                        Forms\Components\FileUpload::make('cv_path')
                            ->label('CV ATS')
                            ->disk('public')
                            ->directory('cv')
                            ->acceptedFileTypes(['application/pdf'])
                            ->maxSize(5120)
                            ->helperText('Maks. 5 MB. Format PDF.'),

                        Forms\Components\FileUpload::make('khs_path')
                            ->label('KHS (Kartu Hasil Studi)')
                            ->disk('public')
                            ->directory('khs')
                            ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png'])
                            ->maxSize(5120)
                            ->helperText('Maks. 5 MB. Format PDF / JPG / PNG.'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                // ═══════════════════════════════════════
                // 6. PORTOFOLIO & SOSIAL — full width
                // ═══════════════════════════════════════
                Section::make('Portofolio & Profil Sosial')
                    ->description('Tautan portofolio dan akun platform profesional mahasiswa.')
                    ->icon('heroicon-o-link')
                    ->schema([
                        Forms\Components\TextInput::make('portofolio_url')
                            ->label('Link Portofolio')
                            ->url()
                            ->maxLength(255)
                            ->prefix('https://'),

                        Forms\Components\TextInput::make('linkedin_url')
                            ->label('LinkedIn')
                            ->maxLength(255)
                            ->prefix('linkedin.com/in/'),

                        Forms\Components\TextInput::make('github_url')
                            ->label('GitHub')
                            ->maxLength(255)
                            ->prefix('github.com/'),

                        Forms\Components\TextInput::make('dribbble_url')
                            ->label('Dribbble')
                            ->maxLength(255)
                            ->prefix('dribbble.com/'),

                        Forms\Components\TextInput::make('kaggle_url')
                            ->label('Kaggle')
                            ->maxLength(255)
                            ->prefix('kaggle.com/'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('photo_path')
                    ->label('Foto')
                    ->disk('public')
                    ->circular()
                    ->defaultImageUrl(fn($record) => 'https://ui-avatars.com/api/?name=' . urlencode($record->full_name ?? 'U') . '&color=2563eb&background=EFF6FF'),

                Tables\Columns\TextColumn::make('nim')
                    ->label('NIM')
                    ->searchable()
                    ->copyable(),

                Tables\Columns\TextColumn::make('full_name')
                    ->label('Nama Lengkap')
                    ->searchable(),

                Tables\Columns\TextColumn::make('program_studi')
                    ->label('Program Studi')
                    ->searchable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('angkatan')
                    ->label('Angkatan (Semester)')
                    ->formatStateUsing(fn($record) => $record->angkatan . ' (Smt ' . $record->semester . ')'),
                Tables\Columns\IconColumn::make('user.is_active')
                    ->label('Aktif')
                    ->boolean(),
                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('program_studi')
                    ->label('Program Studi')
                    ->options([
                        'TI' => 'Teknik Informatika',
                        'SIB' => 'Sistem Informasi Bisnis',
                        'PPLS' => 'Pengembangan Piranti Lunak Situs',
                    ]),

                Tables\Filters\SelectFilter::make('angkatan')
                    ->label('Angkatan')
                    ->options(fn() => StudentProfile::pluck('angkatan', 'angkatan')
                        ->filter()
                        ->sort()
                        ->mapWithKeys(fn($v) => [$v => "Angkatan $v"])),
            ])
            ->headerActions([
                Action::make('create')
                    ->label('Tambah Data')
                    ->icon('heroicon-o-plus')
                    ->color('primary')
                    ->url(route('filament.admin.resources.student-profiles.create')),
                ImportAction::make('importStudents')
                    ->label('Import CSV')
                    ->icon('heroicon-o-arrow-up-tray')
                    ->importer(StudentProfileImporter::class)
                    ->registerModalActions([
                        Action::make('downloadExample')
                            ->label('Download example CSV file')
                            ->link()
                            ->url(asset('docs/CSV%20Mahasiswa%20Template.csv'), shouldOpenInNewTab: true)
                            ->extraAttributes([
                                'download' => 'CSV Mahasiswa Template.csv',
                            ]),
                    ]),
            ])
            ->actions([

                ViewAction::make(),
                EditAction::make(),
                Action::make('reset_password')
                    ->label('Reset Password')
                    ->icon('heroicon-o-key')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->modalHeading('Reset Password Mahasiswa')
                    ->modalDescription(fn($record) => "Password akun {$record->user?->username} akan di-reset ke password baru yang di-generate secara acak.")
                    ->action(function ($record) {
                        $newPassword = Str::random(12);
                        $record->user?->update(['password' => Hash::make($newPassword)]);
                        \Filament\Notifications\Notification::make()
                            ->title('Password Berhasil Direset')
                            ->body("Password baru: $newPassword — Harap catat dan berikan ke mahasiswa.")
                            ->warning()
                            ->persistent()
                            ->send();
                    }),
                DeleteAction::make()
            ])->actionsColumnLabel("Aksi")
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->label('Hapus yang dipilih'),
                ]),
            ])
            ->defaultSort('created_at', 'desc');

    }

    /**
     * Create User account before saving StudentProfile.
     * Called from CreateStudentProfile page.
     */
    public static function mutateFormDataBeforeCreate(array $data): array
    {
        $nim = $data['nim'];
        $role = 'student';
        $isActive = $data['is_active_user'] ?? true;


        $user = User::create([
            'username' => $nim,
            'password' => Hash::make($nim),
            'role' => $role,
            'is_active' => $isActive,
        ]);

        $data['user_id'] = $user->id;

        // Remove virtual fields not in student_profiles table
        unset($data['role'], $data['is_active_user']);

        // Flash credentials to show in afterCreate notification
        session()->flash('new_user_password', $nim);
        session()->flash('new_user_username', $nim);

        return $data;
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStudentProfiles::route('/'),
            'create' => Pages\CreateStudentProfile::route('/create'),
            'view' => Pages\ViewStudentProfile::route('/{record}'),
            'edit' => Pages\EditStudentProfile::route('/{record}/edit'),
        ];
    }
}
