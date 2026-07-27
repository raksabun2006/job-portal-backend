<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
/**
 * @OA\Post(
 *     path="/api/jobs/{job}/apply",
 *     summary="Apply for a job",
 *     tags={"Candidate - Applications"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(
 *         name="job",
 *         in="path",
 *         required=true,
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(response=201, description="Application submitted successfully"),
 *     @OA\Response(response=401, description="Unauthenticated")
 * )
 */
class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role'     => ['required', Rule::in(['candidate', 'employer'])],
            'phone'    => ['nullable', 'string', 'max:30'],
        ];
    }
}
