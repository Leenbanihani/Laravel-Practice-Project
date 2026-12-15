<?php

namespace Database\Seeders;

use App\Models\genres;
use Illuminate\Support\Str;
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
        foreach (['Fiction', 'History', 'Science', 'Self-Help', 'Children', 'Technology'] as $name) {
            genres::updateOrCreate(['name' => $name], ['slug' => Str::slug($name)]);
        }
    }
}
