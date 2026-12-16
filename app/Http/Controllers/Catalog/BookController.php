<?php

namespace App\Http\Controllers\Catalog;

use App\Http\Controllers\Controller;
use App\Http\Resources\Catalog\BookResource;
use App\Repositories\Catalog\BookRepository;

class BookController extends Controller
{
    public function index(BookRepository $bookRepository)
    {
        $books = $bookRepository->getAll();

        return BookResource::collection($books);
    }

    public function show(int $book, BookRepository $bookRepository)
    {
        $bookInfo = $bookRepository->getBook($book);

        return BookResource::make($bookInfo);
    }
}
