<?php

namespace App\Services;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

final class AuthService
{
    public function sendCode(string $contact): void
    {
        $code = random_int(0, 9999);
        $code = str_pad((string) $code, 4, '0', STR_PAD_LEFT);

        $cacheKey = 'auth_code:' . $contact;

        Cache::put($cacheKey, ['code' => $code, 'attempts' => 0], now()->addMinutes(5));

        Log::info('code generate', [
            'contact' => $contact,
            'code' => $code
        ]);
    }
}