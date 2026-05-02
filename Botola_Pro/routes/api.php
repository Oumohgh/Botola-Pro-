<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MatchController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VoteController;
use Illuminate\Support\Facades\Route;

Route::get('/standings', [TeamController::class, 'standings']);
Route::get('/fantasy/raja-players', [TeamController::class, 'rajaPlayers']);

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    Route::get('/users/me', [UserController::class, 'profile']);
    Route::put('/users/me', [UserController::class, 'updateProfile']);

    Route::get('/matches', [MatchController::class, 'index']);
    Route::get('/matches/{id}', [MatchController::class, 'show']);

    Route::post('/teams', [TeamController::class, 'store']);
    Route::post('/teams/{teamId}/transfers', [TeamController::class, 'transfer']);

    Route::get('/players', [PlayerController::class, 'index']);

    Route::get('/products', [ProductController::class, 'index']);
    Route::post('/orders', [OrderController::class, 'store']);

    Route::post('/votes', [VoteController::class, 'store']);
});
