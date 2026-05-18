<?php

namespace Tests\Feature;

use App\Models\Favorite;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class FavoriteTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function guest_cannot_view_favorites(): void
    {
        $this->get('/mi-lista')->assertRedirect(route('login'));
    }

    /** @test */
    public function authenticated_user_sees_empty_state(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/mi-lista')
            ->assertOk()
            ->assertSee('Aún no tienes favoritos');
    }

    /** @test */
    public function authenticated_user_can_add_a_favorite(): void
    {
        Http::fake([
            'api.tvmaze.com/shows/1*' => Http::response([
                'id'      => 1,
                'name'    => 'Breaking Bad',
                'image'   => ['medium' => 'https://example.com/img.jpg'],
                'rating'  => ['average' => 9.5],
                'summary' => '<p>Great show</p>',
            ], 200),
        ]);

        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/mi-lista', ['show_id' => 1])
            ->assertRedirect();

        $this->assertDatabaseHas('favorites', [
            'user_id'   => $user->id,
            'show_id'   => 1,
            'show_name' => 'Breaking Bad',
        ]);
    }

    /** @test */
    public function adding_duplicate_favorite_does_not_create_two_rows(): void
    {
        Http::fake([
            'api.tvmaze.com/shows/1*' => Http::response([
                'id' => 1, 'name' => 'X', 'rating' => ['average' => 8],
            ], 200),
        ]);

        $user = User::factory()->create();

        $this->actingAs($user)->post('/mi-lista', ['show_id' => 1]);
        $this->actingAs($user)->post('/mi-lista', ['show_id' => 1]);

        $this->assertEquals(1, Favorite::where('user_id', $user->id)->count());
    }

    /** @test */
    public function user_can_delete_own_favorite(): void
    {
        $user = User::factory()->create();
        $fav  = Favorite::factory()->for($user)->create();

        $this->actingAs($user)
            ->delete("/mi-lista/{$fav->id}")
            ->assertRedirect();

        $this->assertDatabaseMissing('favorites', ['id' => $fav->id]);
    }

    /** @test */
    public function user_cannot_delete_another_users_favorite(): void
    {
        $owner    = User::factory()->create();
        $attacker = User::factory()->create();
        $fav      = Favorite::factory()->for($owner)->create();

        $this->actingAs($attacker)
            ->delete("/mi-lista/{$fav->id}")
            ->assertForbidden();

        $this->assertDatabaseHas('favorites', ['id' => $fav->id]);
    }

    /** @test */
    public function favorites_index_lists_only_users_own_favorites(): void
    {
        $user  = User::factory()->create();
        $other = User::factory()->create();

        Favorite::factory()->for($user)->create(['show_name' => 'Mía']);
        Favorite::factory()->for($other)->create(['show_name' => 'Ajena']);

        $this->actingAs($user)
            ->get('/mi-lista')
            ->assertOk()
            ->assertSee('Mía')
            ->assertDontSee('Ajena');
    }
}
