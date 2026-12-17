<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Catalog\AuthorController;
use App\Http\Controllers\Catalog\BookController;
use App\Http\Controllers\Catalog\GenreController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Favorites\FavoriteController;
use App\Http\Controllers\Favorites\FavoriteCollectionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/v1/auth/send-code', [AuthController::class, 'store']);

Route::post('/v1/auth/verify-code', [AuthController::class, 'show']);

Route::delete('/v1/auth/logout', [AuthController::class, 'destroy'])
    ->middleware('auth:sanctum');

Route::get('/v1/profile', [ProfileController::class, 'show'])
    ->middleware('auth:sanctum');

Route::put('v1/profile', [ProfileController::class, 'update'])
    ->middleware('auth:sanctum');

Route::get('/v1/genres', [GenreController::class, 'index']);

Route::get('/v1/authors', [AuthorController::class, 'index']);

Route::get('/v1/authors/{author}', [AuthorController::class, 'show']);

Route::get('/v1/books', [BookController::class, 'index']);

Route::get('/v1/books/{book}', [BookController::class, 'show']);

Route::post('/v1/favorites/{book}', [FavoriteController::class, 'store'])
    ->middleware('auth:sanctum');

Route::delete('/v1/favorites/{book}', [FavoriteController::class, 'destroy'])
    ->middleware('auth:sanctum');

Route::get('/v1/favorites', [FavoriteController::class, 'index'])
    ->middleware('auth:sanctum');

Route::delete('/v1/favorites', [FavoriteCollectionController::class, 'destroy'])
    ->middleware('auth:sanctum');