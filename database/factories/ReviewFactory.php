<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\books;
use App\Models\reviews;
/**
 * @extends Factory<Model>
 */
class ReviewFactory extends Factory
{protected $model = reviews::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'book_id' => books::factory(),
            'reviewer_name' => $this->faker->name(),
            'rating' => $this->faker->numberBetween(1, 5),
            'comment' => $this->faker->paragraph()
        ];
    }
}
