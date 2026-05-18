<?php

namespace Tests\Unit;

use App\Services\TVMazeService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TVMazeServiceTest extends TestCase
{
    protected TVMazeService $service;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
        $this->service = new TVMazeService();
    }

    /** @test Http::fake() #1 */
    public function search_returns_array_of_shows_from_api(): void
    {
        Http::fake([
            'api.tvmaze.com/search/shows*' => Http::response([
                ['score' => 0.9, 'show' => ['id' => 1, 'name' => 'Breaking Bad']],
                ['score' => 0.8, 'show' => ['id' => 2, 'name' => 'Better Call Saul']],
            ], 200),
        ]);

        $results = $this->service->search('Breaking');

        $this->assertCount(2, $results);
        $this->assertEquals('Breaking Bad', $results[0]['show']['name']);
        Http::assertSentCount(1);
    }

    /** @test */
    public function search_returns_empty_for_empty_query(): void
    {
        Http::fake();
        $this->assertSame([], $this->service->search(''));
        $this->assertSame([], $this->service->search('   '));
        Http::assertNothingSent();
    }

    /** @test Http::fake() #2 */
    public function get_show_returns_show_detail_with_embeds(): void
    {
        Http::fake([
            'api.tvmaze.com/shows/1*' => Http::response([
                'id'      => 1,
                'name'    => 'Breaking Bad',
                'genres'  => ['Drama', 'Crime'],
                'rating'  => ['average' => 9.5],
                '_embedded' => [
                    'cast'     => [['person' => ['name' => 'Bryan Cranston']]],
                    'episodes' => [['season' => 1, 'number' => 1, 'name' => 'Pilot']],
                ],
            ], 200),
        ]);

        $show = $this->service->getShow(1);

        $this->assertIsArray($show);
        $this->assertEquals(1, $show['id']);
        $this->assertEquals('Breaking Bad', $show['name']);
        $this->assertEquals(9.5, $show['rating']['average']);
        $this->assertNotEmpty($show['_embedded']['cast']);
    }

    /** @test */
    public function get_show_returns_null_when_api_fails(): void
    {
        Http::fake([
            'api.tvmaze.com/shows/9999*' => Http::response(null, 404),
        ]);

        $this->assertNull($this->service->getShow(9999));
    }

    /** @test */
    public function get_popular_returns_shows_sorted_by_rating_desc(): void
    {
        Http::fake([
            'api.tvmaze.com/shows*' => Http::response([
                ['id' => 1, 'name' => 'Low',    'rating' => ['average' => 6.0]],
                ['id' => 2, 'name' => 'High',   'rating' => ['average' => 9.0]],
                ['id' => 3, 'name' => 'Medium', 'rating' => ['average' => 7.5]],
            ], 200),
        ]);

        $shows = $this->service->getPopular();

        $this->assertCount(3, $shows);
        $this->assertEquals('High',   $shows[0]['name']);
        $this->assertEquals('Medium', $shows[1]['name']);
        $this->assertEquals('Low',    $shows[2]['name']);
    }

    /** @test */
    public function search_results_are_cached(): void
    {
        Http::fake([
            'api.tvmaze.com/search/shows*' => Http::response([
                ['show' => ['id' => 1, 'name' => 'Cached Show']],
            ], 200),
        ]);

        $this->service->search('test');
        $this->service->search('test');
        $this->service->search('test');

        // Sólo 1 request real, las demás vienen del cache
        Http::assertSentCount(1);
    }

    /** @test */
    public function get_popular_is_cached_per_page(): void
    {
        Http::fake([
            'api.tvmaze.com/shows*' => Http::response([
                ['id' => 1, 'name' => 'Show', 'rating' => ['average' => 8]],
            ], 200),
        ]);

        $this->service->getPopular(1);
        $this->service->getPopular(1);
        $this->service->getPopular(2); // página distinta = otra request

        Http::assertSentCount(2);
    }

    /** @test */
    public function get_by_genre_filters_results(): void
    {
        Http::fake([
            'api.tvmaze.com/shows*' => Http::response([
                ['id' => 1, 'name' => 'A', 'genres' => ['Drama'],   'rating' => ['average' => 8]],
                ['id' => 2, 'name' => 'B', 'genres' => ['Comedy'],  'rating' => ['average' => 7]],
                ['id' => 3, 'name' => 'C', 'genres' => ['Drama'],   'rating' => ['average' => 9]],
            ], 200),
        ]);

        $drama = $this->service->getByGenre('Drama');

        $this->assertCount(2, $drama);
        foreach ($drama as $s) {
            $this->assertContains('Drama', $s['genres']);
        }
    }

    /** @test */
    public function search_handles_http_error_gracefully(): void
    {
        Http::fake([
            'api.tvmaze.com/*' => Http::response(null, 500),
        ]);

        $this->assertSame([], $this->service->search('whatever'));
    }
}
