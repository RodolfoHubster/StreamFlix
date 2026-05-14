<?php

namespace App\Http\Controllers;

use App\Services\TVMazeService;
use Illuminate\Http\Request;

class ShowController extends Controller
{
    public function __construct(protected TVMazeService $tvmaze) {}

    /**
     * Página principal — catálogo general
     */
    public function index(Request $request)
    {
        $page  = $request->get('page', 1);
        $shows = $this->tvmaze->getPopular($page);

        return view('shows.index', compact('shows', 'page'));
    }

    /**
     * Búsqueda de series
     */
    public function search(Request $request)
    {
        $query   = $request->get('q', '');
        $results = $query ? $this->tvmaze->search($query) : [];

        return view('shows.search', compact('results', 'query'));
    }

    /**
     * Detalle de una serie
     */
    public function show(int $id)
    {
        $show = $this->tvmaze->getShow($id);

        abort_if(!$show, 404, 'Serie no encontrada');

        return view('shows.show', compact('show'));
    }
}