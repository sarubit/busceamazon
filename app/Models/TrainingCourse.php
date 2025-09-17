<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingCourse extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'workload', 'estimated_offer'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

}
