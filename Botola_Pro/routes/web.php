<?php
use App\Http\Controllers\Auth\RegisteredUserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/Auth',function(){
    });
Route::get('/register',[RegisteredUserController::class,'create'])->name('register');
Route::post('/register',[RegisteredUserController::class,'store'])->name('register');


Route::get('/register',[RegisteredUserController::class,'create'])->name('register');
Route::post('/register',[RegisteredUserController::class,'store'])->name('register');








Route::get('/home',function(){
    return view('home');
});
Route::get('/register',[RegisteredUserController::class,'create'])->name('register');
Route::post('/register',[RegisteredUserController::class,'store'])->name('register');
