<?php

namespace App\Http\Controllers\Favorites;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Resources\MessageResource;
use App\Services\Favorites\FavoriteService;

class FavoriteCollectionController extends Controller
{
    public function destroy(Request $request, FavoriteService $favoriteService): MessageResource
    {
        $user = $request->user();
        $favoriteService->clearFavorites($user);

        return MessageResource::make([
            'message' => 'Список избранного очищен'
        ]);
    }
}
