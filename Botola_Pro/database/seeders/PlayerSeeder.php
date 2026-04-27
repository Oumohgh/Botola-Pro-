<?php

namespace Database\Seeders;

use App\Models\Club;
use App\Models\Player;
use Illuminate\Database\Seeder;

class PlayerSeeder extends Seeder
{
    public function run(): void
    {
        $faker = fake();
        $positions = ['GK', 'DF', 'MF', 'FW'];

        $clubs = Club::all();

        foreach ($clubs as $club) {
            for ($i = 1; $i <= 15; $i++) {
                Player::create([
                    'club_id' => $club->id,
                    'name' => $faker->firstName() . ' ' . $faker->lastName(),
                    'position' => $faker->randomElement($positions),
                    'club' => $club->name,
                    'price' => $faker->randomFloat(2, 4, 14),
                    'goals' => 0,
                    'assists' => 0,
                ]);
            }
        }
    }
}
