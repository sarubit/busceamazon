<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConferenceArticle extends Model
{
    protected $fillable = ['production_id', 'conference'];

    public function production()
    {
        return $this->belongsTo(Production::class);
    }
}
