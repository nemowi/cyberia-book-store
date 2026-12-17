<?php

namespace App\Repositories\Catalog;

use App\Models\Book;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final readonly class BookRepository
{
    public function getAll(?string $sort, array $filters): LengthAwarePaginator
    {
        return Book::query()
            ->sortBy($sort)
            ->when(isset($filters['author_id']), fn ($query) => $query->ofAuthor($filters['author_id']))
            ->when(isset($filters['genre_id']), fn ($query) => $query->ofGenre($filters['genre_id']))
            ->when(isset($filters['year_from']), fn ($query) => $query->ofYearFrom($filters['year_from']))
            ->when(isset($filters['year_to']), fn ($query) => $query->ofYearTo($filters['year_to']))
            ->when(isset($filters['price_from']), fn ($query) => $query->ofPriceFrom($filters['price_from']))
            ->when(isset($filters['price_to']), fn ($query) => $query->ofPriceTo($filters['price_to']))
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
