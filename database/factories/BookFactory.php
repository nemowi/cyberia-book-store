<?php

namespace Database\Factories;

use App\Models\Author;
use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Book>
 */
class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $price = fake()->numberBetween(100, 1000);

        return [
            'author_id' => Author::factory(),
            'title' => fake()->sentence(3),
            'description' => fake()->realText(),
            'year' => fake()->numberBetween(1990, 2026),
            'price' => $price,
            'old_price' => fake()->boolean(30) ? $price + 200 : null,
        ];
    }

    public function configure():static 
    {
        return $this->afterCreating(function(Book $book){
            $images = [database_path('seeders/images/book-1.jpg'), database_path('seeders/images/book-2.jpg')];
            $book->addMedia(fake()->randomElement($images))
                ->preservingOriginal()
                ->toMediaCollection('covers');
        });
    }
}
