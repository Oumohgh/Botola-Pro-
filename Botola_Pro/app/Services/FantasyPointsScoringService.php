<?php

namespace App\Services;

use App\Repositories\FantasyScoringRuleRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Regles d attribution des points fantasy : lecture via repository, logique metier (calcul futur) ici.
 */
class FantasyPointsScoringService
{
    public function __construct(
        private FantasyScoringRuleRepository $scoringRuleRepository
    ) {}

    /**
     * Grille affichable (FR sans accents), ordre championnat / fantasy.
     */
    public function getRulesForDisplay(): Collection
    {
        return $this->scoringRuleRepository->allOrdered();
    }

    /**
     * Texte d introduction pour la page Fantasy (FR sans accents).
     */
    public function getIntroDescriptionFr(): string
    {
        return 'Pendant la saison, tes joueurs fantasy recoivent des points selon leurs performances dans le championnat (Botola Pro), sur le meme principe qu une grille fantasy professionnelle.';
    }

    public function getSectionTitleFr(): string
    {
        return 'Comment les points sont attribues ?';
    }

    public function getTableHeadingActionFr(): string
    {
        return 'Action';
    }

    public function getTableHeadingPointsFr(): string
    {
        return 'Points';
    }
}
