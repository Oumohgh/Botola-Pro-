<?php

namespace App\Services;

class FantasyPricingService
{
    public const TOTAL_BUDGET = 100_000_000;

    public const PRICE_ATTACKER = 10_000_000;

    public const PRICE_MIDFIELDER = 7_000_000;

    public const PRICE_DEFENDER = 5_000_000;

    public const PRICE_GOALKEEPER = 3_000_000;

    /**
     * Prix fixes par poste (Sportmonks position name).
     *
     * @param  array<int, array<string, mixed>>  $squadEntries
     * @return array{prices: array<int, float>, buckets: array<string, never>}
     */
    public function pricesForSquad(array $squadEntries): array
    {
        $prices = [];

        foreach ($squadEntries as $entry) {
            $player = $entry['player'] ?? null;
            if (! is_array($player) || empty($player['id'])) {
                continue;
            }
            $pid = (int) $player['id'];
            $code = FantasyPitchService::positionCode($entry);
            $base = match ($code) {
                'gk' => self::PRICE_GOALKEEPER,
                'def' => self::PRICE_DEFENDER,
                'mid' => self::PRICE_MIDFIELDER,
                'att' => self::PRICE_ATTACKER,
                default => self::PRICE_MIDFIELDER,
            };
            $prices[$pid] = (float) $this->varyPriceWithinTier($pid, $base);
        }

        return ['prices' => $prices, 'buckets' => []];
    }

    /**
     * Variation deterministe par joueur (meme poste, valeurs differentes), ~±10 %.
     */
    private function varyPriceWithinTier(int $playerId, int $base): int
    {
        if ($base <= 0) {
            return 0;
        }
        $span = (int) max(250_000, (int) ($base * 0.10));
        $h = ($playerId * 1_000_003 + 17) & 0x7FFFFFFF;

        return $base + (($h % (2 * $span + 1)) - $span);
    }

    public function priceForPlayer(array $squadEntry, array $pricesByPlayerId): float
    {
        $player = $squadEntry['player'] ?? null;
        $id = is_array($player) ? (int) ($player['id'] ?? 0) : 0;

        return $pricesByPlayerId[$id] ?? 0.0;
    }
}
