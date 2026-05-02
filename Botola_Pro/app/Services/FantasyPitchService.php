<?php

namespace App\Services;

use App\Models\FantasySelection;
use Illuminate\Support\Collection;

class FantasyPitchService
{
    /** Formation affichee (4-3-3) : totaux = 11 */
    public const FORMATION = [
        'att' => 3,
        'mid' => 3,
        'def' => 4,
        'gk' => 1,
    ];

    /**
     * @param  array<int, array<string, mixed>>  $squadEntries
     * @return array<int, array<string, mixed>>
     */
    public static function indexByPlayerId(array $squadEntries): array
    {
        $map = [];
        foreach ($squadEntries as $entry) {
            $player = $entry['player'] ?? null;
            $id = is_array($player) ? (int) ($player['id'] ?? 0) : 0;
            if ($id > 0) {
                $map[$id] = $entry;
            }
        }

        return $map;
    }

    /**
     * Code poste pour prix et placement terrain.
     */
    public static function positionCode(array $squadEntry): string
    {
        $chunks = [];
        foreach (['detailedPosition', 'detailedposition', 'position'] as $key) {
            $block = $squadEntry[$key] ?? null;
            if (! is_array($block)) {
                continue;
            }
            foreach (['name', 'developer_name', 'code'] as $field) {
                if (! empty($block[$field])) {
                    $chunks[] = strtolower((string) $block[$field]);
                }
            }
        }

        $haystack = implode(' ', $chunks);

        if ($haystack === '') {
            return 'mid';
        }

        if (str_contains($haystack, 'goalkeeper')
            || preg_match('/\bgoal[\s_-]?keeper\b/', $haystack)
            || preg_match('/\bgk\b/', $haystack)) {
            return 'gk';
        }

        if (str_contains($haystack, 'defender')
            || str_contains($haystack, 'defence')
            || preg_match('/\bdef\b/', $haystack)
            || str_contains($haystack, 'back')) {
            return 'def';
        }

        if (str_contains($haystack, 'attacker')
            || str_contains($haystack, 'forward')
            || str_contains($haystack, 'striker')
            || str_contains($haystack, 'winger')
            || preg_match('/\bfwd\b/', $haystack)
            || preg_match('/\batt\b/', $haystack)) {
            return 'att';
        }

        if (str_contains($haystack, 'midfielder')
            || str_contains($haystack, 'midfield')
            || preg_match('/\bmid\b/', $haystack)) {
            return 'mid';
        }

        return 'mid';
    }

    /**
     * @param  Collection<int, \App\Models\FantasySelection>  $selections
     * @param  array<int, array<string, mixed>>  $playersById
     * @param  array<int, float>  $playerPrices
     * @return array{
     *   att: array<int, array<string, mixed>|null>,
     *   mid: array<int, array<string, mixed>|null>,
     *   def: array<int, array<string, mixed>|null>,
     *   gk: array<int, array<string, mixed>|null>
     * }
     */
    public static function buildStartingEleven(Collection $selections, array $playersById, array $playerPrices): array
    {
        $limits = self::FORMATION;
        $pools = ['gk' => [], 'def' => [], 'mid' => [], 'att' => []];

        foreach ($selections->sortBy('created_at') as $selection) {
            $entry = $playersById[$selection->player_id] ?? null;
            if (! $entry) {
                continue;
            }
            $code = self::positionCode($entry);
            $pools[$code][] = self::slotPayload($selection, $entry, $playerPrices);
        }

        $out = ['att' => [], 'mid' => [], 'def' => [], 'gk' => []];
        foreach (['att', 'mid', 'def', 'gk'] as $pos) {
            $need = $limits[$pos];
            $picked = array_slice($pools[$pos], 0, $need);
            for ($i = 0; $i < $need; $i++) {
                $out[$pos][$i] = $picked[$i] ?? null;
            }
        }

        return $out;
    }

    /**
     * @return array<string, mixed>
     */
    private static function slotPayload(FantasySelection $selection, array $entry, array $playerPrices): array
    {
        $player = $entry['player'] ?? [];
        $id = (int) ($player['id'] ?? $selection->player_id);
        $name = $player['display_name'] ?? $player['name'] ?? ('#'.$id);
        $img = is_string($player['image_path'] ?? null) ? $player['image_path'] : null;
        $pos = $entry['position'] ?? [];
        $posName = is_array($pos) ? strtolower((string) ($pos['name'] ?? '')) : '';
        $short = match (true) {
            str_contains($posName, 'goal') => 'GAR',
            str_contains($posName, 'defen') => 'DEF',
            str_contains($posName, 'mid') => 'MIL',
            str_contains($posName, 'attack') || str_contains($posName, 'forward') => 'ATT',
            default => strtoupper(substr(self::positionCode($entry), 0, 3)),
        };

        return [
            'player_id' => $id,
            'name' => $name,
            'image' => $img,
            'position_short' => $short,
            'price_m' => isset($playerPrices[$id]) ? round($playerPrices[$id] / 1_000_000, 2) : 0.0,
            'price_paid_m' => round((float) ($selection->price_paid ?? 0) / 1_000_000, 2),
        ];
    }
}
