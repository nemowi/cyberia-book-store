<?php

namespace App\Http\Controllers\Catalog;

use App\Http\Controllers\Controller;
use App\Repositories\Catalog\BookRepository;
use App\Http\Resources\Catalog\BookResource;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(BookRepository $bookRepository)
    {
        $books = $bookRepository->getAll();
        return BookResource::collection($books);
    }
}
