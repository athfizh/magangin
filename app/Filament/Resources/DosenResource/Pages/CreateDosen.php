<?php

namespace App\Filament\Resources\DosenResource\Pages;

use App\Filament\Resources\DosenResource;
use App\Models\Dosen;
use App\Models\User;
use Filament\Notifications\Notification;
use Filament\Actions\Action as NotificationAction;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\HtmlString;

class CreateDosen extends CreateRecord
{
    protected static string $resource = DosenResource::class;

    /**
     * Redirect ke halaman index setelah berhasil membuat data.
     *
     * @return string
     */
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    /**
     * Override handleRecordCreation untuk:
     * 1. Buat akun User dengan username = NIP, password = NIP (atau custom), role = supervisor
     * 2. Attach user_id ke data dosen
     * 3. Buat dan return record Dosen
     *
     * @param  array  $data
     * @return Model
     */
    protected function handleRecordCreation(array $data): Model
    {
        $nip = $data['nip'];
        $isActive = (bool) ($data['is_active_user'] ?? true);
        $role = $data['role'] ?? 'supervisor';

        // Password default = NIP jika tidak diisi
        $plainPassword = !empty($data['password']) ? $data['password'] : $nip;

        $user = User::create([
            'username' => $nip,
            'password' => Hash::make($plainPassword),
            'role' => $role,
            'is_active' => $isActive,
        ]);

        // Hapus field virtual yang tidak ada di tabel dosens
        unset($data['password'], $data['is_active_user'], $data['role']);

        $data['user_id'] = $user->id;

        // Simpan kredensial untuk ditampilkan di notifikasi afterCreate
        session()->flash('new_dosen_password', $plainPassword);
        session()->flash('new_dosen_username', $nip);

        return Dosen::create($data);
    }

    /**
     * Setelah record dibuat, tampilkan notifikasi persistent berisi kredensial akun.
     */
    protected function afterCreate(): void
    {
        $password = session('new_dosen_password');
        $username = session('new_dosen_username');

        if ($password && $username) {
            Notification::make()
                ->title('✅ Akun Dosen Berhasil Dibuat!')
                ->body(new HtmlString(
                    '<div style="line-height:1.7">'
                    . 'Username: <strong>' . e($username) . '</strong><br>'
                    . 'Password: <strong>' . e($password) . '</strong><br><br>'
                    . '<span style="color:#6b7280;font-size:0.85em;">Silakan berikan kredensial ini ke dosen.<br>Password tidak bisa dilihat lagi setelah ini.</span>'
                    . '</div>'
                ))
                ->success()
                ->persistent()
                ->send();

            session()->forget(['new_dosen_password', 'new_dosen_username']);
        }
    }
}
