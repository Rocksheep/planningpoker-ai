<?php

use App\Http\Controllers\PokerSessionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PokerSessionController::class, 'create'])->name('home');
Route::post('/sessions', [PokerSessionController::class, 'store'])->name('sessions.store');
Route::get('/sessions/{pokerSession}', [PokerSessionController::class, 'show'])->name('sessions.show');
