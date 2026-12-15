<?php
namespace App\Repositories\Catalog;

use App\Models\Book;
use Illuminate\Database\Eloquent\Collection;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final readonly class BookRepository 
{
    public function getAll(): LengthAwarePaginator
    {
        return Book::query()
            ->paginate(15);
    }
}