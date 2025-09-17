<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ResearchProject extends Model
{
    protected $fillable = ['name', 'slug', 'image_path', 'description', 'content'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function images(): BelongsToMany
    {
        return $this->belongsToMany(Image::class, 'research_project_image');
    }
}
