<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dosen extends Model
{
    use SoftDeletes;

    /**
     * Kolom yang dapat diisi secara mass assignment.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'nip',
        'full_name',
        'program_studi',
        'skills',
        'phone',
        'quota',
        'signature_path',
    ];

    /**
     * Casting tipe data.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'skills' => 'array',
    ];

    /**
     * Relasi: Dosen belongs to User (akun login).
     *
     * @return BelongsTo<User, self>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi: Dosen memiliki banyak aplikasi magang sebagai pembimbing.
     *
     * @return HasMany<InternshipApplication, self>
     */
    public function applications(): HasMany
    {
        return $this->hasMany(InternshipApplication::class, 'lecturer_id');
    }
}
