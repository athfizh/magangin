<?php

namespace App\Filament\Koordinator\Resources\InternshipApplicationResource\Pages;

use App\Filament\Koordinator\Resources\InternshipApplicationResource;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;
use Carbon\Carbon;

class EditInternshipApplication extends EditRecord
{
    protected static string $resource = InternshipApplicationResource::class;

    /**
     * Mutasi data sebelum disimpan: set processed_at dan reset lecturer jika ditolak.
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Catat waktu diproses jika status berubah dari pending ke accepted/rejected
        if ($data['status'] !== 'pending') {
            $data['processed_at'] = Carbon::now();
        }

        // Reset lecturer_id jika status direject atau dikembalikan ke pending
        if ($data['status'] === 'rejected' || $data['status'] === 'pending') {
            $data['lecturer_id'] = null;
        }

        return $data;
    }

    /**
     * Hook setelah simpan — tangkap exception quota dosen.
     */
    protected function handleRecordUpdate(\Illuminate\Database\Eloquent\Model $record, array $data): \Illuminate\Database\Eloquent\Model
    {
        try {
            return parent::handleRecordUpdate($record, $data);
        } catch (\RuntimeException $e) {
            Notification::make()
                ->danger()
                ->title('Quota Dosen Penuh')
                ->body($e->getMessage())
                ->persistent()
                ->send();

            $this->halt();
        }

        return $record;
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

