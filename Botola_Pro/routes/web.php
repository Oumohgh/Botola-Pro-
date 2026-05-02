<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\FantasyController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TeamController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/standings', [TeamController::class, 'index'])->name('standings');

Route::get('/boutique', function () {
    return redirect()->away('https://www.clubfootballshirts.com/');
})->name('boutique');

Route::view('/login', 'pages.login')->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store']);
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
Route::post('/register', [RegisteredUserController::class, 'store']);

Route::middleware('auth')->group(function () {
    Route::get('/fantasy', [FantasyController::class, 'index'])->name('fantasy');
    Route::post('/fantasy/select', [FantasyController::class, 'selectPlayer'])->name('fantasy.select');
    Route::post('/fantasy/remove', [FantasyController::class, 'removePlayer'])->name('fantasy.remove');
});
