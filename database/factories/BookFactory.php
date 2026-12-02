<?php

namespace Database\Factories;
use Illuminate\Database\Eloquent\Model;
use App\Models\authors;
use App\Models\books;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Model>
 */
class BookFactory extends Factory
{protected $model = books::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
          'author_id' => authors::factory(),
           'title' => $this->faker->sentence(),
           'slug' => Str::slug($this->faker->sentence()),
            'description' => $this->faker->paragraph(),
             'pages' => $this->faker->numberBetween(100, 1000),
           'price' => $this->faker->randomFloat(2, 5, 100),
           'published_year' => $this->faker->year(),  
           'is_available' => $this->faker->boolean()
              
        ];
    }
}
