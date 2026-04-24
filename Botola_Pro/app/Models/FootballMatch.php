<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FootballMatch extends Model
{
    protected $table = 'matches';

    protected $fillable = [
        'home_team',
        'away_team',
        'kickoff_at',
        'home_score',
        'away_score',
        'status',
    ];

    public function players(): HasMany
    {
        return $this->hasMany(Player::class, 'match_id');
    }
}
