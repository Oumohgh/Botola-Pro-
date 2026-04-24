<?php

namespace App\Repositories;

use App\Models\Player;
use App\Models\Team;

class TeamRepository
{
    public function createTeam(array $data): Team
    {
        return Team::create($data);
    }

    public function getPlayersByIds(array $playerIds)
    {
        return Player::query()->whereIn('id', $playerIds)->get();
    }

    public function attachPlayers(Team $team, array $playerIds): void
    {
        $team->players()->syncWithoutDetaching($playerIds);
    }

    public function removePlayer(Team $team, int $playerId): void
    {
        $team->players()->detach($playerId);
    }

    public function findTeamByIdAndUser(int $teamId, int $userId): Team
    {
        return Team::query()
            ->where('id', $teamId)
            ->where('user_id', $userId)
            ->firstOrFail();
    }
}
