<?php

namespace App\Filament\Resources\VacancyResource\Pages;

use App\Filament\Resources\VacancyResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewVacancy extends ViewRecord
{
    protected static string $resource = VacancyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Only Delete action is available
            Actions\DeleteAction::make()
                ->modalHeading('Hapus Lowongan Magang')
                ->modalDescription(fn($record) => "Apakah Anda yakin ingin menghapus data lowongan mitra {$record->mitra->name}? Tindakan ini tidak dapat dibatalkan.")
                ->modalSubmitActionLabel('Ya, Hapus')
                ->modalCancelActionLabel('Batal')
                ->successNotification(
                    fn($record) => \Filament\Notifications\Notification::make()
                        ->success()
                        ->title('Data Lowongan Berhasil Dihapus')
                        ->body(new \Illuminate\Support\HtmlString(
                            '<div style="line-height:1.7">'
                            . 'Mitra: <strong>' . e($record->mitra->name) . '</strong><br>'
                            . 'Koordinator: <strong>' . e($record->coordinator?->dosen?->full_name ?? '-') . '</strong>'
                            . '</div>'
                        ))
                ),
        ];
    }
}
