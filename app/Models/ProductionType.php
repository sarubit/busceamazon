<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionType extends Model
{
    protected $fillable = ['name', 'slug'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function productions()
    {
        return $this->hasMany(Production::class);
    }
}
