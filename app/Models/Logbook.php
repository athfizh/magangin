<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Logbook extends Model
{
    protected $fillable = [
        'application_id',
        'start_date',
        'end_date',
        'supervisor_name',
        'status',
        'student_submitted_at',
        'dosen_approved_at',
        'rejection_notes',
    ];

    protected $casts = [
        'start_date'           => 'date',
        'end_date'             => 'date',
        'student_submitted_at' => 'datetime',
        'dosen_approved_at'    => 'datetime',
    ];

    /**
     * Relasi ke entri aktivitas logbook.
     */
    public function activities()
    {
        return $this->hasMany(LogbookActivity::class)->orderBy('date')->orderBy('start_time');
    }

    /**
     * Relasi ke internship application.
     */
    public function application()
    {
        return $this->belongsTo(InternshipApplication::class);
    }
}

