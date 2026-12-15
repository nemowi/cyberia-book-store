<?php
namespace App\Repositories\Catalog;

use App\Models\Author;
use Illuminate\Database\Eloquent\Collection;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final readonly class AuthorRepository
{
    public function getAll(): LengthAwarePaginator
    {
        return Author::query()
            ->withCount('books')
            ->withMax('books', 'year')
            ->paginate(15);
    }

    public function getAuthor(int $author): Author
    {
        return Author::query()
            ->with('books')
            ->where('id', $author)
            ->firstOrFail();
    }
}