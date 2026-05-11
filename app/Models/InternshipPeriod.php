<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InternshipPeriod extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'start_date',
        'end_date',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Bootstrap the model and its traits.
     */
    protected static function booted(): void
    {
        /**
         * Hook: saving
         * 
         * Before creating or updating: if the current period is being set to active,
         * automatically deactivate all other existing active periods.
         */
        static::saving(function (InternshipPeriod $period) {
            if ($period->is_active) {
                // Ignore the current period if it already has an ID
                $query = static::where('is_active', true);
                if ($period->exists) {
                    $query->where('id', '!=', $period->id);
                }
                
                $query->update(['is_active' => false]);
            }
        });
    }

    /**
     * Relasi ke Vacancy (Lowongan).
     *
     * @return HasMany<Vacancy, InternshipPeriod>
     */
    public function vacancies(): HasMany
    {
        return $this->hasMany(Vacancy::class, 'period_id');
    }

    /**
     * Relasi ke InternshipApplication (Pendaftaran Magang).
     *
     * @return HasMany<InternshipApplication, InternshipPeriod>
     */
    public function internshipApplications(): HasMany
    {
        return $this->hasMany(InternshipApplication::class, 'period_id');
    }
}
