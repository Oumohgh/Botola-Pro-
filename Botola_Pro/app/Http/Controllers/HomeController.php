<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Services\RajaApiService;

class HomeController extends Controller
{
    private $apiService;

    public function __construct(RajaApiService $apiService)
    {
        $this->apiService = $apiService;
    }

    public function index()
    {
        $matches = $this->apiService->getMatches();

        $topTeams = Team::with('club')
            ->join('clubs', 'teams.club_id', '=', 'clubs.id')
            ->orderBy('clubs.position')
            ->select('teams.*')
            ->take(3)
            ->get();

        return view('pages.home', compact('matches', 'topTeams'));
    }
}
