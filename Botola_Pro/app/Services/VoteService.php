<?php

namespace App\Services;

use App\Models\Vote;
use App\Repositories\VoteRepository;
use Illuminate\Validation\ValidationException;

class VoteService
{
    public function __construct(private readonly VoteRepository $voteRepository)
    {
    }

    public function votePlayer(array $data, int $userId): Vote
    {
        if ($this->voteRepository->hasUserVoted($userId, $data['match_id'])) {
            throw ValidationException::withMessages([
                'match_id' => ['You already voted for this match.'],
            ]);
        }

        return $this->voteRepository->votePlayer([
            'user_id' => $userId,
            'match_id' => $data['match_id'],
            'player_id' => $data['player_id'],
        ]);
    }
}
