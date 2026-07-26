<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreResumeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isCandidate();
    }

    public function rules(): array
    {
        return [
            'education'  => ['nullable', 'string'],
            'experience' => ['nullable', 'string'],
            'skills'     => ['nullable', 'array'],
            'skills.*'   => ['string', 'max:100'],
            'portfolio'  => ['nullable', 'url'],
            'github'     => ['nullable', 'url'],
            'linkedin'   => ['nullable', 'url'],
        ];
    }
}
