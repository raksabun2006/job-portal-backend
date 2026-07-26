<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateJobRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('job'));
    }

    public function rules(): array
    {
        return [
            'title'       => ['sometimes', 'string', 'max:255'],
            'category'    => ['sometimes', 'nullable', 'string', 'max:255'],
            'type'        => ['sometimes', 'nullable', Rule::in(['full-time', 'part-time', 'contract', 'internship', 'remote'])],
            'salary_min'  => ['sometimes', 'nullable', 'integer', 'min:0'],
            'salary_max'  => ['sometimes', 'nullable', 'integer', 'gte:salary_min'],
            'experience'  => ['sometimes', 'nullable', 'string', 'max:100'],
            'location'    => ['sometimes', 'nullable', 'string', 'max:255'],
            'deadline'    => ['sometimes', 'nullable', 'date'],
            'description' => ['sometimes', 'string'],
            'requirement' => ['sometimes', 'nullable', 'string'],
            'status'      => ['sometimes', Rule::in(['draft', 'published', 'closed'])],
        ];
    }
}
