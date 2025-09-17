<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $fillable = [
        'position_time',
        'latitude',
        'longitude',
        'speed',
        'direction',
        'battery',
        'track_way',
    ];

    protected $casts = [
        'position_time' => 'datetime',
    ];
}
