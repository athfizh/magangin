<?php

namespace App\Filament\Resources\DosenResource\Pages;

use App\Filament\Resources\DosenResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;
use Illuminate\Support\HtmlString;

class EditDosen extends EditRecord
{
    protected static string $resource = DosenResource::class;

    protected ?string $roleEditToSave = null;

    /**
     * Aksi header di halaman edit.
     *
     * @return array
     */
    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make()
                ->label('Hapus Dosen')
                ->modalHeading('Hapus Dosen Pembimbing')
                ->modalDescription(fn($record) => "Apakah Anda yakin ingin menghapus data dosen {$record->full_name} (NIP: {$record->nip})? Tindakan ini tidak dapat dibatalkan.")
                ->modalSubmitActionLabel('Ya, Hapus')
                ->modalCancelActionLabel('Batal')
                ->successNotification(
                    fn($record) => Notification::make()
                        ->success()
                        ->title('Data Dosen Berhasil Dihapus')
                        ->body(new \Illuminate\Support\HtmlString(
                            '<div style="line-height:1.7">'
                            . 'Nama: <strong>' . e($record->full_name) . '</strong><br>'
                            . 'NIP: <strong>' . e($record->nip) . '</strong>'
                            . '</div>'
                        ))
                ),
        ];
    }

    /**
     * Redirect ke halaman index setelah berhasil menyimpan.
     *
     * @return string
     */
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (isset($data['role_edit'])) {
            $this->roleEditToSave = $data['role_edit'];
            unset($data['role_edit']);
        }
        return $data;
    }

    /**
     * Setelah record Dosen disimpan, sync NIP ke username di tabel users
     * agar selalu sinkron.
     */
    protected function afterSave(): void
    {
        $record = $this->getRecord();

        // Update role jika ada
        if ($this->roleEditToSave && $record->user) {
            $record->user->update(['role' => $this->roleEditToSave]);
        }

        // Jika NIP berubah, update username di tabel users
        if ($record->wasChanged('nip') && $record->user) {
            $record->user->update(['username' => $record->nip]);
        }
    }

    /**
     * Notifikasi sukses setelah data tersimpan.
     *
     * @return Notification|null
     */
    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Data dosen berhasil diperbarui.');
    }
}
