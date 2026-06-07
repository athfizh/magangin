<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vacancy extends Model
{
    protected $fillable = [
        'period_id',
        'coordinator_id',
        'mitra_id',
        'position',
        'description',
        'location',
        'quota',
        'is_active',
        'end_date',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'end_date' => 'date',
        'position' => 'array',
    ];

    public function coordinator()
    {
        return $this->belongsTo(User::class, 'coordinator_id');
    }

    public function dosen() {
        return $this->belongsTo(Dosen::class,'dosen_id');
    }

    public function applications()
    {
        return $this->hasMany(InternshipApplication::class, 'vacancy_id');
    }

    public function internshipPeriod()
    {
        return $this->belongsTo(InternshipPeriod::class, 'period_id');
    }

    public function mitra()
    {
        return $this->belongsTo(Mitra::class, 'mitra_id');
    }
}
