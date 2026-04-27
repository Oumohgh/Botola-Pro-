<?php

namespace Database\Seeders;

use App\Models\Club;
use Illuminate\Database\Seeder;

class ClubSeeder extends Seeder
{
    public function run(): void
    {
        $clubs = [
            ['name' => 'Raja Casablanca', 'city' => 'Casablanca'],
            ['name' => 'Wydad AC', 'city' => 'Casablanca'],
            ['name' => 'FAR Rabat', 'city' => 'Rabat'],
            ['name' => 'Maghreb Fes', 'city' => 'Fes'],
            ['name' => 'RSB Berkane', 'city' => 'Berkane'],
            ['name' => 'Hassania Agadir', 'city' => 'Agadir'],
            ['name' => 'Moghreb Tetouan', 'city' => 'Tetouan'],
            ['name' => 'Olympic Safi', 'city' => 'Safi'],
            ['name' => 'Ittihad Tanger', 'city' => 'Tangier'],
            ['name' => 'Chabab Mohammedia', 'city' => 'Mohammedia'],
            ['name' => 'FUS Rabat', 'city' => 'Rabat'],
            ['name' => 'Difaa El Jadida', 'city' => 'El Jadida'],
            ['name' => 'Youssoufia Berrechid', 'city' => 'Berrechid'],
            ['name' => 'SCCM Chabab Mohammedia', 'city' => 'Mohammedia'],
            ['name' => 'Union Touarga', 'city' => 'Rabat'],
            ['name' => 'Renaissance Zemamra', 'city' => 'Zemamra'],
        ];

        foreach ($clubs as $club) {
            Club::updateOrCreate(['name' => $club['name']], $club);
        }
    }
}
