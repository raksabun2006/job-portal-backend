<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateProfileRequest;
use App\Http\Resources\UserResource;
use App\Services\UserService;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function __construct(private UserService $userService)
    {
    }

    public function show(Request $request)
    {
        return new UserResource($request->user()->load(['roles', 'company']));
    }

    public function update(UpdateProfileRequest $request)
    {
        $user = $this->userService->updateProfile($request->user(), $request->validated());

        return new UserResource($user->load(['roles', 'company']));
    }

    public function updateAvatar(Request $request)
    {
        $request->validate(['avatar' => ['required', 'image', 'max:2048']]);

        $user = $this->userService->updateAvatar($request->user(), $request->file('avatar'));

        return new UserResource($user->load(['roles', 'company']));
    }
}
