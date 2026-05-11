<?php

namespace App\Filament\Resources\MentorResource\Pages;

use App\Filament\Resources\MentorResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;

class EditMentor extends EditRecord
{
    protected static string $resource = MentorResource::class;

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
                ->before(function ($record) {
                    // Hapus akun User yang terhubung saat mentor dihapus
                    $record->user?->delete();
                })
                ->label('Hapus Mentor')
                ->modalHeading('Hapus Mentor')
                ->modalDescription(fn($record) => "Apakah Anda yakin ingin menghapus data mentor \"{$record->full_name}\" dari {$record->mitra?->name}? Akun login mentor juga akan dihapus.")
                ->modalSubmitActionLabel('Ya, Hapus')
                ->modalCancelActionLabel('Batal')
                ->successNotification(
                    Notification::make()
                        ->success()
                        ->title('Data Mentor Berhasil Dihapus.')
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

    /**
     * Mutasi data form sebelum disimpan ke DB.
     * Konversi base64 signature ke file jika ada tanda tangan baru.
     *
     * @param  array  $data
     * @return array
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (!empty($data['signature_path']) && str_starts_with($data['signature_path'], 'data:image')) {
            // Hapus file lama jika ada
            $oldPath = $this->getRecord()->signature_path;
            if ($oldPath && Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->delete($oldPath);
            }
            $data['signature_path'] = $this->saveSignatureFile($data['signature_path']);
        } elseif (array_key_exists('signature_path', $data) && $data['signature_path'] === null) {
            // Signature di-clear oleh user — hapus file lama
            $oldPath = $this->getRecord()->signature_path;
            if ($oldPath && Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->delete($oldPath);
            }
        }
        return $data;
    }

    /**
     * Setelah record Mentor disimpan, sync status is_active ke tabel users.
     */
    protected function afterSave(): void
    {
        $record = $this->getRecord();

        // Sync status is_active ke tabel users jika toggle is_active_edit ada dan user terhubung
        if ($record->user && isset($this->data['is_active_edit'])) {
            $record->user->update([
                'is_active' => (bool) $this->data['is_active_edit'],
            ]);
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
            ->title('Data mentor berhasil diperbarui.');
    }

    /**
     * Simpan base64 signature ke file di disk public.
     *
     * @param  string  $base64DataUrl
     * @return string
     */
    private function saveSignatureFile(string $base64DataUrl): string
    {
        $imageData = base64_decode(preg_replace('/^data:image\/\w+;base64,/', '', $base64DataUrl));
        $filename  = 'signatures/mentors/' . uniqid('sig_', true) . '.png';
        Storage::disk('public')->put($filename, $imageData);
        return $filename;
    }
}
