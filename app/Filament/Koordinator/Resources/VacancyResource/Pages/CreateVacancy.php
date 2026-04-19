<?php

namespace App\Filament\Koordinator\Resources\VacancyResource\Pages;

use App\Filament\Koordinator\Resources\VacancyResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use App\Models\InternshipPeriod;

class CreateVacancy extends CreateRecord
{
    protected static string $resource = VacancyResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Jika periode tidak ada yang aktif, maka tidak bisa create data
        if (InternshipPeriod::where('is_active', true)->count() == 0) {
            Notification::make()
                ->danger()
                ->title('Gagal Menambahkan')
                ->body('Tidak ada periode magang yang aktif. Silahkan tambahkan periode magang terlebih dahulu.')
                ->send();

            $this->halt();
        }
        // Otomatis menugaskan coordinator_id ke pengguna yang sedang login (koordinator)
        $data['coordinator_id'] = Auth::id();

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Berhasil Menambahkan')
            ->body('Data lowongan magang berhasil disimpan.');
    }
}
