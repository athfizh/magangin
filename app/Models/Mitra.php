<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Mitra extends Model
{
    use SoftDeletes;

    /**
     * Kolom yang dapat diisi secara mass assignment.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'address',
        'industry_type',
        'logo',
    ];

    /**
     * Relasi: Mitra memiliki banyak mentor.
     *
     * @return HasMany<Mentor, self>
     */
    public function mentors(): HasMany
    {
        return $this->hasMany(Mentor::class);
    }

    /**
     * Relasi: Mitra memiliki banyak aplikasi magang melalui lowongan.
     *
     * @return HasManyThrough<InternshipApplication, Vacancy, self>
     */
    public function applications(): \Illuminate\Database\Eloquent\Relations\HasManyThrough
    {
        return $this->hasManyThrough(InternshipApplication::class, Vacancy::class);
    }

    /**
     * Relasi: Mitra memiliki banyak lowongan.
     *
     * @return HasMany<Vacancy, self>
     */
    public function vacancies(): HasMany
    {
        return $this->hasMany(Vacancy::class);
    }

    /**
     * Daftarkan model events untuk membersihkan akun user mentor
     * dan file logo saat Mitra dihapus.
     */
    protected static function booted(): void
    {
        static::deleting(function (Mitra $mitra) {
            // Hapus semua akun user yang terhubung ke mentor mitra ini
            $mitra->mentors->each(function ($mentor) {
                $mentor->user?->delete();
            });
        });

        // Hapus file logo saat force delete
        static::forceDeleted(function (Mitra $mitra) {
            if ($mitra->logo && Storage::disk('public')->exists($mitra->logo)) {
                Storage::disk('public')->delete($mitra->logo);
            }
        });
    }
}
