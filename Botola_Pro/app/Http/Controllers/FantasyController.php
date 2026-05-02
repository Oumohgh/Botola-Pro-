<?php

namespace App\Http\Controllers;

use App\Models\FantasySelection;
use App\Models\FantasyTeam;
use App\Services\FantasyPitchService;
use App\Services\FantasyPointsScoringService;
use App\Services\FantasyPricingService;
use App\Services\RajaApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FantasyController extends Controller
{
    private const MAX_SQUAD_PLAYERS = 15;

    public function __construct(
        private RajaApiService $apiService,
        private FantasyPricingService $pricingService,
        private FantasyPointsScoringService $fantasyPointsScoringService
    ) {}

    public function index(Request $request)
    {
        $players = $this->apiService->getPlayers();
        $pricing = $this->pricingService->pricesForSquad($players);
        $playerPrices = $pricing['prices'];
        $priceBuckets = $pricing['buckets'];

        $fantasyTeam = Auth::user()?->fantasyTeam()->with('selections')->first();

        $selectedPlayerIds = $fantasyTeam
            ? $fantasyTeam->selections->pluck('player_id')->all()
            : [];
        $request->session()->put('fantasy.selected_player_ids', $selectedPlayerIds);

        $marketPlayers = collect($players)
            ->filter(function (array $squadEntry) use ($selectedPlayerIds) {
                $player = $squadEntry['player'] ?? null;
                $playerId = (int) (($player['id'] ?? null) ?: ($squadEntry['player_id'] ?? 0));

                return $playerId > 0 && ! in_array($playerId, $selectedPlayerIds, true);
            })
            ->values()
            ->all();

        $playersById = FantasyPitchService::indexByPlayerId($players);
        $startingEleven = FantasyPitchService::buildStartingEleven(
            $fantasyTeam?->selections ?? collect(),
            $playersById,
            $playerPrices
        );

        $squadRoster = [];
        if ($fantasyTeam) {
            foreach ($fantasyTeam->selections as $sel) {
                $entry = $playersById[$sel->player_id] ?? null;
                $p = $entry['player'] ?? [];
                $squadRoster[] = [
                    'player_id' => $sel->player_id,
                    'name' => $p['display_name'] ?? $p['name'] ?? ('#'.$sel->player_id),
                    'image' => is_string($p['image_path'] ?? null) ? $p['image_path'] : null,
                    'price_paid_m' => round((float) $sel->price_paid / 1_000_000, 2),
                    'filter_code' => $entry ? FantasyPitchService::positionCode($entry) : 'mid',
                ];
            }
        }

        $goalLeaders = [];

        $scoringRules = $this->fantasyPointsScoringService->getRulesForDisplay();
        $scoringTitleFr = $this->fantasyPointsScoringService->getSectionTitleFr();
        $scoringIntroFr = $this->fantasyPointsScoringService->getIntroDescriptionFr();
        $scoringColActionFr = $this->fantasyPointsScoringService->getTableHeadingActionFr();
        $scoringColPointsFr = $this->fantasyPointsScoringService->getTableHeadingPointsFr();

        return view('pages.fantasy', compact(
            'players',
            'marketPlayers',
            'playerPrices',
            'priceBuckets',
            'fantasyTeam',
            'startingEleven',
            'squadRoster',
            'goalLeaders',
            'scoringRules',
            'scoringTitleFr',
            'scoringIntroFr',
            'scoringColActionFr',
            'scoringColPointsFr'
        ));
    }

    public function selectPlayer(Request $request)
    {
        $request->validate([
            'player_id' => 'required|integer',
        ], [
            'player_id.required' => 'Joueur manquant.',
            'player_id.integer' => 'Identifiant joueur invalide.',
        ]);

        $user = Auth::user();
        if (! $user) {
            return redirect()->route('login');
        }

        $players = $this->apiService->getPlayers();
        $playerPrices = $this->pricingService->pricesForSquad($players)['prices'];
        $playerId = (int) $request->player_id;
        $playerCost = $playerPrices[$playerId] ?? null;

        if ($playerCost === null || $playerCost <= 0) {
            return back()->with('error', 'Joueur inconnu ou prix indisponible.');
        }

        $fantasyTeam = $user->fantasyTeam;

        if (! $fantasyTeam) {
            $fantasyTeam = FantasyTeam::create([
                'user_id' => $user->id,
                'name' => $user->name."'s Team",
                'budget' => FantasyPricingService::TOTAL_BUDGET,
                'budget_remaining' => FantasyPricingService::TOTAL_BUDGET,
            ]);
        }

        $fantasyTeam->loadCount('selections');

        if ($fantasyTeam->selections_count >= self::MAX_SQUAD_PLAYERS) {
            return back()->with('error', 'Ton equipe est complete (15 joueurs)');
        }

        if (FantasySelection::where('fantasy_team_id', $fantasyTeam->id)->where('player_id', $playerId)->exists()) {
            return back()->with('error', 'Ce joueur est deja dans ton equipe.');
        }

        if ($fantasyTeam->budget_remaining < $playerCost) {
            return back()->with('error', 'Budget insuffisant !');
        }

        FantasySelection::create([
            'fantasy_team_id' => $fantasyTeam->id,
            'player_id' => $playerId,
            'price_paid' => $playerCost,
        ]);

        $fantasyTeam->budget_remaining = round((float) $fantasyTeam->budget_remaining - $playerCost, 2);
        $fantasyTeam->save();

        $request->session()->put(
            'fantasy.selected_player_ids',
            FantasySelection::where('fantasy_team_id', $fantasyTeam->id)->pluck('player_id')->all()
        );

        return back()->with('success', 'Joueur ajoute a ton equipe ');
    }

    public function removePlayer(Request $request)
    {
        $request->validate([
            'player_id' => 'required|integer',
        ], [
            'player_id.required' => 'Joueur manquant.',
            'player_id.integer' => 'Identifiant joueur invalide.',
        ]);

        $user = Auth::user();
        if (! $user) {
            return redirect()->route('login');
        }

        $fantasyTeam = $user->fantasyTeam;
        if (! $fantasyTeam) {
            return back()->with('error', 'Aucune equipe fantasy.');
        }

        $playerId = (int) $request->player_id;
        $selection = FantasySelection::where('fantasy_team_id', $fantasyTeam->id)
            ->where('player_id', $playerId)
            ->first();

        if (! $selection) {
            return back()->with('error', 'Ce joueur n est pas dans ton equipe.');
        }

        $refund = (float) $selection->price_paid;
        $selection->delete();
        $fantasyTeam->budget_remaining = round((float) $fantasyTeam->budget_remaining + $refund, 2);
        $fantasyTeam->save();

        $request->session()->put(
            'fantasy.selected_player_ids',
            FantasySelection::where('fantasy_team_id', $fantasyTeam->id)->pluck('player_id')->all()
        );

        return back()->with('success', 'Joueur retire de ton equipe.');
    }
}
