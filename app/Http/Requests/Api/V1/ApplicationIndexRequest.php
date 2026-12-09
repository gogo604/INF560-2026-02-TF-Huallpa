<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class ApplicationIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('applications.view') ?? false;
    }

    public function rules(): array
    {
        return [
            'status' => [
                'sometimes',
                'string',
                'in:pending,reviewing,accepted,rejected',
            ],
            'q' => ['sometimes', 'string', 'max:255'],
            'sort' => [
                'sometimes',
                'string',
                'in:applied_at,-applied_at,status,-status',
            ],
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ];
    }
}
