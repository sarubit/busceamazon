<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class News extends Model
{

    public function images(): BelongsToMany
    {
        return $this->belongsToMany(Image::class, 'news_image');
    }
}
