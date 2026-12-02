<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Model;

use App\Models\genres;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Model>
 */
class genresFactory extends Factory
{protected $model = genres::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
          'name' => $this->faker->word(),
          'slug' => $this->faker->slug(),
        ];
    }
}
