<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Club extends Model
{
    protected $fillable = [
        'name',
        'city',
    ];

    public function players(): HasMany
    {
        // A club has many players.
        return $this->hasMany(Player::class);
    }

    public function homeMatches(): HasMany
    {
        return $this->hasMany(MatchModel::class, 'home_club_id');
    }

    public function awayMatches(): HasMany
    {
        return $this->hasMany(MatchModel::class, 'away_club_id');
    }

    public function standing(): HasOne
    {
        // A standing row belongs to one club (one row per club).
        return $this->hasOne(Standing::class);
    }
}
