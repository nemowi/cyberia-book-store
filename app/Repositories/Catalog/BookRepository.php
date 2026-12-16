<?php

namespace App\Repositories\Catalog;

use App\Models\Book;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final readonly class BookRepository
{
    public function getAll(?string $sort): LengthAwarePaginator
    {

        return Book::query()
            ->sortBy($sort)
            ->paginate(15);
    }

    public function getBook(int $book): Book
    {
        return Book::query()
            ->with('author', 'genres')
            ->where('id', $book)
            ->firstOrFail();
    }
}
