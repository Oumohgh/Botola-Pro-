<?php

namespace App\Services;

use App\Repositories\PlayerRepository;
use Illuminate\Database\Eloquent\Collection;

class PlayerService
{
    public function __construct(private  PlayerRepository $playerRepository)
    {
    }

    public function getPlayers(): Collection
    {
        return $this->playerRepository->getPlayers();
    }
}
