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
        'mentor_approved_at',
        'rejection_notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'student_submitted_at' => 'datetime',
        'dosen_approved_at' => 'datetime',
        'mentor_approved_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::updating(function (self $logbook) {
            // 1. Isi dosen_approved_at saat Dosen menyetujui / revisi
            if ($logbook->isDirty('status') && $logbook->status === 'approved_by_dosen') {
                $logbook->dosen_approved_at = now();
            }

            // 2. Isi mentor_approved_at saat Mentor menyetujui
            if ($logbook->isDirty('status') && $logbook->status === 'approved_by_mentor') {
                $logbook->mentor_approved_at = now();
            }
        });
    }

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

