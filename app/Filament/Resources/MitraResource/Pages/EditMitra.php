<?php

namespace App\Filament\Resources\MitraResource\Pages;

use App\Filament\Resources\MitraResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;

class EditMitra extends EditRecord
{
    protected static string $resource = MitraResource::class;

    /**
     * Aksi header halaman edit.
     *
     * @return array
     */
    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make()
                ->label('Hapus Mitra')
                ->modalHeading('Hapus Mitra')
                ->modalDescription(fn($record) => "Hapus mitra \"{$record->name}\"? Semua mentor terhubung juga akan dihapus.")
                ->modalSubmitActionLabel('Ya, Hapus')
                ->modalCancelActionLabel('Batal'),
        ];
    }

    /**
     * Redirect ke index setelah save.
     *
     * @return string
     */
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    /**
     * Notifikasi sukses setelah data disimpan.
     *
     * @return Notification|null
     */
    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Data mitra berhasil diperbarui.');
    }
}
