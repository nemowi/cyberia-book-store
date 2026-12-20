<?php

namespace Database\Factories;

use App\Models\Author;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Author>
 */
class AuthorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'middle_name' => fake()->boolean(70) ? fake()->middleName() : null,
            'date_of_birth' => fake()->dateTimeBetween('-90 years', '-20 years'),
            'biography' => fake()->realText(500),
        ];
    }

    public function configure(): static 
    {
        return $this->afterCreating(function(Author $author) {
            $images = [database_path('seeders/images/author-1.png'), database_path('seeders/images/author-2.png')];
            $author->addMedia(fake()->randomElement($images))
                ->preservingOriginal()
                ->toMediaCollection('avatar');
        }); 
    }
}
