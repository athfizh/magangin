<?php

namespace App\Filament\Resources;

use App\Filament\Imports\DosenImporter;
use App\Filament\Resources\DosenResource\Pages;
use App\Models\Dosen;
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

/**
 * Filament v4 Resource untuk CRUD data Dosen Pembimbing di Admin Panel.
 * Saat membuat dosen baru, akun User otomatis dibuat dengan NIP sebagai username
 * dan password default = NIP (bisa diubah saat pembuatan).
 */
class DosenResource extends Resource
{
    protected static ?string $model = Dosen::class;

    /**
     * Icon navigasi sidebar.
     *
     * @return string|\BackedEnum|null
     */
    public static function getNavigationIcon(): string|\BackedEnum|null
    {
        return 'heroicon-o-user-group';
    }

    /**
     * Group navigasi di sidebar.
     *
     * @return string|null
     */
    public static function getNavigationGroup(): ?string
    {
        return 'DATA MASTER AKTOR';
    }

    /**
     * Label navigasi sidebar.
     *
     * @return string
     */
    public static function getNavigationLabel(): string
    {
        return 'Dosen';
    }

    /**
     * Label model singular.
     *
     * @return string
     */
    public static function getModelLabel(): string
    {
        return 'Dosen';
    }

    /**
     * Label model plural.
     *
     * @return string
     */
    public static function getPluralModelLabel(): string
    {
        return 'Dosen';
    }

    /**
     * Urutan navigasi di sidebar.
     *
     * @return int|null
     */
    public static function getNavigationSort(): ?int
    {
        return 2;
    }

    /**
     * Definisi form schema untuk Create dan Edit dosen.
     *
     * @param  Schema  $schema
     * @return Schema
     */
    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([

                // ═══════════════════════════════════════
                // 1. AKUN PENGGUNA
                // ═══════════════════════════════════════
                Section::make('Akun Pengguna')
                    ->description('Username diambil otomatis dari NIP. Password default = NIP (bisa diubah).')
                    ->icon('heroicon-o-user-circle')
                    ->schema([
                        Forms\Components\TextInput::make('password')
                            ->label('Password')
                            ->password()
                            ->revealable()
                            ->helperText('Kosongkan untuk menggunakan NIP sebagai password default.')
                            ->maxLength(255)
                            ->visible(fn($livewire) => $livewire instanceof Pages\CreateDosen),

                        Forms\Components\Toggle::make('is_active_user')
                            ->label('Akun Aktif')
                            ->default(true)
                            ->helperText('Jika dinonaktifkan, dosen tidak dapat login.')
                            ->visible(fn($livewire) => $livewire instanceof Pages\CreateDosen),

                        Forms\Components\Select::make('role')
                            ->label('Role Akun')
                            ->options([
                                'supervisor' => 'Supervisor (Dosen Pembimbing)',
                                'intern_coordinator' => 'Intern Coordinator (Koordinator Magang)',
                            ])
                            ->default('supervisor')
                            ->required()
                            ->visible(fn($livewire) => $livewire instanceof Pages\CreateDosen),

                        Forms\Components\Placeholder::make('username_info')
                            ->label('Username')
                            ->content(fn($record) => $record?->user?->username ?? '-')
                            ->visible(fn($livewire) => $livewire instanceof Pages\EditDosen),

                        Forms\Components\Select::make('role_edit')
                            ->label('Role Akun')
                            ->options([
                                'supervisor' => 'Supervisor (Dosen Pembimbing)',
                                'intern_coordinator' => 'Intern Coordinator (Koordinator Magang)',
                            ])
                            ->required()
                            ->afterStateHydrated(function (Forms\Components\Select $component, $record) {
                                $component->state($record?->user?->role ?? 'supervisor');
                            })
                            ->visible(fn($livewire) => $livewire instanceof Pages\EditDosen),
                    ])
                    ->hidden(fn($livewire) => $livewire instanceof Pages\ViewDosen)
                    ->columns(2)
                    ->columnSpanFull(),

                // ═══════════════════════════════════════
                // 2. DATA DOSEN
                // ═══════════════════════════════════════
                Section::make('Data Dosen')
                    ->description('Informasi pribadi dan data akademik dosen pembimbing.')
                    ->icon('heroicon-o-identification')
                    ->schema([
                        Forms\Components\TextInput::make('nip')
                            ->label('NIP')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(50)
                            ->placeholder('Masukkan NIP dosen')
                            ->helperText('NIP akan otomatis menjadi username akun.'),

                        Forms\Components\TextInput::make('full_name')
                            ->label('Nama Lengkap')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Nama lengkap dosen')
                            ->columnSpanFull(),

                        Forms\Components\Select::make('program_studi')
                            ->label('Program Studi')
                            ->required()
                            ->options([
                                'TI' => 'Teknik Informatika',
                                'SIB' => 'Sistem Informasi Bisnis',
                                'PPLS' => 'Pengembangan Piranti Lunak Situs',
                            ])
                            ->native(false)
                            ->placeholder('Pilih Program Studi'),

                        Forms\Components\TextInput::make('phone')
                            ->label('Nomor Telepon')
                            ->tel()
                            ->maxLength(20)
                            ->placeholder('08xxxxxxxxxx'),

                        Forms\Components\TextInput::make('quota')
                            ->label('Kuota Bimbingan')
                            ->numeric()
                            ->default(5)
                            ->minValue(0)
                            ->maxValue(50)
                            ->helperText('Jumlah maksimal mahasiswa yang bisa dibimbing.'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                // ═══════════════════════════════════════
                // 3. KEAHLIAN
                // ═══════════════════════════════════════
                Section::make('Keahlian')
                    ->description('Tambahkan bidang keahlian atau kompetensi dosen.')
                    ->icon('heroicon-o-sparkles')
                    ->schema([
                        Forms\Components\TagsInput::make('skills')
                            ->label('Daftar Keahlian')
                            ->placeholder('Ketik skill lalu tekan Enter...')
                            ->suggestions([
                                'PHP',
                                'Python',
                                'Java',
                                'JavaScript',
                                'C++',
                                'C#',
                                'Laravel',
                                'React',
                                'Vue',
                                'Machine Learning',
                                'Data Science',
                                'Mobile Development',
                                'Cloud Computing',
                                'Cyber Security',
                                'UI/UX Design',
                                'Database',
                            ])
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    /**
     * Definisi tabel untuk daftar dosen.
     *
     * @param  Table  $table
     * @return Table
     */
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.username')
                    ->label('Username')
                    ->searchable()
                    ->copyable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('user.role')
                    ->label('Role Akun')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'intern_coordinator' => 'warning',
                        'supervisor' => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'intern_coordinator' => 'Koordinator Magang',
                        'supervisor' => 'Dosen Pembimbing',
                        default => $state,
                    })
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('nip')
                    ->label('NIP')
                    ->searchable()
                    ->copyable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('full_name')
                    ->label('Nama Lengkap')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('program_studi')
                    ->label('Program Studi')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('phone')
                    ->label('Telepon')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('quota')
                    ->label('Kuota')
                    ->sortable()
                    ->alignCenter(),

                Tables\Columns\IconColumn::make('user.is_active')
                    ->label('Aktif')
                    ->boolean(),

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
            ])
            ->headerActions([
                Action::make('create')
                    ->label('Tambah Dosen')
                    ->icon('heroicon-o-plus')
                    ->color('primary')
                    ->url(fn() => static::getUrl('create')),
                ImportAction::make('importDosens')
                    ->label('Import CSV')
                    ->icon('heroicon-o-arrow-up-tray')
                    ->importer(DosenImporter::class)
                    ->registerModalActions([
                        Action::make('downloadExample')
                            ->label('Download example CSV file')
                            ->link()
                            ->url(asset('docs/CSV%20Dosen%20Template.csv'), shouldOpenInNewTab: true)
                            ->extraAttributes([
                                'download' => 'CSV Dosen Template.csv',
                            ]),
                    ]),
            ])
            // fitur reset password dosen (lupa dipush terpisah)
            ->actions([
                ViewAction::make(),
                EditAction::make(),
                Action::make('reset_password')
                    ->label('Reset Password')
                    ->icon('heroicon-o-key')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->modalHeading('Reset Password Dosen')
                    ->modalDescription(fn($record) => "Password akun {$record->user?->username} akan direset ke NIP ({$record->nip}). Dosen harus login menggunakan NIP sebagai password setelah reset.")
                    ->modalSubmitActionLabel('Ya, Reset Password')
                    ->action(function ($record) {
                        $record->user?->update(['password' => Hash::make($record->nip)]);
                        \Filament\Notifications\Notification::make()
                            ->title('Password Berhasil Direset')
                            ->body(new \Illuminate\Support\HtmlString(
                                '<div style="line-height:1.7">'
                                . 'Username: <strong>' . e($record->user?->username) . '</strong><br>'
                                . 'Password baru (NIP): <strong>' . e($record->nip) . '</strong>'
                                . '</div>'
                            ))
                            ->warning()
                            ->persistent()
                            ->send();
                    }),
                // fitur reset pass dosen selesai (lupa dipush terpisah)
                DeleteAction::make()
                    ->modalHeading('Hapus Dosen Pembimbing')
                    ->modalDescription(fn($record) => "Apakah Anda yakin ingin menghapus data dosen {$record->full_name} (NIP: {$record->nip})? Tindakan ini tidak dapat dibatalkan.")
                    ->modalSubmitActionLabel('Ya, Hapus')
                    ->modalCancelActionLabel('Batal')
                    ->successNotification(
                        fn($record) => \Filament\Notifications\Notification::make()
                            ->success()
                            ->title('Data Dosen Berhasil Dihapus')
                            ->body(new \Illuminate\Support\HtmlString(
                                '<div style="line-height:1.7">'
                                . 'Nama: <strong>' . e($record->full_name) . '</strong><br>'
                                . 'NIP: <strong>' . e($record->nip) . '</strong>'
                                . '</div>'
                            ))
                    ),
            ])->actionsColumnLabel("Aksi")
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('Hapus yang dipilih')
                        ->modalHeading('Hapus Dosen Pembimbing')
                        ->modalDescription('Apakah Anda yakin ingin menghapus data dosen yang dipilih?')
                        ->modalSubmitActionLabel('Ya, Hapus')
                        ->modalCancelActionLabel('Batal'),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    /**
     * Relasi yang di-register untuk resource ini.
     *
     * @return array
     */
    public static function getRelations(): array
    {
        return [];
    }

    /**
     * Daftar halaman (pages) untuk resource ini.
     *
     * @return array
     */
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDosens::route('/'),
            'create' => Pages\CreateDosen::route('/create'),
            'view' => Pages\ViewDosen::route('/{record}'),
            'edit' => Pages\EditDosen::route('/{record}/edit'),
        ];
    }
}
