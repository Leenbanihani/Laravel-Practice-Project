<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\reviews;
use App\Models\books;
use App\Models\authors;
use App\Models\genres;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

       /* User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);*/
        $this->call([
            GenreSeeder::class,
        ]);
          $genres = genres::factory(5)->create();
        
          for ($i = 0; $i < 8; $i++) {
            authors::factory()
                ->has(
                    books::factory()
                        ->count(rand(3, 6))                       // 3 to 6 books per author
                        ->afterCreating(function (books $book) use ($genres) {
                            // 1 to 3 random genres
                            $book->genres()->attach(
                                $genres->random(rand(1, 3))->pluck('id')
                            );

                            // 0 to 5 reviews
                            reviews::factory()
                                ->count(rand(0, 5))
                                ->for($book)
                                ->create();
                        }),
                    'books'                                        // relationship name on Author
                )
                ->create();
        }
    }
}       