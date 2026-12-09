<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

final class AuthService
{
    public function sendCode(string $contact): void
    {
        $code = random_int(0, 9999);
        $code = str_pad((string) $code, 4, '0', STR_PAD_LEFT);

        $cacheKey = 'auth_code:' . $contact;

        $expiresAt = now()->addMinutes(5);

        Cache::put($cacheKey, [
            'code' => $code,
            'attempts' => 0,
            'expires_at' => $expiresAt->timestamp,
        ], $expiresAt);

        Log::info('code generate', [
            'contact' => $contact,
            'code' => $code,
        ]);
    }

    public function verifyCode(string $contact, string $code): User
    {
        $cacheKey = 'auth_code:' . $contact;

        $info = Cache::get($cacheKey);

        if ($info === null) {
            $this->throwInvalidCode();
        }

        if ($info['code'] !== $code) {
            $info['attempts']++;

            if ($info['attempts'] >= 5) {
                Cache::forget($cacheKey);
                $this->throwInvalidCode();
            }

            $secondsCache = $info['expires_at'] - now()->timestamp;

            if ($secondsCache <= 0) {
                Cache::forget($cacheKey);
                $this->throwInvalidCode();
            }

            Cache::put($cacheKey, $info, $secondsCache);
            $this->throwInvalidCode();
        }

        $columnContact = filter_var($contact, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone_number';

        $user = User::query()->firstOrCreate([
            $columnContact => $contact,
        ]);

        Cache::forget($cacheKey);

        return $user;
    }

    public function logout(User $user): void 
    {
        $user->currentAccessToken()->delete();
    }

    private function throwInvalidCode(): never
    {
        throw ValidationException::withMessages([
            'code' => ['Неверный или просроченный код'],
        ]);
    }
}
