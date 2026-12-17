<?php

namespace App\Http\Controllers\Favorites;

use App\Http\Controllers\Controller;
use App\Services\Favorites\FavoriteService;
use App\Models\Book;
use Illuminate\Http\Request;
use App\Http\Resources\MessageResource;
use App\Http\Resources\Catalog\BookResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class FavoriteController extends Controller
{
    public function store(Book $book, Request $request, FavoriteService $favoriteService): MessageResource
    {
        $user = $request->user();
        $favoriteService->addFavorite($book, $user);

        return MessageResource::make([
            'message' => 'Книга добавлена в избранное'
        ]);
    }

    public function destroy(Book $book, Request $request, FavoriteService $favoriteService): MessageResource
    {
        $user = $request->user();
        $favoriteService->delFavorite($book, $user);

        return MessageResource::make([
            'message' => 'Книга удалена из избранного'
        ]);
    }

    public function index(Request $request, FavoriteService $favoriteService): AnonymousResourceCollection 
    {
        $user = $request->user();
        $favoriteList = $favoriteService->getFavorites($user);

        return BookResource::collection($favoriteList);
    }

}
