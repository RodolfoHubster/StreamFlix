<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class TVMazeService
{
    protected string $baseUrl = 'https://api.tvmaze.com';

    /**
     * Buscar series por nombre
     */
    public function search(string $query): array
    {
        return Cache::remember("search_{$query}", 3600, function () use ($query) {
            $response = Http::get("{$this->baseUrl}/search/shows", [
                'q' => $query
            ]);
            return $response->json() ?? [];
        });
    }

    /**
     * Obtener detalle de una serie por ID
     */
    public function getShow(int $id): ?array
    {
        return Cache::remember("show_{$id}", 3600, function () use ($id) {
            $response = Http::get("{$this->baseUrl}/shows/{$id}", [
                'embed[]' => ['episodes', 'cast']
            ]);
            return $response->json();
        });
    }

    /**
     * Series populares (página principal)
     */
    public function getPopular(int $page = 1): array
    {
        return Cache::remember("popular_page_{$page}", 3600, function () use ($page) {
            $response = Http::get("{$this->baseUrl}/shows", [
                'page' => $page
            ]);
            return $response->json() ?? [];
        });
    }

    /**
     * Series por género
     */
    public function getByGenre(string $genre): array
    {
        // TVMaze no filtra por género directamente; filtramos localmente
        $shows = $this->getPopular();
        return array_filter($shows, function ($show) use ($genre) {
            return in_array($genre, $show['genres'] ?? []);
        });
    }
}