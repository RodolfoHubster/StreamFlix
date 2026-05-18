<?php

namespace Tests\Unit;

use App\Models\Favorite;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FavoriteModelTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function favorite_belongs_to_a_user(): void
    {
        $user = User::factory()->create();
        $fav  = Favorite::factory()->for($user)->create();

        $this->assertInstanceOf(User::class, $fav->user);
        $this->assertEquals($user->id, $fav->user->id);
    }

    /** @test */
    public function user_has_many_favorites(): void
    {
        $user = User::factory()->create();
        Favorite::factory()->count(3)->for($user)->create();

        $this->assertCount(3, $user->favorites);
    }

    /** @test */
    public function has_favorite_returns_true_when_show_is_saved(): void
    {
        $user = User::factory()->create();
        Favorite::factory()->for($user)->create(['show_id' => 555]);

        $this->assertTrue($user->hasFavorite(555));
        $this->assertFalse($user->hasFavorite(999));
    }

    /** @test */
    public function show_rating_is_cast_to_float(): void
    {
        $user = User::factory()->create();
        $fav  = Favorite::factory()->for($user)->create(['show_rating' => 8.7]);

        $this->assertIsFloat($fav->show_rating);
        $this->assertEquals(8.7, $fav->show_rating);
    }
}
