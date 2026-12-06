<?php

namespace Database\Factories;

use App\Models\Genre;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Genre>
 */
class GenreFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->randomElement([
            'Фантастика',
            'Детектив',
            'Триллер',
            'Фэнтези',
            'Романтика',
            'Драма',
            'Ужасы',
            'Приключения',
            'Классика',
            'Наука',
        ]);

        return [
            'name' => $name,
            'slug' => Str::slug($name),
        ];
    }
}
