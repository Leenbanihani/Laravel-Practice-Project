<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\authors;

/**
 * @extends Factory<Model>
 */
class AuthorFactory extends Factory
{protected $model = authors::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            
          'name' => $this->faker->name(),
          'country' => $this->faker->country(),
          'bio' => $this->faker->text()
        ];
    }
}
