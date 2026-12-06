<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Genre;
use App\Models\User;
use App\Models\Book;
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
    User::factory(10)->create();

    $authors = Author::factory(20)->create();
    $genres = Genre::factory(10)->create();

    Book::factory(100)
        ->recycle($authors)
        ->create();
}
}
