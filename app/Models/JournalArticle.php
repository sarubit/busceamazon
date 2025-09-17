<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JournalArticle extends Model
{
    protected $fillable = ['production_id', 'journal', 'issn'];

    public function production()
    {
        return $this->belongsTo(Production::class);
    }
}
