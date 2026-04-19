<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InternshipApplication extends Model
{
    protected $fillable = [
        'period_id',
        'student_id',
        'vacancy_id',
        'status',
        'lecturer_id',
        'applied_at',
        'processed_at',
        'notes',
    ];

    protected $casts = [
        'applied_at' => 'datetime',
        'processed_at' => 'datetime',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function vacancy()
    {
        return $this->belongsTo(Vacancy::class, 'vacancy_id');
    }

    public function lecturer()
    {
        return $this->belongsTo(Dosen::class, 'lecturer_id');
    }

    public function internshipPeriod()
    {
        return $this->belongsTo(InternshipPeriod::class, 'period_id');
    }
}
