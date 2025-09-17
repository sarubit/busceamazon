<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Team extends Model
{
    public function type(): BelongsTo
    {
        return $this->belongsTo(TeamType::class, 'team_type_id');
    }
}
