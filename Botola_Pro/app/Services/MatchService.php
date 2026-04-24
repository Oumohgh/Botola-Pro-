<?php

namespace App\Services;

use App\Models\FootballMatch;
use App\Repositories\MatchRepository;
use Illuminate\Database\Eloquent\Collection;

class MatchService
{
    public function __construct(private readonly MatchRepository $matchRepository)
    {
    }

    public function getMatches(): Collection
    {
        return $this->matchRepository->getMatches();
    }

    public function getMatch(int $id): FootballMatch
    {
        return $this->matchRepository->getMatchById($id);
    }
}
