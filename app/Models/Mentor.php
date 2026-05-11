<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Mentor extends Model
{
    use SoftDeletes;

    /**
     * Kolom yang dapat diisi secara mass assignment.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'mitra_id',
        'full_name',
        'signature_path',
    ];

    /**
     * Relasi: Mentor belongs to User (akun login).
     *
     * @return BelongsTo<User, self>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi: Mentor belongs to Mitra (perusahaan tempat bertugas).
     *
     * @return BelongsTo<Mitra, self>
     */
    public function mitra(): BelongsTo
    {
        return $this->belongsTo(Mitra::class);
    }

    /**
     * Relasi: Mentor memiliki banyak aplikasi magang yang dibimbing.
     *
     * @return HasMany<InternshipApplication, self>
     */
    public function applications(): HasMany
    {
        return $this->hasMany(InternshipApplication::class, 'mentor_id');
    }

    /**
     * Daftarkan model events untuk membersihkan file signature
     * saat record diupdate atau di-force delete.
     */
    protected static function booted(): void
    {
        // Hapus file signature lama saat signature_path diganti dengan yang baru
        static::saved(function (Mentor $mentor) {
            if ($mentor->wasChanged('signature_path')) {
                $oldPath = $mentor->getOriginal('signature_path');
                if ($oldPath && Storage::disk('public')->exists($oldPath)) {
                    Storage::disk('public')->delete($oldPath);
                }
            }
        });

        // Hapus file signature saat record di-force delete
        static::forceDeleted(function (Mentor $mentor) {
            if ($mentor->signature_path && Storage::disk('public')->exists($mentor->signature_path)) {
                Storage::disk('public')->delete($mentor->signature_path);
            }
        });
    }
}
