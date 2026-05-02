<?php

namespace Database\Seeders;

use App\Repositories\FantasyScoringRuleRepository;
use Illuminate\Database\Seeder;

class FantasyScoringRuleSeeder extends Seeder
{
    public function run(): void
    {
        $repo = app(FantasyScoringRuleRepository::class);

        $rows = [
            ['sort_order' => 1, 'action_key' => 'playing_up_to_60_minutes', 'description_fr' => 'Pour un temps de jeu jusqu a 60 minutes', 'points_display' => '1'],
            ['sort_order' => 2, 'action_key' => 'playing_60_minutes_or_more', 'description_fr' => 'Pour un temps de jeu de 60 minutes ou plus (hors arrets de jeu)', 'points_display' => '2'],
            ['sort_order' => 3, 'action_key' => 'goal_goalkeeper', 'description_fr' => 'Pour chaque but marque par un gardien', 'points_display' => '10'],
            ['sort_order' => 4, 'action_key' => 'goal_defender', 'description_fr' => 'Pour chaque but marque par un defenseur', 'points_display' => '6'],
            ['sort_order' => 5, 'action_key' => 'goal_midfielder', 'description_fr' => 'Pour chaque but marque par un milieu de terrain', 'points_display' => '5'],
            ['sort_order' => 6, 'action_key' => 'goal_forward', 'description_fr' => 'Pour chaque but marque par un attaquant', 'points_display' => '4'],
            ['sort_order' => 7, 'action_key' => 'goal_assist', 'description_fr' => 'Pour chaque passe decisive', 'points_display' => '3'],
            ['sort_order' => 8, 'action_key' => 'clean_sheet_gk_def', 'description_fr' => 'Cage inviolable (gardien ou defenseur)', 'points_display' => '4'],
            ['sort_order' => 9, 'action_key' => 'clean_sheet_midfielder', 'description_fr' => 'Cage inviolable (milieu de terrain)', 'points_display' => '1'],
            ['sort_order' => 10, 'action_key' => 'gk_three_saves', 'description_fr' => 'Tous les 3 arrets du gardien', 'points_display' => '1'],
            ['sort_order' => 11, 'action_key' => 'def_cbi_tackles_10', 'description_fr' => 'Au moins 10 debarrages, tirs bloques, interceptions (CBI) et tacles (defenseurs)', 'points_display' => '2'],
            ['sort_order' => 12, 'action_key' => 'mid_fwd_cbi_recoveries_12', 'description_fr' => 'Au moins 12 CBI, tacles et recuperations (milieux et attaquants)', 'points_display' => '2'],
            ['sort_order' => 13, 'action_key' => 'penalty_save', 'description_fr' => 'Pour chaque penalty arrete', 'points_display' => '5'],
            ['sort_order' => 14, 'action_key' => 'penalty_miss', 'description_fr' => 'Pour chaque penalty manque', 'points_display' => '-2'],
            ['sort_order' => 15, 'action_key' => 'match_bonus', 'description_fr' => 'Points bonus pour les meilleurs joueurs du match', 'points_display' => '1-3'],
            ['sort_order' => 16, 'action_key' => 'conceded_pair_gk_def', 'description_fr' => 'Tous les 2 buts encaisses (gardien ou defenseur)', 'points_display' => '-1'],
            ['sort_order' => 17, 'action_key' => 'yellow_card', 'description_fr' => 'Carton jaune', 'points_display' => '-1'],
            ['sort_order' => 18, 'action_key' => 'red_card', 'description_fr' => 'Carton rouge', 'points_display' => '-3'],
            ['sort_order' => 19, 'action_key' => 'own_goal', 'description_fr' => 'But contre son camp', 'points_display' => '-2'],
        ];

        foreach ($rows as $row) {
            $repo->upsertRule($row);
        }
    }
}
