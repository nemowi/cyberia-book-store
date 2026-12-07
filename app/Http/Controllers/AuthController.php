<?php

namespace App\Http\Controllers;

use App\Http\Requests\SendCodeRequest;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{
   public function store(SendCodeRequest $request, AuthService $authService): JsonResponse
   {
        $authService->sendCode($request->validated()['contact']);

        return response()->json([
            'message' => 'Код отправлен',
        ]);
   }
}
