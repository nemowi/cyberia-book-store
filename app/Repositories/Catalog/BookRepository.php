<?php

namespace App\Repositories\Catalog;

use App\Models\Book;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final readonly class BookRepository
{
    public function getAll(?string $sort, array $filters, ?int $id): LengthAwarePaginator
    {
        return Book::query()
            ->sortBy($sort)
            ->when($id !== null, fn ($query) => $query->withExists(['favorited as is_favorite' => fn ($query) => $query->where('users.id', $id)]))
            ->when(isset($filters['author_id']), fn ($query) => $query->ofAuthor($filters['author_id']))
            ->when(isset($filters['genre_id']), fn ($query) => $query->ofGenre($filters['genre_id']))
            ->when(isset($filters['year_from']), fn ($query) => $query->ofYearFrom($filters['year_from']))
            ->when(isset($filters['year_to']), fn ($query) => $query->ofYearTo($filters['year_to']))
            ->when(isset($filters['price_from']), fn ($query) => $query->ofPriceFrom($filters['price_from']))
            ->when(isset($filters['price_to']), fn ($query) => $query->ofPriceTo($filters['price_to']))
            ->paginate(15);
    }

    public function getBook(int $book, ?int $id): Book
    {
        return Book::query()
            ->when($id !== null, fn ($query) => $query->withExists(['favorited as is_favorite' => fn ($query) => $query->where('users.id', $id)]))
            ->with('author', 'genres')
            ->where('id', $book)
            ->firstOrFail();
    }
}
