<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mitra extends Model
{
    protected $fillable = [
        'name',
        'address',
        'industry_type',
        'logo',
    ];

    public function mentors()
    {
        return $this->hasMany(Mentor::class);
    }

    public function applications()
    {
        return $this->hasMany(InternshipApplication::class);
    }

    protected static function booted()
    {
        static::deleting(function (Mitra $mitra) {
            // Delete all associated mentor users when Mitra is deleted
            $mitra->mentors->each(function ($mentor) {
                if ($mentor->user) {
                    $mentor->user->delete();
                }
            });
        });
    }
}
