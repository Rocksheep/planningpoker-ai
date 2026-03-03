<?php

use App\Http\Controllers\PokerSessionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PokerSessionController::class, 'create'])->name('home');
Route::post('/sessions', [PokerSessionController::class, 'store'])->name('sessions.store');
Route::post('/join', [PokerSessionController::class, 'findByCode'])->name('sessions.join.find');
Route::get('/sessions/{pokerSession}', [PokerSessionController::class, 'show'])->name('sessions.show');
Route::get('/sessions/{pokerSession}/join', [PokerSessionController::class, 'createGuestJoin'])->name('sessions.join.create');
Route::post('/sessions/{pokerSession}/join', [PokerSessionController::class, 'storeGuestJoin'])->name('sessions.join.store');
Route::post('/sessions/{pokerSession}/join/continue', [PokerSessionController::class, 'continueGuestJoin'])->name('sessions.join.continue');
