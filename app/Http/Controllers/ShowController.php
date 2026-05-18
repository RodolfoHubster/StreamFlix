<?php

namespace App\Http\Controllers;

use App\Services\TVMazeService;
use Illuminate\Http\Request;

class ShowController extends Controller
{
    public function __construct(protected TVMazeService $tvmaze) {}

    /**
     * Catálogo de series.
     */
    public function index(Request $request)
    {
        $page    = max(1, (int) $request->get('page', 1));
        $genre   = $request->get('genre');
        $network = $request->get('network');
        $status  = $request->get('status');
        $sort    = $request->get('sort', 'rating');

        $shows = $genre
            ? $this->tvmaze->getByGenre($genre, $page)
            : $this->tvmaze->getPopular($page);

        if ($network) {
            $shows = array_values(array_filter($shows, fn($s) => ($s['network']['name'] ?? null) === $network));
        }
        if ($status) {
            $shows = array_values(array_filter($shows, fn($s) => ($s['status'] ?? null) === $status));
        }

        if ($sort === 'name') {
            usort($shows, fn($a, $b) => strcmp($a['name'] ?? '', $b['name'] ?? ''));
        } elseif ($sort === 'newest') {
            usort($shows, fn($a, $b) => strcmp($b['premiered'] ?? '', $a['premiered'] ?? ''));
        }
        // Default 'rating' ya viene ordenado desde el service.

        return view('shows.index', compact('shows', 'page', 'genre', 'network', 'status', 'sort'));
    }

    /**
     * Búsqueda de series.
     */
    public function search(Request $request)
    {
        $query   = trim((string) $request->get('q', ''));
        $results = [];

        if ($query !== '') {
            $results = $this->tvmaze->search($query);

            // Guarda en sesión las búsquedas recientes (máx 10).
            $recent = collect(session('recent_searches', []))
                ->reject(fn($r) => ($r['q'] ?? null) === $query)
                ->prepend(['q' => $query, 'at' => now()->toIso8601String()])
                ->take(10)
                ->values()
                ->all();
            session(['recent_searches' => $recent]);
        }

        // Filtros opcionales del sidebar
        $genres   = (array) $request->get('genres', []);
        $statuses = (array) $request->get('statuses', []);
        $networks = (array) $request->get('networks', []);
        $minRating = (float) $request->get('min_rating', 0);

        if (!empty($genres)) {
            $results = array_values(array_filter($results, function ($r) use ($genres) {
                return count(array_intersect($genres, $r['show']['genres'] ?? [])) > 0;
            }));
        }
        if (!empty($statuses)) {
            $results = array_values(array_filter($results, fn($r) => in_array($r['show']['status'] ?? null, $statuses, true)));
        }
        if (!empty($networks)) {
            $results = array_values(array_filter($results, fn($r) => in_array($r['show']['network']['name'] ?? null, $networks, true)));
        }
        if ($minRating > 0) {
            $results = array_values(array_filter($results, fn($r) => ($r['show']['rating']['average'] ?? 0) >= $minRating));
        }

        return view('shows.search', compact('results', 'query', 'genres', 'statuses', 'networks', 'minRating'));
    }

    /**
     * Detalle de una serie.
     */
    public function show(int $id)
    {
        $show = $this->tvmaze->getShow($id);

        abort_if(!$show, 404, 'Serie no encontrada');

        // Agrupar episodios por temporada.
        $episodes = $show['_embedded']['episodes'] ?? [];
        $seasons  = [];
        foreach ($episodes as $ep) {
            $seasons[$ep['season']][] = $ep;
        }
        ksort($seasons);

        return view('shows.show', compact('show', 'seasons'));
    }
}
