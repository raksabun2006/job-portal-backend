<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class UserService
{
    /**
     * Update the authenticated user's profile fields.
     *
     * @param array{name?:string,phone?:string,email?:string} $data
     */
    public function updateProfile(User $user, array $data): User
    {
        $user->fill(array_filter([
            'name'  => $data['name']  ?? null,
            'phone' => $data['phone'] ?? null,
            'email' => $data['email'] ?? null,
        ], fn ($value) => $value !== null));

        $user->save();

        return $user->fresh();
    }

    /**
     * Store a new avatar image, replacing the old one if it exists.
     */
    public function updateAvatar(User $user, UploadedFile $file): User
    {
        // Remove old avatar if it exists and isn't a default/external URL
        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }

        $path = $file->store('avatars', 'public');

        $user->update(['avatar' => $path]);

        return $user->fresh();
    }

    /**
     * Remove the user's avatar and revert to default.
     */
    public function deleteAvatar(User $user): User
    {
        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }

        $user->update(['avatar' => null]);

        return $user->fresh();
    }
}
