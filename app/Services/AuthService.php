<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthService
{
    /**
     * Register a new user (candidate or employer) and assign their role.
     *
     * @param array{name:string,email:string,password:string,role:string,phone?:string} $data
     */
    public function register(array $data): array
    {
        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'phone'    => $data['phone'] ?? null,
        ]);

        // role: candidate | employer (admin is never self-registered)
        $user->assignRole($data['role']);

        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'user'  => $user->load(['roles', 'company']),
            'token' => $token,
        ];
    }

    /**
     * Attempt login and issue a Sanctum token.
     *
     * @param array{email:string,password:string} $credentials
     * @throws ValidationException
     */
    public function login(array $credentials): array
    {
        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        // Optional: revoke previous tokens for single-session behavior
        // $user->tokens()->delete();

        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'user'  => $user->load(['roles', 'company']),
            'token' => $token,
        ];
    }

    /**
     * Verify a Google Identity Services ID token, find-or-create the matching
     * user, and issue a Sanctum token — same shape of response as login()/register().
     *
     * @throws ValidationException
     */
    public function loginWithGoogle(string $idToken, string $role = 'candidate'): array
    {
        $response = Http::get('https://oauth2.googleapis.com/tokeninfo', [
            'id_token' => $idToken,
        ]);

        if ($response->failed()) {
            throw ValidationException::withMessages([
                'credential' => ['Invalid Google token.'],
            ]);
        }

        $payload = $response->json();

        if (($payload['aud'] ?? null) !== config('services.google.client_id')) {
            throw ValidationException::withMessages([
                'credential' => ['Google token audience mismatch.'],
            ]);
        }

        if (! ($payload['email_verified'] ?? false)) {
            throw ValidationException::withMessages([
                'credential' => ['Google email is not verified.'],
            ]);
        }

        $user = User::where('email', $payload['email'])->first();

        if (! $user) {
            $user = User::create([
                'name'     => $payload['name'] ?? explode('@', $payload['email'])[0],
                'email'    => $payload['email'],
                'avatar'   => $payload['picture'] ?? null,
                'password' => Hash::make(Str::random(40)),
            ]);
            $user->assignRole($role);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'user'  => $user->load(['roles', 'company']),
            'token' => $token,
        ];
    }

    /**
     * Revoke the current access token.
     */
    public function logout(User $user): void
    {
        /** @var \Laravel\Sanctum\PersonalAccessToken $token */
        $token = $user->currentAccessToken();
        $token?->delete();
    }

    /**
     * Revoke all tokens for the user (e.g. "logout everywhere").
     */
    public function logoutAllDevices(User $user): void
    {
        $user->tokens()->delete();
    }
}