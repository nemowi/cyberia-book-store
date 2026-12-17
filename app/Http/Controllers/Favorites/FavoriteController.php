<?php

namespace App\Http\Controllers\Favorites;

use App\Http\Controllers\Controller;
use App\Services\Favorites\FavoriteService;
use App\Models\Book;
use Illuminate\Http\Request;
use App\Http\Resources\MessageResource;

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

}
