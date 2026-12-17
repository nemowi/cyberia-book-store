<?php

namespace App\Http\Controllers\Catalog;

use App\Http\Controllers\Controller;
use App\Http\Resources\Catalog\BookResource;
use App\Repositories\Catalog\BookRepository;
use App\Http\Requests\Catalog\GetBooksRequest;

class BookController extends Controller
{
    public function index(BookRepository $bookRepository, GetBooksRequest $getBooksRequest)
    {
        $sort = $getBooksRequest->validated('sort');
        $filters = $getBooksRequest->validated();
        unset($filters['sort']);

        $books = $bookRepository->getAll($sort, $filters);

        return BookResource::collection($books);
    }

    public function show(int $book, BookRepository $bookRepository)
    {
        $bookInfo = $bookRepository->getBook($book);

        return BookResource::make($bookInfo);
    }
}
