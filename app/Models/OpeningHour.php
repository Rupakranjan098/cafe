<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OpeningHour extends Model
{
    protected $fillable = [
        'day_of_week',
        'open_time',
        'close_time',
        'is_closed',
        'notes',
    ];

    protected $casts = [
        'is_closed' => 'boolean',
    ];
}
