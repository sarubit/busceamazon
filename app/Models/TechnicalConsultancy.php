<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TechnicalConsultancy extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'benefits', 'content'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected $casts = [
        'benefits' => 'array'
    ];
}
