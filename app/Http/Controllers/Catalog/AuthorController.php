<?php

namespace App\Http\Controllers\Catalog;

use App\Http\Controllers\Controller;
use App\Repositories\Catalog\AuthorRepository;
use App\Http\Resources\Catalog\AuthorResource;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    public function index(AuthorRepository $authorRepository)
    {
        $authors = $authorRepository->getAll();
        return AuthorResource::collection($authors);
    }

    public function show(int $author, AuthorRepository $authorRepository)
    {
        $authorInfo = $authorRepository->getAuthor($author);
        return AuthorResource::make($authorInfo);
    }
}
