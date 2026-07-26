<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Services\AuthService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function __construct(
        private AuthService $authService
    ) {
    }


    /**
     * Register new user
     */
    public function register(RegisterRequest $request)
    {
        $result = $this->authService->register(
            $request->validated()
        );

        return response()->json([
            'message' => 'Register successfully',
            'user' => new UserResource($result['user']),
            'token' => $result['token'],
        ], 201);
    }


    /**
     * Login user
     */
    public function login(LoginRequest $request)
    {
        $result = $this->authService->login(
            $request->validated()
        );

        return response()->json([
            'message' => 'Login successfully',
            'user' => new UserResource($result['user']),
            'token' => $result['token'],
        ]);
    }


    /**
     * Google login/register
     */
    public function google(Request $request)
    {
        $data = $request->validate([
            'credential' => [
                'required',
                'string'
            ],

            'role' => [
                'nullable',
                Rule::in([
                    'candidate',
                    'employer'
                ])
            ],
        ]);


        $result = $this->authService->loginWithGoogle(
            $data['credential'],
            $data['role'] ?? 'candidate'
        );


        return response()->json([
            'message' => 'Google login successfully',
            'user' => new UserResource($result['user']),
            'token' => $result['token'],
        ]);
    }


    /**
     * Logout user
     */
    public function logout(Request $request)
    {
        $this->authService->logout(
            $request->user()
        );


        return response()->json([
            'message' => 'Logged out successfully.'
        ]);
    }
}