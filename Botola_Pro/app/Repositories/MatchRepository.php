<?php

namespace App\Repositories;

use App\Models\FootballMatch;
use Illuminate\Database\Eloquent\Collection;

class MatchRepository
{
    public function getMatches(): Collection
    {
        return FootballMatch::query()
            ->withCount('players')
            ->orderBy('kickoff_at')
            ->get();
    }

    public function getMatchById(int $id): FootballMatch
    {
        return FootballMatch::query()
            ->with('players')
            ->findOrFail($id);
    }
}
