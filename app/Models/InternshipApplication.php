<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;


class InternshipApplication extends Model
{
    protected $fillable = [
        'period_id',
        'student_id',
        'vacancy_id',
        'position',
        'status',
        'lecturer_id',
        'mentor_id',
        'applied_at',
        'processed_at',
        'notes',
    ];

    protected $casts = [
        'applied_at'   => 'datetime',
        'processed_at' => 'datetime',
    ];

    /**
     * Batasi aplikasi magang berdasarkan program studi mahasiswa.
     *
     * @param  Builder<InternshipApplication>  $query
     * @param  string|null  $programStudi
     * @return Builder<InternshipApplication>
     */
    public function scopeForStudentProgramStudi(Builder $query, ?string $programStudi): Builder
    {
        if (! $programStudi) {
            return $query->whereRaw('1 = 0');
        }

        return $query->whereHas('student.studentProfile', function (Builder $studentProfileQuery) use ($programStudi): void {
            $studentProfileQuery->where('program_studi', $programStudi);
        });
    }


    protected static function booted(): void
    {
        // Saat record di-update dan lecturer_id berubah
        static::updating(function (self $application) {
            // Otomatis isi processed_at saat status berubah ke accepted
            if ($application->isDirty('status') && $application->status === 'accepted') {
                $application->processed_at = now();
            }

            $oldId = $application->getOriginal('lecturer_id');
            $newId = $application->lecturer_id;

            if ($oldId === $newId) {
                return;
            }

            // Kembalikan quota ke dosen lama
            if ($oldId) {
                Dosen::where('id', $oldId)->increment('quota');
            }

            // Kurangi quota dari dosen baru (hanya jika quota masih tersedia)
            if ($newId) {
                $dosen = Dosen::find($newId);
                if ($dosen && $dosen->quota > 0) {
                    $dosen->decrement('quota');
                } elseif ($dosen && $dosen->quota <= 0) {
                    // Batalkan update jika quota habis
                    throw new \RuntimeException(
                        "Dosen {$dosen->full_name} sudah memenuhi kuota bimbingan ({$dosen->quota} slot tersisa)."
                    );
                }
            }
        });

        // Saat record baru dibuat dengan lecturer_id langsung terisi
        static::created(function (self $application) {
            if ($application->lecturer_id) {
                $dosen = Dosen::find($application->lecturer_id);
                if ($dosen && $dosen->quota > 0) {
                    $dosen->decrement('quota');
                }
            }
        });

        // Saat record dihapus — kembalikan quota
        static::deleted(function (self $application) {
            if ($application->lecturer_id) {
                Dosen::where('id', $application->lecturer_id)->increment('quota');
            }
        });
    }

    // ─────────────────────────────────────────────
    // Relations
    // ─────────────────────────────────────────────

    /**
     * Relasi ke mahasiswa (User role student).
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    /**
     * Relasi ke lowongan magang.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function vacancy()
    {
        return $this->belongsTo(Vacancy::class, 'vacancy_id');
    }

    /**
     * Relasi ke dosen pembimbing.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function lecturer()
    {
        return $this->belongsTo(Dosen::class, 'lecturer_id');
    }

    /**
     * Relasi ke periode magang.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function internshipPeriod()
    {
        return $this->belongsTo(InternshipPeriod::class, 'period_id');
    }

    public function mentor()
    {
        return $this->belongsTo(Mentor::class, 'mentor_id');
    }

    
}
