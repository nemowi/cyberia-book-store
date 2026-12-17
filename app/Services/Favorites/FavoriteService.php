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

    public function delFavorite(Book $book, User $user)
    {
        $user->favoriteBooks()->detach([$book->id]);
    }

    public function getFavorites(User $user)
    {
        return $user->favoriteBooks()
            ->withExists(['favorited as is_favorite' => fn ($query) => $query->where('users.id', $user->id)])
            ->orderByPivot('created_at', 'desc')
            ->paginate(15);
    }

    public function clearFavorites(User $user)
    {
        $user->favoriteBooks()->detach();
    }
}

