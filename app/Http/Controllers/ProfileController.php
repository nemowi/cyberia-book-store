<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfileRequest;
use App\Http\Resources\Users\UserResource;
use App\Services\ProfileService;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    /**
     * Get profile
     *
     * Get profile info
     */
    public function show(Request $request): UserResource
    {
        return UserResource::make($request->user());
    }

    /**
     * Update Profile
     *
     * Update profile info
     */
    public function update(UpdateProfileRequest $request, ProfileService $profileService): UserResource
    {
        $data = $request->validated();
        $user = $request->user();

        $updateUser = $profileService->updateProfile($user, $data);

        return UserResource::make($updateUser);
    }
}
