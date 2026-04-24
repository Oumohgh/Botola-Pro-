<?php

namespace App\Repositories;

use App\Models\Vote;

class VoteRepository
{
    public function hasUserVoted(int $userId, int $matchId): bool
    {
        return Vote::query()
            ->where('user_id', $userId)
            ->where('match_id', $matchId)
            ->exists();
    }

    public function votePlayer(array $data): Vote
    {
        return Vote::create($data);
    }
}
