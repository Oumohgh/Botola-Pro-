<?php

namespace App\Http\Controllers;

use App\Http\Requests\ShowMatchRequest;
use App\Services\MatchService;
use Illuminate\Http\JsonResponse;

class MatchController extends Controller
{
    public function __construct(private readonly MatchService $matchService)
    {
    }

    public function index(): JsonResponse
    {
        return response()->json($this->matchService->getMatches());
    }

    public function show(ShowMatchRequest $request, int $id): JsonResponse
    {
        return response()->json($this->matchService->getMatch($id));
    }
}
