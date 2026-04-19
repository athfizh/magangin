<?php

namespace App\Filament\Koordinator\Resources\InternshipApplicationResource\Pages;

use App\Filament\Koordinator\Resources\InternshipApplicationResource;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;
use Carbon\Carbon;

class EditInternshipApplication extends EditRecord
{
    protected static string $resource = InternshipApplicationResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Catat waktu diproses jika status berubah dari pending ke accepted/rejected
        if ($data['status'] !== 'pending') {
            $data['processed_at'] = Carbon::now();
        }

        // Reset lecturer_id jika status direject
        if ($data['status'] === 'rejected' || $data['status'] === 'pending') {
            $data['lecturer_id'] = null;
        }

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Berhasil Menyimpan Keputusan')
            ->body('Data pendaftaran magang telah diperbarui.');
    }
}
