<?php

namespace Database\Seeders;

use App\Models\Club;
use App\Models\Team;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClubSeeder extends Seeder
{
    /**
     * Botola Pro D1 standings snapshot (17 games played).
     * Order is fixed via `position` so ties match the official table.
     */
    public function run(): void
    {
        $clubs = [
            ['name' => 'Maghreb AS de Fès', 'logo' => 'Mas.png', 'position' => 1, 'points' => 37, 'wins' => 10, 'draws' => 7, 'losses' => 0, 'gf' => 28, 'ga' => 8],
            ['name' => 'AS FAR', 'logo' => 'AsFar.png', 'position' => 2, 'points' => 35, 'wins' => 9, 'draws' => 8, 'losses' => 0, 'gf' => 27, 'ga' => 8],
            ['name' => 'Raja Club Athletic', 'logo' => 'raja-club-athletic.png', 'position' => 3, 'points' => 33, 'wins' => 9, 'draws' => 6, 'losses' => 2, 'gf' => 22, 'ga' => 7],
            ['name' => 'Wydad Athletic Club', 'logo' => 'wydad-athletic-club.png', 'position' => 4, 'points' => 31, 'wins' => 9, 'draws' => 4, 'losses' => 4, 'gf' => 27, 'ga' => 15],
            ['name' => 'RS Berkane', 'logo' => null, 'position' => 5, 'points' => 30, 'wins' => 8, 'draws' => 6, 'losses' => 3, 'gf' => 25, 'ga' => 16],
            ['name' => 'Difaâ Hassani El Jadida', 'logo' => null, 'position' => 6, 'points' => 27, 'wins' => 7, 'draws' => 6, 'losses' => 4, 'gf' => 15, 'ga' => 16],
            ['name' => 'COD Meknès', 'logo' => null, 'position' => 7, 'points' => 26, 'wins' => 7, 'draws' => 5, 'losses' => 5, 'gf' => 12, 'ga' => 13],
            ['name' => 'Fath Union Sport', 'logo' => null, 'position' => 8, 'points' => 21, 'wins' => 6, 'draws' => 3, 'losses' => 8, 'gf' => 20, 'ga' => 24],
            ['name' => 'Kawkab AC', 'logo' => 'kawkab.png', 'position' => 9, 'points' => 20, 'wins' => 4, 'draws' => 8, 'losses' => 5, 'gf' => 14, 'ga' => 13],
            ['name' => 'IR Tanger', 'logo' => null, 'position' => 10, 'points' => 17, 'wins' => 3, 'draws' => 8, 'losses' => 6, 'gf' => 14, 'ga' => 21],
            ['name' => 'RCA Zemamra', 'logo' => null, 'position' => 11, 'points' => 16, 'wins' => 4, 'draws' => 4, 'losses' => 9, 'gf' => 15, 'ga' => 24],
            ['name' => 'Olympic Dcheira', 'logo' => null, 'position' => 12, 'points' => 16, 'wins' => 4, 'draws' => 4, 'losses' => 9, 'gf' => 15, 'ga' => 26],
            ['name' => 'HUS Agadir', 'logo' => null, 'position' => 13, 'points' => 16, 'wins' => 4, 'draws' => 4, 'losses' => 9, 'gf' => 13, 'ga' => 24],
            ['name' => 'Union Touarga Sports', 'logo' => null, 'position' => 14, 'points' => 13, 'wins' => 1, 'draws' => 10, 'losses' => 6, 'gf' => 17, 'ga' => 25],
            ['name' => 'OC Safi', 'logo' => null, 'position' => 15, 'points' => 12, 'wins' => 2, 'draws' => 6, 'losses' => 9, 'gf' => 14, 'ga' => 27],
            ['name' => 'US Yacoub El Mansour', 'logo' => null, 'position' => 16, 'points' => 11, 'wins' => 2, 'draws' => 5, 'losses' => 10, 'gf' => 17, 'ga' => 28],
        ];

        DB::transaction(function () use ($clubs) {
            Team::query()->delete();
            Club::query()->delete();

            foreach ($clubs as $row) {
                $club = Club::create($row);
                Team::create([
                    'club_id' => $club->id,
                    'name' => $club->name.' Team',
                ]);
            }
        });
    }
}
