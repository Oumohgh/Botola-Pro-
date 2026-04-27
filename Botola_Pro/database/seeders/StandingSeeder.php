<?php

namespace Database\Seeders;

use App\Models\Club;
use App\Models\Standing;
use Illuminate\Database\Seeder;

class StandingSeeder extends Seeder
{
    public function run(): void
    {
        $clubs = Club::all()->shuffle()->values();

        foreach ($clubs as $index => $club) {
            $position = $index + 1;
            $played = 24;
            $won = max(0, 13 - $index);
            $drawn = max(3, 8 - intdiv($index, 2));
            $lost = max(0, $played - $won - $drawn);
            $goalsFor = max(18, 38 - $index);
            $goalsAgainst = 12 + $index;
            $goalDifference = $goalsFor - $goalsAgainst;
            $points = ($won * 3) + $drawn;

            Standing::updateOrCreate(
                ['club_id' => $club->id],
                [
                    'played' => $played,
                    'won' => $won,
                    'drawn' => $drawn,
                    'lost' => $lost,
                    'goals_for' => $goalsFor,
                    'goals_against' => $goalsAgainst,
                    'goal_difference' => $goalDifference,
                    'points' => $points,
                    'position' => $position,
                ]
            );
        }
    }
}
