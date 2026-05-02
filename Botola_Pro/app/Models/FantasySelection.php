<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FantasySelection extends Model
{
    protected $fillable = [
        'fantasy_team_id',
        'player_id',
        'price_paid',
    ];

    public function fantasyTeam(): BelongsTo
    {
        return $this->belongsTo(FantasyTeam::class);
    }
}
