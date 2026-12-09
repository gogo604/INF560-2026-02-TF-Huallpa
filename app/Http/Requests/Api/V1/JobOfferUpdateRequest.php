<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class JobOfferUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_id' => [
                'sometimes',
                'integer',
                'exists:categories,id',
            ],

            'title' => [
                'sometimes',
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'sometimes',
                'required',
                'string',
            ],

            'location' => [
                'sometimes',
                'required',
                'string',
                'max:255',
            ],

            'employment_type' => [
                'sometimes',
                'required',
                'string',
                'max:100',
            ],

            'salary_min' => [
                'sometimes',
                'nullable',
                'numeric',
                'min:0',
            ],

            'salary_max' => [
                'sometimes',
                'nullable',
                'numeric',
                'min:0',
                'gte:salary_min',
            ],

            'application_deadline' => [
                'sometimes',
                'nullable',
                'date',
                'after_or_equal:today',
            ],

            'status' => [
                'sometimes',
                'in:draft,published,closed',
            ],
        ];
    }
}
