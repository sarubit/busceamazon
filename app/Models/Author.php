<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    protected $fillable = ['name', 'lattes'];

    public function setNameAttribute($value)
    {
        $this->attributes['name'] = mb_strtoupper(trim($value), 'UTF-8');
    }

    public function productions()
    {
        return $this->belongsToMany(Production::class, 'production_has_authors');
    }
}
