<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AcademicDocument extends Model
{
    protected $fillable = ['production_id', 'supervisor', 'supervisor_lattes', 'co_supervisor', 'co_supervisor_lattes'];

    public function production()
    {
        return $this->belongsTo(Production::class);
    }
}
