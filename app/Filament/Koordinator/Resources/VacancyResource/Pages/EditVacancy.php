<?php

namespace App\Filament\Koordinator\Resources\VacancyResource\Pages;

use App\Filament\Koordinator\Resources\VacancyResource;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;

class EditVacancy extends EditRecord
{
    protected static string $resource = VacancyResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Berhasil Mengubah')
            ->body('Data lowongan magang berhasil diperbarui.');
    }
}
