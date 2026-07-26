<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateApplicationStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('updateStatus', $this->route('application'));
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(['applied', 'reviewed', 'interview', 'rejected', 'accepted'])],
        ];
    }
}
