<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MentorResource\Pages;
use App\Forms\Components\SignaturePad;
use App\Models\Mentor;
use App\Models\Mitra;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\ViewAction;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

/**
 * Filament v4 Resource untuk CRUD data Mentor di Admin Panel.
 * Saat membuat mentor baru, akun User otomatis dibuat dengan username yang ditentukan
 * dan password default = username (bisa diubah saat pembuatan).
 */
class MentorResource extends Resource
{
    protected static ?string $model = Mentor::class;

    /**
     * Icon navigasi sidebar.
     *
     * @return string|\BackedEnum|null
     */
    public static function getNavigationIcon(): string|\BackedEnum|null
    {
        return 'heroicon-o-briefcase';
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
        return 'Mentor';
    }

    /**
     * Label model singular.
     *
     * @return string
     */
    public static function getModelLabel(): string
    {
        return 'Mentor';
    }

    /**
     * Label model plural.
     *
     * @return string
     */
    public static function getPluralModelLabel(): string
    {
        return 'Mentor';
    }

    /**
     * Urutan navigasi di sidebar.
     *
     * @return int|null
     */
    public static function getNavigationSort(): ?int
    {
        return 3;
    }

    /**
     * Definisi form schema untuk Create dan Edit mentor.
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
                    ->description('Username digunakan untuk login. Password default = username jika dikosongkan.')
                    ->icon('heroicon-o-user-circle')
                    ->schema([
                        Forms\Components\TextInput::make('username')
                            ->label('Username')
                            ->required()
                            ->unique(table: 'users', column: 'username')
                            ->maxLength(50)
                            ->placeholder('Masukkan username akun')
                            ->helperText('Username unik untuk login ke sistem.')
                            ->visible(fn($livewire) => $livewire instanceof Pages\CreateMentor),

                        Forms\Components\TextInput::make('password')
                            ->label('Password')
                            ->password()
                            ->revealable()
                            ->helperText('Kosongkan untuk menggunakan username sebagai password default.')
                            ->maxLength(255)
                            ->visible(fn($livewire) => $livewire instanceof Pages\CreateMentor),

                        Forms\Components\Toggle::make('is_active_user')
                            ->label('Akun Aktif')
                            ->default(true)
                            ->helperText('Jika dinonaktifkan, mentor tidak dapat login.')
                            ->visible(fn($livewire) => $livewire instanceof Pages\CreateMentor),

                        Forms\Components\Placeholder::make('username_info')
                            ->label('Username')
                            ->content(fn($record) => $record?->user?->username ?? '-')
                            ->visible(fn($livewire) => $livewire instanceof Pages\EditMentor),

                        Forms\Components\Placeholder::make('role_info')
                            ->label('Role Akun')
                            ->content('Mentor')
                            ->visible(fn($livewire) => $livewire instanceof Pages\EditMentor),

                        // Toggle is_active untuk Edit — dipopulate via afterStateHydrated
                        Forms\Components\Toggle::make('is_active_edit')
                            ->label('Akun Aktif')
                            ->helperText('Aktif/nonaktifkan akun login mentor.')
                            ->afterStateHydrated(function (Forms\Components\Toggle $component, $record) {
                                $component->state((bool) $record?->user?->is_active);
                            })
                            ->visible(fn($livewire) => $livewire instanceof Pages\EditMentor),
                    ])
                    ->hidden(fn($livewire) => $livewire instanceof Pages\ViewMentor)
                    ->columns(2)
                    ->columnSpanFull(),

                // ═══════════════════════════════════════
                // 2. DATA MENTOR
                // ═══════════════════════════════════════
                Section::make('Data Mentor')
                    ->description('Informasi pribadi mentor dari mitra/perusahaan.')
                    ->icon('heroicon-o-identification')
                    ->schema([
                        Forms\Components\TextInput::make('full_name')
                            ->label('Nama Lengkap')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Nama lengkap mentor')
                            ->columnSpanFull(),

                        Forms\Components\Select::make('mitra_id')
                            ->label('Mitra / Perusahaan')
                            ->required()
                            ->relationship('mitra', 'name')
                            ->searchable()
                            ->preload()
                            ->native(false)
                            ->placeholder('Pilih mitra tempat mentor bertugas')
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                // ═══════════════════════════════════════
                // 3. TANDA TANGAN
                // ═══════════════════════════════════════
                Section::make('Tanda Tangan Digital')
                    ->description('Gambar tanda tangan langsung di canvas (opsional). Tanda tangan akan disimpan otomatis saat data disimpan.')
                    ->icon('heroicon-o-pencil-square')
                    ->schema([
                        SignaturePad::make('signature_path')
                            ->label('Tanda Tangan')
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    /**
     * Definisi tabel untuk daftar mentor.
     *
     * @param  Table  $table
     * @return Table
     */
    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn($query) => $query->with(['user', 'mitra']))
            ->columns([
                Tables\Columns\TextColumn::make('full_name')
                    ->label('Nama Lengkap')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('mitra.name')
                    ->label('Mitra / Perusahaan')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('user.username')
                    ->label('Username')
                    ->searchable()
                    ->copyable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\IconColumn::make('user.is_active')
                    ->label('Aktif')
                    ->boolean()
                    ->alignCenter(),

                Tables\Columns\ImageColumn::make('signature_path')
                    ->label('Tanda Tangan')
                    ->disk('public')
                    ->height(60)
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('mitra_id')
                    ->label('Mitra')
                    ->options(fn() => Mitra::orderBy('name')->pluck('name', 'id'))
                    ->searchable(),

                // Filter status akun via query (relasi tidak bisa di-filter langsung dengan TernaryFilter)
                Tables\Filters\SelectFilter::make('account_status')
                    ->label('Status Akun')
                    ->options([
                        '1' => 'Aktif',
                        '0' => 'Tidak Aktif',
                    ])
                    ->native(false)
                    ->query(function ($query, array $data) {
                        if ($data['value'] === null || $data['value'] === '') {
                            return $query;
                        }
                        return $query->whereHas('user', function ($q) use ($data) {
                            $q->where('is_active', (bool) $data['value']);
                        });
                    }),
            ])
            ->headerActions([
                Action::make('create')
                    ->label('Tambah Mentor')
                    ->icon('heroicon-o-plus')
                    ->color('primary')
                    ->url(fn() => static::getUrl('create')),
            ])
            ->actions([
                ViewAction::make(),
                EditAction::make(),
                Action::make('reset_password')
                    ->label('Reset Password')
                    ->icon('heroicon-o-key')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->modalHeading('Reset Password Mentor')
                    ->modalDescription(fn($record) => "Password akun \"{$record->user?->username}\" akan direset menjadi username-nya. Mentor harus login menggunakan username sebagai password setelah reset.")
                    ->modalSubmitActionLabel('Ya, Reset Password')
                    ->action(function ($record) {
                        if (! $record->user) {
                            \Filament\Notifications\Notification::make()
                                ->danger()
                                ->title('Gagal Reset Password')
                                ->body("Mentor \"{$record->full_name}\" belum memiliki akun user yang terhubung.")
                                ->send();
                            return;
                        }

                        $username = $record->user->username;
                        $record->user->update(['password' => Hash::make($username)]);

                        \Filament\Notifications\Notification::make()
                            ->warning()
                            ->persistent()
                            ->title('Password Berhasil Direset')
                            ->body(new \Illuminate\Support\HtmlString(
                                '<div style="line-height:1.7">'
                                . 'Username: <strong>' . e($username) . '</strong><br>'
                                . 'Password baru: <strong>' . e($username) . '</strong>'
                                . '</div>'
                            ))
                            ->send();
                    }),
                DeleteAction::make()
                    ->before(function ($record) {
                        // Hapus akun User yang terhubung saat mentor dihapus
                        $record->user?->delete();
                    })
                    ->modalHeading('Hapus Mentor')
                    ->modalDescription(fn($record) => "Apakah Anda yakin ingin menghapus data mentor \"{$record->full_name}\" dari {$record->mitra?->name}? Akun login mentor juga akan dihapus.")
                    ->modalSubmitActionLabel('Ya, Hapus')
                    ->modalCancelActionLabel('Batal')
                    ->successNotification(
                        fn($record) => \Filament\Notifications\Notification::make()
                            ->success()
                            ->title('Data Mentor Berhasil Dihapus')
                            ->body(new \Illuminate\Support\HtmlString(
                                '<div style="line-height:1.7">'
                                . 'Nama: <strong>' . e($record->full_name) . '</strong><br>'
                                . 'Mitra: <strong>' . e($record->mitra?->name) . '</strong>'
                                . '</div>'
                            ))
                    ),
            ])->actionsColumnLabel('Aksi')
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->before(function ($records) {
                            // Hapus semua akun User yang terhubung saat bulk delete
                            foreach ($records as $record) {
                                $record->user?->delete();
                            }
                        })
                        ->label('Hapus yang dipilih')
                        ->modalHeading('Hapus Mentor')
                        ->modalDescription('Apakah Anda yakin ingin menghapus data mentor yang dipilih? Akun login mentor juga akan dihapus.')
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
            'index'  => Pages\ListMentors::route('/'),
            'create' => Pages\CreateMentor::route('/create'),
            'view'   => Pages\ViewMentor::route('/{record}'),
            'edit'   => Pages\EditMentor::route('/{record}/edit'),
        ];
    }
}
