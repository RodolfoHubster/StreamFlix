<?php

use App\Http\Controllers\ShowController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ShowController::class, 'index'])->name('home');
Route::get('/catalogo', [ShowController::class, 'index'])->name('shows.index');
Route::get('/buscar', [ShowController::class, 'search'])->name('shows.search');
Route::get('/serie/{id}', [ShowController::class, 'show'])->name('shows.show');