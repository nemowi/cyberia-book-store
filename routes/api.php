<?php

use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/v1/auth/send-code', [AuthController::class, 'store']);

Route::post('/v1/auth/verify-code', [AuthController::class, 'show']);
