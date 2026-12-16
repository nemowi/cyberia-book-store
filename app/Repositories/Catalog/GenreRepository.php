<?php

namespace App\Repositories\Catalog;

use App\Models\Genre;
use Illuminate\Database\Eloquent\Collection;

final readonly class GenreRepository
{
    public function getAll(): Collection
    {
        return Genre::query()
            ->withCount('books')
            ->get();
    }
}
