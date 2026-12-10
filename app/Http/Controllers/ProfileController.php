<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Resources\Users\UserResource;

class ProfileController extends Controller
{
    public function show(Request $request): UserResource  
    {
        return UserResource::make($request->user());
    }
}
