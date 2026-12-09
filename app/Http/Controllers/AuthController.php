<?php

namespace App\Http\Controllers;

use App\Http\Requests\SendCodeRequest;
use App\Http\Requests\VerifyCodeRequest;
use App\Http\Resources\Auth\AuthTokenResource;
use App\Http\Resources\MessageResource;
use App\Models\User;
use Illuminate\Http\Request;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{
    public function store(SendCodeRequest $request, AuthService $authService): MessageResource
    {
        $authService->sendCode($request->validated()['contact']);

        return MessageResource::make([
            'message' => 'Код отправлен',
        ]);
    }

    public function show(VerifyCodeRequest $request, AuthService $authService): AuthTokenResource
    {
        $data = $request->validated();
        $user = $authService->verifyCode($data['contact'], $data['code']);
        $token = $user->createToken('auth')->plainTextToken;

        return AuthTokenResource::make([
            'user' => $user,
            'token' => $token,
        ]);
    }

    public function destroy(Request $request, AuthService $authService): MessageResource
    {
        $user = $request->user();
        abort_unless($user instanceof User, 401);

        $authService->logout($user);

        return MessageResource::make([
            'message' => 'Вы вышли из аккаунта',
        ]);
    }
}
