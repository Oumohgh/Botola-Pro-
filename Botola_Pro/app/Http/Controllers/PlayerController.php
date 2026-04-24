<?php

namespace App\Http\Controllers;

use App\Http\Requests\ListPlayersRequest;
use App\Services\PlayerService;
use Illuminate\Http\JsonResponse;

class PlayerController extends Controller
{
    public function __construct(private readonly PlayerService $playerService)
    {
    }

    public function index(ListPlayersRequest $request): JsonResponse
    {
        return response()->json($this->playerService->getPlayers());
    }
}
