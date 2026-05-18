<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ShowControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function catalog_index_renders_with_shows_from_api(): void
    {
        Http::fake([
            'api.tvmaze.com/shows*' => Http::response([
                ['id' => 1, 'name' => 'Stranger Things', 'rating' => ['average' => 8.7], 'genres' => ['Drama']],
            ], 200),
        ]);

        $this->get('/catalogo')
            ->assertOk()
            ->assertSee('Catálogo')
            ->assertSee('Stranger Things');
    }

    /** @test */
    public function search_returns_results_for_query(): void
    {
        Http::fake([
            'api.tvmaze.com/search/shows*' => Http::response([
                ['score' => 1, 'show' => ['id' => 1, 'name' => 'Lost', 'rating' => ['average' => 8]]],
            ], 200),
        ]);

        $this->get('/buscar?q=lost')
            ->assertOk()
            ->assertSee('Lost');
    }

    /** @test */
    public function search_without_query_shows_prompt(): void
    {
        $this->get('/buscar')
            ->assertOk()
            ->assertSee('Escribe algo en el buscador');
    }

    /** @test */
    public function show_detail_renders_show_info(): void
    {
        Http::fake([
            'api.tvmaze.com/shows/42*' => Http::response([
                'id'      => 42,
                'name'    => 'The Office',
                'rating'  => ['average' => 8.8],
                'genres'  => ['Comedy'],
                'summary' => '<p>Hilarious documentary.</p>',
            ], 200),
        ]);

        $this->get('/serie/42')
            ->assertOk()
            ->assertSee('The Office')
            ->assertSee('Comedy');
    }

    /** @test */
    public function show_detail_returns_404_when_not_found(): void
    {
        Http::fake([
            'api.tvmaze.com/shows/*' => Http::response(null, 404),
        ]);

        $this->get('/serie/99999')->assertNotFound();
    }
}
