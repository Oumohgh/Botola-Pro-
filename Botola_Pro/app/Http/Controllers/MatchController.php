<?php

namespace App\Http\Controllers;

use App\Models\MatchModel;
use Illuminate\Http\JsonResponse;

class MatchController extends Controller
{
    public function index(): JsonResponse
    {
        $matches = MatchModel::query()
            ->latest()
            ->get(['id', 'team_home', 'team_away', 'score', 'status']);

        return response()->json($matches);
    }
}
