<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mentor extends Model
{
    protected $fillable = [
        'user_id',
        'mitra_id',
        'full_name',
        'signature_path',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function mitra()
    {
        return $this->belongsTo(Mitra::class);
    }

    public function applications()
    {
        return $this->hasMany(InternshipApplication::class, 'mentor_id');
    }
}
