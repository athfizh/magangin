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
        if (!$this->is_active) {
            return false;
        }

        // Map panel ID → allowed role value in DB
        return match ($panel->getId()) {
            'admin' => $this->role === 'admin',
            'dosen' => in_array($this->role, ['supervisor', 'intern_coordinator']),
            'koordinator' => $this->role === 'intern_coordinator',
            'student' => $this->role === 'student',
            'mentor' => $this->role === 'mentor',
            default => false,
        };
    }

    /**
     * Tampilkan nama profil terkait sebagai nama user di panel Filament.
     *
     * @return string
     */
    public function getFilamentName(): string
    {
        return $this->profileDisplayName() ?? $this->username;
    }

    /**
     * Ambil nama tampilan dari tabel profil sesuai role user.
     */
    protected function profileDisplayName(): ?string
    {
        return match ($this->role) {
            'student' => $this->studentProfile?->full_name,
            'supervisor', 'intern_coordinator' => $this->dosen?->full_name,
            'mentor' => $this->mentor?->full_name,
            default => null,
        };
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

    /**
     * Get the dosen profile associated with the user (supervisor).
     */
    public function dosen()
    {
        return $this->hasOne(Dosen::class);
    }

    /**
     * Get the internship applications associated with the user (student).
     */
    public function internshipApplications()
    {
        return $this->hasMany(InternshipApplication::class, 'student_id');
    }

    /**
     * Get the mentor profile associated with the user (mentor).
     */
    public function mentor()
    {
        return $this->hasOne(Mentor::class);
    }
}
