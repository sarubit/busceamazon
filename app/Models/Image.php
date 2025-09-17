<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Image extends Model
{

    public function news(): BelongsToMany
    {
        return $this->belongsToMany(News::class, 'news_image');
    }

    public function laboratory(): BelongsToMany
    {
        return $this->belongsToMany(Laboratory::class, 'laboratory_image');
    }

    public function researchProject(): BelongsToMany
    {
        return $this->belongsToMany(ResearchProject::class, 'research_project_image');
    }

    public function event(): BelongsToMany
    {
        return $this->belongsToMany(Event::class, 'event_image');
    }
}
