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
        if (! User::where('email', 'test@example.com')->exists()) {
            User::factory()->create(['name' => 'Test User', 'email' => 'test@example.com']);
        }

        $this->call(GenreSeeder::class);
        $genres = genres::all();

        if (books::exists()) {
            return;
        }

        authors::factory()->count(8)->create()->each(function (authors $author) use ($genres) {
            $books = books::factory()->count(rand(3, 6))->create(['author_id' => $author->id]);
            foreach ($books as $book) {
                $book->genres()->attach($genres->random(rand(1, 3))->modelKeys());
                reviews::factory()->count(rand(0, 5))->create(['book_id' => $book->id]);
            }
        });
    }
}
