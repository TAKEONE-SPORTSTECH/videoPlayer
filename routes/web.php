<?php

use App\Http\Controllers\VideoController;
use Illuminate\Support\Facades\Route;

// Home: redirect to the first match for demo
Route::get('/', function () {
    $first = \App\Models\TaekwondoMatch::first();
    if ($first) return redirect()->route('matches.show', $first);
    return view('welcome');
});

// Match video page
Route::get('/matches/{match}', [VideoController::class, 'show'])->name('matches.show');

// Store actions (POST)
Route::post('/matches/{match}/comments',    [VideoController::class, 'storeComment'])->name('matches.comments.store');
Route::post('/matches/{match}/events',      [VideoController::class, 'storeEvent'])->name('matches.events.store');
Route::post('/matches/{match}/coach-notes', [VideoController::class, 'storeCoachNote'])->name('matches.coach-notes.store');

// Like / Dislike (POST → JSON)
Route::post('/matches/{match}/like',    [VideoController::class, 'like'])->name('matches.like');
Route::post('/matches/{match}/dislike', [VideoController::class, 'dislike'])->name('matches.dislike');
