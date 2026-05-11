<?php

namespace App\Filament\Resources\MentorResource\Pages;

use App\Filament\Resources\MentorResource;
use App\Models\Mentor;
use App\Models\User;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;

class CreateMentor extends CreateRecord
{
    protected static string $resource = MentorResource::class;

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
     * 1. Buat akun User dengan username yang ditentukan, role = mentor
     * 2. Attach user_id ke data mentor
     * 3. Buat dan return record Mentor
     *
     * @param  array  $data
     * @return Model
     */
    protected function handleRecordCreation(array $data): Model
    {
        $username = $data['username'];
        $isActive = (bool) ($data['is_active_user'] ?? true);

        // Password default = username jika tidak diisi
        $plainPassword = !empty($data['password']) ? $data['password'] : $username;

        $user = User::create([
            'username' => $username,
            'password' => Hash::make($plainPassword),
            'role' => 'mentor',
            'is_active' => $isActive,
        ]);

        // Hapus field virtual yang tidak ada di tabel mentors
        unset($data['username'], $data['password'], $data['is_active_user']);

        $data['user_id'] = $user->id;

        // Konversi base64 signature ke file jika ada
        if (!empty($data['signature_path']) && str_starts_with($data['signature_path'], 'data:image')) {
            $data['signature_path'] = $this->saveSignatureFile($data['signature_path']);
        }

        // Simpan kredensial untuk ditampilkan di notifikasi afterCreate
        session()->flash('new_mentor_password', $plainPassword);
        session()->flash('new_mentor_username', $username);

        return Mentor::create($data);
    }

    /**
     * Setelah record dibuat, tampilkan notifikasi persistent berisi kredensial akun.
     */
    protected function afterCreate(): void
    {
        $password = session('new_mentor_password');
        $username = session('new_mentor_username');

        if ($password && $username) {
            Notification::make()
                ->title('✅ Akun Mentor Berhasil Dibuat!')
                ->body(new HtmlString(
                    '<div style="line-height:1.7">'
                    . 'Username: <strong>' . e($username) . '</strong><br>'
                    . 'Password: <strong>' . e($password) . '</strong><br><br>'
                    . '<span style="color:#6b7280;font-size:0.85em;">Silakan berikan kredensial ini ke mentor.<br>Password tidak bisa dilihat lagi setelah ini.</span>'
                    . '</div>'
                ))
                ->success()
                ->persistent()
                ->send();

            session()->forget(['new_mentor_password', 'new_mentor_username']);
        }
    }

    /**
     * Simpan base64 signature ke file di disk public.
     * Mengembalikan path relatif file yang tersimpan.
     *
     * @param  string  $base64DataUrl
     * @return string
     */
    private function saveSignatureFile(string $base64DataUrl): string
    {
        $imageData = base64_decode(preg_replace('/^data:image\/\w+;base64,/', '', $base64DataUrl));
        $filename = 'signatures/mentors/' . uniqid('sig_', true) . '.png';
        Storage::disk('public')->put($filename, $imageData);
        return $filename;
    }
}
