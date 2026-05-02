<?php

namespace App\Repositories;

use App\Models\FantasyScoringRule;
use Illuminate\Database\Eloquent\Collection;

class FantasyScoringRuleRepository
{
    public function allOrdered(): Collection
    {
        return FantasyScoringRule::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    public function findByActionKey(string $actionKey): ?FantasyScoringRule
    {
        return FantasyScoringRule::query()
            ->where('action_key', $actionKey)
            ->first();
    }

    public function upsertRule(array $attributes): FantasyScoringRule
    {
        return FantasyScoringRule::updateOrCreate(
            ['action_key' => $attributes['action_key']],
            [
                'sort_order' => $attributes['sort_order'],
                'description_fr' => $attributes['description_fr'],
                'points_display' => $attributes['points_display'],
            ]
        );
    }
}
