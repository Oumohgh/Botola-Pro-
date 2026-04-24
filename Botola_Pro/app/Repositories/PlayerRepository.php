<?php

namespace App\Repositories;

use App\Models\Player;
use Illuminate\Database\Eloquent\Collection;

class PlayerRepository
{
    public function getPlayers(): Collection
    {
        return Player::query()->orderBy('name')->get();
    }
}
