<?php

namespace App\Filament\Resources\StudentProfileResource\Pages;

use App\Filament\Resources\StudentProfileResource;
use App\Models\StudentProfile;
use App\Models\User;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CreateStudentProfile extends CreateRecord
{
    protected static string $resource = StudentProfileResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    /**
     * Override handleRecordCreation to:
     * 1. Create the User account first using NIM as username
     * 2. Attach user_id to profile data
     * 3. Create and return the StudentProfile record
     */
    protected function handleRecordCreation(array $data): Model
    {
        $nim      = $data['nim'];
        $role     = $data['role']          ?? 'student';
        $isActive = (bool) ($data['is_active_user'] ?? true);

        $plainPassword = Str::random(12);

        $user = User::create([
            'username'  => $nim,
            'password'  => Hash::make($plainPassword),
            'role'      => $role,
            'is_active' => $isActive,
        ]);

        // Remove virtual fields that don't belong to student_profiles table
        unset($data['role'], $data['is_active_user']);

        $data['user_id'] = $user->id;

        // Flash credentials for afterCreate notification
        session()->flash('new_user_password', $plainPassword);
        session()->flash('new_user_username', $nim);

        return StudentProfile::create($data);
    }

    /**
     * After record is created, show a persistent notification with the credentials.
     */
    protected function afterCreate(): void
    {
        $password = session('new_user_password');
        $username = session('new_user_username');

        if ($password && $username) {
            Notification::make()
                ->title('✅ Akun Berhasil Dibuat!')
                ->body("**Username:** {$username}\n**Password:** {$password}\n\nSalin dan berikan kredensial ini ke mahasiswa. Password tidak bisa dilihat lagi setelah ini.")
                ->success()
                ->persistent()
                ->send();

            session()->forget(['new_user_password', 'new_user_username']);
        }
    }
}
