<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Services\RajaApiService;
use Illuminate\Http\JsonResponse;

class TeamController extends Controller
{
    public function index()
    {
        $teams = Team::with('club')
            ->join('clubs', 'teams.club_id', '=', 'clubs.id')
            ->orderBy('clubs.position')
            ->select('teams.*')
            ->get();

        return view('pages.standings', compact('teams'));
    }

    public function standings(): JsonResponse
    {
        $teams = Team::with('club')
            ->join('clubs', 'teams.club_id', '=', 'clubs.id')
            ->orderBy('clubs.position')
            ->select('teams.*')
            ->get();

        return response()->json(['data' => $teams]);
    }

    public function rajaPlayers(RajaApiService $api): JsonResponse
    {
        return response()->json(['data' => $api->getPlayers()]);
    }
}
