<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

final class ProfileService
{
    public function updateProfile(User $user, array $data): User
    {
        $user->update($data);
        return $user;
    }
    
}
