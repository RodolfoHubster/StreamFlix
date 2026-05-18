<?php

namespace Database\Factories;

use App\Models\Favorite;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Favorite>
 */
class FavoriteFactory extends Factory
{
    protected $model = Favorite::class;

    public function definition(): array
    {
        return [
            'user_id'      => User::factory(),
            'show_id'      => $this->faker->unique()->numberBetween(1, 99999),
            'show_name'    => $this->faker->sentence(3),
            'show_image'   => $this->faker->imageUrl(210, 295),
            'show_rating'  => $this->faker->randomFloat(1, 1, 10),
            'show_summary' => $this->faker->paragraph(),
        ];
    }
}
