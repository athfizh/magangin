<?php

namespace App\Filament\Resources\StudentProfileResource\Pages;

use App\Filament\Resources\StudentProfileResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;

class EditStudentProfile extends EditRecord
{
    protected static string $resource = StudentProfileResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make()->label('Hapus Profil'),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    /**
     * Setelah record StudentProfile disimpan, sync username di tabel users
     * agar selalu sama dengan NIM terbaru.
     */
    protected function afterSave(): void
    {
        $record = $this->getRecord();

        // Jika NIM berubah, update username di tabel users
        if ($record->wasChanged('nim') && $record->user) {
            $record->user->update(['username' => $record->nim]);
        }
    }

    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Profil mahasiswa berhasil diperbarui.');
    }
}
