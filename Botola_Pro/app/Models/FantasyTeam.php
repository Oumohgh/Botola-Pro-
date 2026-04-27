<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class FantasyTeam extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'budget',
    ];

    public function user(): BelongsTo
    {
        // A fantasy team belongs to one user.
        return $this->belongsTo(User::class);
    }

    public function players(): BelongsToMany
    {
        // A fantasy team has many players through a pivot table.
        return $this->belongsToMany(Player::class, 'fantasy_team_players');
    }
}
