<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreJobRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isEmployer();
    }

    public function rules(): array
    {
        return [
            'title'       => ['required', 'string', 'max:255'],
            'category'    => ['nullable', 'string', 'max:255'],
            'type'        => ['nullable', Rule::in(['full-time', 'part-time', 'contract', 'internship', 'remote'])],
            'salary_min'  => ['nullable', 'integer', 'min:0'],
            'salary_max'  => ['nullable', 'integer', 'gte:salary_min'],
            'experience'  => ['nullable', 'string', 'max:100'],
            'location'    => ['nullable', 'string', 'max:255'],
            'deadline'    => ['nullable', 'date', 'after:today'],
            'description' => ['required', 'string'],
            'requirement' => ['nullable', 'string'],
            'status'      => ['nullable', Rule::in(['draft', 'published', 'closed'])],
        ];
    }
}
