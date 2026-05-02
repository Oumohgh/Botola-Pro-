<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Throwable;

class RajaApiService
{
    public function getPlayers(): array
    {
        $teamId = (int) config('services.sportmonks.team_id', 306);
        $token = config('services.sportmonks.token');

        if (! $token) {
            return [];
        }

        try {
            $response = Http::timeout(25)->get(
                "https://api.sportmonks.com/v3/football/squads/teams/{$teamId}",
                [
                    'api_token' => $token,
                    'include' => 'player;position;detailedPosition',
                ]
            );
        } catch (Throwable $e) {
            report($e);

            return [];
        }

        if (! $response->successful()) {
            return [];
        }

        $payload = $response->json();
        if (! is_array($payload)) {
            return [];
        }

        $data = $payload['data'] ?? null;
        if (! is_array($data)) {
            return [];
        }

        return array_values($data);
    }

    /**
     * Prochains matchs equipe (306). Structure API: $json['data']['upcoming'].
     *
     * @return array<int, array<string, mixed>>
     */
    public function getMatches(): array
    {
        $teamId = (int) config('services.sportmonks.team_id', 306);
        $token = config('services.sportmonks.token');

        if (! $token) {
            return [];
        }

        try {
            $response = Http::timeout(25)->get(
                "https://api.sportmonks.com/v3/football/teams/{$teamId}",
                [
                    'api_token' => $token,
                    'include' => 'upcoming.participants;upcoming.league',
                ]
            );
        } catch (Throwable $e) {
            report($e);

            return [];
        }

        if (! $response->successful()) {
            return [];
        }

        $payload = $response->json();
        if (! is_array($payload)) {
            return [];
        }

        $data = $payload['data'] ?? null;
        if (! is_array($data)) {
            return [];
        }

        $upcoming = $data['upcoming'] ?? [];
        if (! is_array($upcoming)) {
            return [];
        }

        $normalized = [];
        foreach ($upcoming as $fixture) {
            if (is_array($fixture)) {
                $normalized[] = $this->normalizeFixtureRow($fixture);
            }
        }

        return $normalized;
    }

    /**
     * @param  array<string, mixed>  $fixture
     * @return array<string, mixed>
     */
    private function normalizeFixtureRow(array $fixture): array
    {
        $participants = $fixture['participants'] ?? [];
        if (! is_array($participants)) {
            $participants = [];
        }

        if (count($participants) < 2) {
            $nested = data_get($fixture, 'participants.data');
            if (is_array($nested)) {
                $participants = array_values($nested);
            }
        }

        if (count($participants) < 2) {
            $nested = data_get($fixture, 'fixture.participants');
            if (is_array($nested)) {
                $participants = array_values($nested);
            }
        }

        $fixture['participants'] = $participants;

        return $fixture;
    }
}
