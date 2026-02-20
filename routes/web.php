<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TeamController;

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/', [TeamController::class, 'index'])->name('teams.index');
// Route::post('/generate-teams', [TeamController::class, 'generateTeams'])->name('teams.generate');

Route::get('/', function () {
    return view('teams-livewire');
});