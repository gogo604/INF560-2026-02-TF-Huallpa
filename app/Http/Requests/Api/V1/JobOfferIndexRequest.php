<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class JobOfferIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('job_offers.view') ?? false;
    }

    public function rules(): array
    {
        return [
            'category_id' => [
                'sometimes',
                'integer',
                'exists:categories,id',
            ],
            'location' => ['sometimes', 'string', 'max:255'],
            'employment_type' => [
                'sometimes',
                'string',
                'in:full_time,part_time,internship,contract',
            ],
            'q' => ['sometimes', 'string', 'max:255'],
            'sort' => [
                'sometimes',
                'string',
                'in:created_at,-created_at,title,-title,salary_min,-salary_min,salary_max,-salary_max,application_deadline,-application_deadline',
            ],
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ];
    }
}
