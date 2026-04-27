<?php

namespace Database\Seeders;

use App\Models\Club;
use App\Models\MatchModel;
use Illuminate\Database\Seeder;

class MatchSeeder extends Seeder
{
    public function run(): void
    {
        $faker = fake();
        $statuses = ['scheduled', 'live', 'finished'];
        $clubs = Club::all();

        for ($i = 0; $i < 10; $i++) {
            $homeClub = $clubs->random();
            $awayClub = $clubs->where('id', '!=', $homeClub->id)->random();

            $homeScore = $faker->numberBetween(0, 4);
            $awayScore = $faker->numberBetween(0, 4);

            MatchModel::create([
                'home_club_id' => $homeClub->id,
                'away_club_id' => $awayClub->id,
                'team_home' => $homeClub->name,
                'team_away' => $awayClub->name,
                'score' => $homeScore . '-' . $awayScore,
                'status' => $faker->randomElement($statuses),
            ]);
        }
    }
}
