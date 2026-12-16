<?php

namespace App\Services;

use App\Models\User;

final class ProfileService
{
    public function updateProfile(User $user, array $data): User
    {
        $user->update($data);

        return $user;
    }
}
