<?php

namespace App\Http\Controllers;

use App\Services\TVMazeService;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function __construct(protected TVMazeService $tvmaze) {}

    /**
     * Punto de entrada `/`.
     *  - Si hay sesión iniciada → Dashboard
     *  - Si no → Landing pública (welcome)
     */
    public function index()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        // Top 5 series para el hero
        $popular = array_slice($this->tvmaze->getPopular(1), 0, 5);

        $genres = ['Drama', 'Science-Fiction', 'Thriller', 'Comedy', 'Horror', 'Action'];

        return view('welcome', compact('popular', 'genres'));
    }
}
