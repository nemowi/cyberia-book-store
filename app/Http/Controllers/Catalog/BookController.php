<?php

namespace App\Http\Controllers\Catalog;

use App\Http\Controllers\Controller;
use App\Http\Resources\Catalog\BookResource;
use App\Repositories\Catalog\BookRepository;
use App\Http\Requests\Catalog\GetBooksRequest;
use Illuminate\Support\Facades\Auth;

class BookController extends Controller
{
    public function index(BookRepository $bookRepository, GetBooksRequest $getBooksRequest)
    {
        $user = Auth::guard('sanctum')->user();

        $sort = $getBooksRequest->validated('sort');
        $filters = $getBooksRequest->validated();
        unset($filters['sort']);

        $books = $bookRepository->getAll($sort, $filters, $user?->id);

        return BookResource::collection($books);
    }

    public function show(int $book, BookRepository $bookRepository)
    {
        $user = Auth::guard('sanctum')->user();
        $bookInfo = $bookRepository->getBook($book, $user?->id);

        return BookResource::make($bookInfo);
    }
}
