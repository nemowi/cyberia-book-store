<?php

namespace App\Services\Favorites;
use App\Models\Book;
use App\Models\User;

final class FavoriteService
{
    public function addFavorite(Book $book, User $user)
    {
        $user->favoriteBooks()->syncWithoutDetaching([$book->id]);
    }
}

