<?php

namespace App\Http\Controllers;

use App\Http\Requests\VotePlayerRequest;
use App\Services\VoteService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VoteController extends Controller
{
    public function __construct(private readonly VoteService $voteService)
    {
    }

    public function store(VotePlayerRequest $request, Request $httpRequest): JsonResponse
    {
        $vote = $this->voteService->votePlayer(
            $request->validated(),
            $httpRequest->user()->id
        );

        return response()->json([
            'message' => 'Vote submitted successfully.',
            'vote' => $vote,
        ], 201);
    }
}
