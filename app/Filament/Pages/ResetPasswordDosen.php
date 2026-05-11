<?php

namespace App\Filament\Pages;

use App\Models\Dosen;
use Filament\Pages\Page;
use Filament\Tables\Table;
use Filament\Tables;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Halaman custom admin untuk menampilkan daftar dosen
 * dan menyediakan aksi reset password akun masing-masing dosen.
 */
class ResetPasswordDosen extends Page implements HasTable
{
    use InteractsWithTable;

    protected string $view = 'filament.pages.reset-password-dosen';

    /**
     * Ikon navigasi sidebar.
     */
    public static function getNavigationIcon(): string|\BackedEnum|null
    {
        return 'heroicon-o-key';
    }

    /**
     * Label navigasi sidebar.
     */
    public static function getNavigationLabel(): string
    {
        return 'Reset Password Dosen';
    }

    /**
     * Judul halaman.
     */
    public function getTitle(): string
    {
        return 'Reset Password Dosen';
    }


    public static function getNavigationGroup(): ?string
    {
        return 'Pengaturan';
    }

    /**
     * Urutan navigasi di sidebar.
     */
    public static function getNavigationSort(): ?int
    {
        return 4;
    }

    /**
     * Konfigurasi tabel daftar dosen dengan aksi reset password.
     */
    public function table(Table $table): Table
    {
        return $table
            ->query(Dosen::query()->with('user'))
            ->columns([
                Tables\Columns\TextColumn::make('nip')
                    ->label('NIP')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->weight('medium'),

                Tables\Columns\TextColumn::make('full_name')
                    ->label('Nama Lengkap')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('program_studi')
                    ->label('Program Studi')
                    ->badge()
                    ->searchable(),

                Tables\Columns\TextColumn::make('phone')
                    ->label('No. HP')
                    ->placeholder('—')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('quota')
                    ->label('Kuota Bimbingan')
                    ->sortable()
                    ->alignCenter(),

                Tables\Columns\IconColumn::make('user.is_active')
                    ->label('Akun Aktif')
                    ->boolean()
                    ->alignCenter(),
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
            ->actions([
                Action::make('reset_password')
                    ->label('Reset Password')
                    ->icon('heroicon-o-arrow-path')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->modalIcon('heroicon-o-key')
                    ->modalHeading('Reset Password Dosen')
                    ->modalDescription(
                        fn(Dosen $record) => "Password akun dosen \"{$record->full_name}\" (NIP: {$record->nip}) akan di-reset menjadi NIP-nya. Lanjutkan?"
                    )
                    ->action(function (Dosen $record): void {
                        $user = $record->user;

                        if (!$user) {
                            Notification::make()
                                ->danger()
                                ->title('Gagal Reset Password')
                                ->body("Dosen \"{$record->full_name}\" belum memiliki akun user yang terhubung.")
                                ->send();
                            return;
                        }

                        $user->update(['password' => Hash::make($record->nip)]);

                        Notification::make()
                            ->success()
                            ->title('Password Berhasil Direset')
                            ->body("Password dosen {$record->full_name} telah direset menjadi NIP: {$record->nip}")
                            ->send();
                    }),
            ])
            ->actionsColumnLabel('Aksi')
            ->bulkActions([])
            ->defaultSort('full_name', 'asc')
            ->emptyStateHeading('Belum ada data dosen')
            ->emptyStateDescription('Data dosen akan muncul di sini setelah ditambahkan oleh sistem.')
            ->emptyStateIcon('heroicon-o-user-group');
    }
}
