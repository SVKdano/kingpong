<?php

use App\Http\Controllers\LeagueController;
use App\Models\CUser;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PlayerController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/user-name', function () {
    $user = CUser::where('id', '001')->first();
    return view('user-name', ['name' => $user->name]);
});

Route::get('/players', [PlayerController::class, 'index'])->name('players.index');
Route::get('/league/{league}', [LeagueController::class, 'index'])->name('league.index');
Route::fallback(function () {
    return response()->view('errors.error', [], 404);
});

