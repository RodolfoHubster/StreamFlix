<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class TVMazeService
{
    protected string $baseUrl = 'https://api.tvmaze.com';

    /** TTL del caché en segundos (1 hora). */
    protected int $ttl = 3600;

    /**
     * Buscar series por nombre.
     *
     * @return array<int, array<string, mixed>>
     */
    public function search(string $query): array
    {
        $query = trim($query);
        if ($query === '') {
            return [];
        }

        return Cache::remember("tvmaze:search:" . md5($query), $this->ttl, function () use ($query) {
            $response = Http::timeout(10)->get("{$this->baseUrl}/search/shows", [
                'q' => $query,
            ]);

            if (!$response->successful()) {
                return [];
            }

            return $response->json() ?? [];
        });
    }

    /**
     * Detalle de una serie por ID (con cast y episodios embebidos).
     *
     * @return array<string, mixed>|null
     */
    public function getShow(int $id): ?array
    {
        return Cache::remember("tvmaze:show:{$id}", $this->ttl, function () use ($id) {
            // TVMaze acepta `embed[]=cast&embed[]=episodes`. PHP/Guzzle convierte
            // arrays de forma que no respeta ese formato, así que construimos
            // la query string manualmente.
            $url = "{$this->baseUrl}/shows/{$id}?embed[]=cast&embed[]=episodes";

            $response = Http::timeout(10)->get($url);

            if (!$response->successful()) {
                return null;
            }

            return $response->json();
        });
    }

    /**
     * Catálogo general — series paginadas.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getPopular(int $page = 1): array
    {
        $page = max(1, $page);

        return Cache::remember("tvmaze:popular:{$page}", $this->ttl, function () use ($page) {
            $response = Http::timeout(10)->get("{$this->baseUrl}/shows", [
                'page' => $page,
            ]);

            if (!$response->successful()) {
                return [];
            }

            $shows = $response->json() ?? [];

            // Ordenamos por rating descendente para una sensación "Top".
            usort($shows, function ($a, $b) {
                $ra = $a['rating']['average'] ?? 0;
                $rb = $b['rating']['average'] ?? 0;
                return $rb <=> $ra;
            });

            return $shows;
        });
    }

    /**
     * Filtrar series por género (sobre el catálogo cacheado).
     *
     * @return array<int, array<string, mixed>>
     */
    public function getByGenre(string $genre, int $page = 1): array
    {
        $shows = $this->getPopular($page);
        return array_values(array_filter($shows, function ($show) use ($genre) {
            return in_array($genre, $show['genres'] ?? [], true);
        }));
    }

    /**
     * Vacía manualmente las claves de caché de TVMaze (útil en pruebas).
     */
    public function flushCache(): void
    {
        Cache::flush();
    }
}
