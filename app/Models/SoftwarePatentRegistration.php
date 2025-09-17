<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SoftwarePatentRegistration extends Model
{
    protected $fillable = ['production_id', 'registration_number'];

    public function production()
    {
        return $this->belongsTo(Production::class);
    }
}
