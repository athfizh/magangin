<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasName;

#[Fillable(['username', 'password', 'role', 'is_active'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements FilamentUser, HasName
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * override canAccessPanel() to allow all roles to access the panel
     * 
     * @param \Filament\Panel $panel
     * @return bool
     */
    public function canAccessPanel(\Filament\Panel $panel): bool
    {
        if (! $this->is_active) {
            return false;
        }

        // Map panel ID → allowed role value in DB
        return match($panel->getId()) {
            'admin'       => $this->role === 'admin',
            'dosen'       => $this->role === 'supervisor',           // panel: dosen, role: supervisor
            'koordinator' => $this->role === 'intern_coordinator',   // panel: koordinator, role: intern_coordinator
            'student'     => $this->role === 'student',
            default       => false,
        };
    }

    /**
     * override getFilamentName() to return the username
     * 
     * @return string
     */
    public function getFilamentName(): string
    {
        return $this->username;
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'password' => 'hashed',
            'deleted_at' => 'datetime',
        ];
    }
    /**
     * Get the student profile associated with the user.
     */
    public function studentProfile()
    {
        return $this->hasOne(StudentProfile::class);
    }
}
