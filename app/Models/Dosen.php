<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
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

    protected $casts = [
        'skills' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function applications()
    {
        return $this->hasMany(InternshipApplication::class, 'lecturer_id');
    }

    
    

}
