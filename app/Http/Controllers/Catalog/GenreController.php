<?php

namespace App\Http\Controllers\Catalog;

use App\Http\Controllers\Controller;
use App\Http\Resources\Catalog\GenreResource;
use App\Repositories\Catalog\GenreRepository;

class GenreController extends Controller
{
    public function index(GenreRepository $genreRepository)
    {
        $genres = $genreRepository->getAll();

        return GenreResource::collection($genres);
    }
}
