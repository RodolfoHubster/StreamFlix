<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Services\TVMazeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function __construct(protected TVMazeService $tvmaze) {}

    /**
     * Lista de favoritos del usuario autenticado.
     */
    public function index()
    {
        $favorites = Auth::user()
            ->favorites()
            ->latest()
            ->paginate(12);

        return view('favorites.index', compact('favorites'));
    }

    /**
     * Guardar una serie como favorita.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'show_id' => ['required', 'integer'],
        ]);

        $show = $this->tvmaze->getShow((int) $data['show_id']);

        abort_if(!$show, 404, 'Serie no encontrada en TVMaze.');

        Favorite::firstOrCreate(
            [
                'user_id' => Auth::id(),
                'show_id' => $show['id'],
            ],
            [
                'show_name'    => $show['name'] ?? 'Sin título',
                'show_image'   => $show['image']['medium'] ?? null,
                'show_rating'  => $show['rating']['average'] ?? null,
                'show_summary' => $show['summary'] ?? null,
            ]
        );

        return back()->with('status', '⭐ Añadida a favoritos.');
    }

    /**
     * Eliminar una serie de favoritos.
     */
    public function destroy(Favorite $favorite)
    {
        abort_if($favorite->user_id !== Auth::id(), 403);

        $favorite->delete();

        return back()->with('status', 'Eliminada de favoritos.');
    }
}
