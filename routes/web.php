<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ShowController;
use Illuminate\Support\Facades\Route;

// ── Públicas ──
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/catalogo', [ShowController::class, 'index'])->name('shows.index');
Route::get('/buscar',   [ShowController::class, 'search'])->name('shows.search');
Route::get('/serie/{id}', [ShowController::class, 'show'])
    ->whereNumber('id')
    ->name('shows.show');

// ── Autenticación ──
Route::middleware('guest')->group(function () {
    Route::get('/login',  [LoginController::class, 'showForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);

    Route::get('/register',  [RegisterController::class, 'showForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ── Área autenticada ──
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/mi-lista',  [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/mi-lista', [FavoriteController::class, 'store'])->name('favorites.store');
    Route::delete('/mi-lista/{favorite}', [FavoriteController::class, 'destroy'])
        ->name('favorites.destroy');
});
