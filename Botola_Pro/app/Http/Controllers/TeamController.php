<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateTeamRequest;
use App\Http\Requests\TransferRequest;
use App\Services\TeamService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function __construct(private readonly TeamService $teamService)
    {
    }

    public function store(CreateTeamRequest $request): JsonResponse
    {
        $team = $this->teamService->createTeam(
            $request->validated(),
            $request->user()->id
        );

        return response()->json([
            'message' => 'Team created successfully.',
            'team' => $team,
        ], 201);
    }

    public function transfer(TransferRequest $request, Request $httpRequest, int $teamId): JsonResponse
    {
        $team = $this->teamService->transfer(
            $request->validated(),
            $teamId,
            $httpRequest->user()->id
        );

        return response()->json([
            'message' => 'Transfer completed successfully.',
            'team' => $team,
        ]);
    }
}
