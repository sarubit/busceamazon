<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Award extends Model
{

    protected $casts = [
        'authors' => 'array',
        'date' => 'date'
    ];
}
