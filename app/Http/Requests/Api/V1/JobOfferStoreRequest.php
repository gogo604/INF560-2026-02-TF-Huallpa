<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class JobOfferStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('job_offers.create') ?? false;
    }

    public function rules(): array
    {
        return [
            'company_id' => [
                Rule::requiredIf(fn () => $this->user()?->hasRole('administrador')),
                'nullable',
                'integer',
                'exists:companies,id',
            ],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'location' => ['required', 'string', 'max:255'],
            'employment_type' => [
                'required',
                'string',
                'in:full_time,part_time,internship,contract',
            ],
            'salary_min' => ['nullable', 'numeric', 'min:0'],
            'salary_max' => ['nullable', 'numeric', 'min:0', 'gte:salary_min'],
            'application_deadline' => ['nullable', 'date', 'after_or_equal:today'],
            'status' => ['sometimes', 'in:draft,published,closed'],
        ];
    }
}
