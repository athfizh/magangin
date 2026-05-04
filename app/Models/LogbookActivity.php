<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogbookActivity extends Model
{
    protected $fillable = [
        'logbook_id',
        'date',
        'start_time',
        'end_time',
        'activity',
    ];

    public function logbook()
    {
        return $this->belongsTo(Logbook::class);
    }
}
