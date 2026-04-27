<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Player extends Model
{
    protected $fillable = [
        'club_id',
        'match_id',
        'name',
        'position',
        'club',
        'price',
        'goals',
        'assists',
    ];

    public function match(): BelongsTo
    {
        return $this->belongsTo(MatchModel::class, 'match_id');
    }

    public function clubRelation(): BelongsTo
    {
        // A player belongs to one club.
        return $this->belongsTo(Club::class, 'club_id');
    }

    public function teams(): BelongsToMany
    {
        return $this->belongsToMany(Team::class, 'team_players');
    }

    public function fantasyTeams(): BelongsToMany
    {
        return $this->belongsToMany(FantasyTeam::class, 'fantasy_team_players');
    }

    public function votes(): HasMany
    {
        return $this->hasMany(Vote::class);
    }
}
