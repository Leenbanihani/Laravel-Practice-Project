<?php

namespace Database\Seeders;

use App\Models\genres;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GenreSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

            genres::create([
            'name' => 'Fiction',
            'slug' => 'fiction ',

            ]);

              genres::create([
            'name' => 'History',
            'slug' => 'history ',

            ]);

              genres::create([
            'name' => 'Science',
            'slug' => 'science ',

            ]);

              genres::create([
            'name' => 'Self-Help',
            'slug' => 'self-help ',

            ]);

              genres::create([
            'name' => 'Children',
            'slug' => 'children ',

            ]);

              genres::create([
            'name' => 'Technology',
            'slug' => 'technology ',

            ]);
    }
}
