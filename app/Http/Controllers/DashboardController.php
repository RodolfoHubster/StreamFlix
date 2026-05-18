<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Estadísticas del usuario
        $totalFavorites = $user->favorites()->count();
        $recentList     = $user->favorites()->latest()->take(4)->get();

        // Géneros más frecuentes — derivados de los favoritos.
        // Como no guardamos géneros, lo aproximamos con los datos visibles.
        // En un sistema real persistiríamos esto. Aquí mostramos un placeholder.
        $favoriteGenres = ['Drama', 'Sci-Fi', 'Thriller'];

        // Búsquedas recientes (guardadas en sesión)
        $recentSearches = collect(session('recent_searches', []))->take(4);

        return view('dashboard.index', compact(
            'user',
            'totalFavorites',
            'recentList',
            'favoriteGenres',
            'recentSearches',
        ));
    }
}
