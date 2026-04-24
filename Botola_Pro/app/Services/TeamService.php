<?php

namespace App\Services;

use App\Models\Team;
use App\Repositories\TeamRepository;
use Illuminate\Validation\ValidationException;

class TeamService
{
    private const MAX_PLAYERS = 11;

    public function __construct(private readonly TeamRepository $teamRepository)
    {
    }

    public function createTeam(array $data, int $userId): Team
    {
        if (count($data['player_ids']) !== self::MAX_PLAYERS) {
            throw ValidationException::withMessages([
                'player_ids' => ['A fantasy team must have exactly 11 players.'],
            ]);
        }

        $players = $this->teamRepository->getPlayersByIds($data['player_ids']);
        $totalCost = $players->sum('price');

        if ($players->count() !== self::MAX_PLAYERS) {
            throw ValidationException::withMessages([
                'player_ids' => ['Some players do not exist.'],
            ]);
        }

        if ($totalCost > $data['budget']) {
            throw ValidationException::withMessages([
                'budget' => ['Selected players exceed budget.'],
            ]);
        }

        $team = $this->teamRepository->createTeam([
            'user_id' => $userId,
            'name' => $data['name'],
            'budget' => $data['budget'],
            'budget_remaining' => $data['budget'] - $totalCost,
        ]);

        $this->teamRepository->attachPlayers($team, $data['player_ids']);

        return $team->load('players');
    }

    public function transfer(array $data, int $teamId, int $userId): Team
    {
        $team = $this->teamRepository->findTeamByIdAndUser($teamId, $userId);
        $outPlayer = $this->teamRepository->getPlayersByIds([$data['out_player_id']])->first();
        $inPlayer = $this->teamRepository->getPlayersByIds([$data['in_player_id']])->first();

        if (! $team->players()->where('player_id', $data['out_player_id'])->exists()) {
            throw ValidationException::withMessages([
                'out_player_id' => ['Player to transfer out is not in your team.'],
            ]);
        }

        $newBudget = $team->budget_remaining + $outPlayer->price - $inPlayer->price;
        if ($newBudget < 0) {
            throw ValidationException::withMessages([
                'in_player_id' => ['Not enough budget for this transfer.'],
            ]);
        }

        $this->teamRepository->removePlayer($team, $data['out_player_id']);
        $this->teamRepository->attachPlayers($team, [$data['in_player_id']]);

        $team->update(['budget_remaining' => $newBudget]);

        return $team->fresh()->load('players');
    }
}
