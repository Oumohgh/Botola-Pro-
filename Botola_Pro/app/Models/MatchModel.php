<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MatchModel extends Model
{
    protected $table = 'matches';

    protected $fillable = [
        'home_club_id',
        'away_club_id',
        'team_home',
        'team_away',
        'score',
        'status',
    ];

    public function homeClub(): BelongsTo
    {
        // The club playing at home.
        return $this->belongsTo(Club::class, 'home_club_id');
    }

    public function awayClub(): BelongsTo
    {
        // The club playing away.
        return $this->belongsTo(Club::class, 'away_club_id');
    }
}
