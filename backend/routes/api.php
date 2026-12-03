<?php

use App\Http\Controllers\ChampionshipController;
use App\Http\Controllers\TeamController;
use Illuminate\Support\Facades\Route;

Route::get('championships', [ChampionshipController::class, 'index']);
Route::get('championships/{id}/fixtures', [ChampionshipController::class, 'fixtures'])->wherenumber('id');
Route::get('championships/{id}/results', [ChampionshipController::class, 'results'])->wherenumber('id');

Route::get('teams/search', [TeamController::class, 'search']);
Route::get('teams/{id}/fixtures', [TeamController::class, 'fixtures'])->wherenumber('id');
Route::get('teams/{id}/results', [TeamController::class, 'results'])->wherenumber('id');