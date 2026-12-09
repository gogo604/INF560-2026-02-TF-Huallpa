<?php

namespace App\Http\Requests\Api\V1;

use App\Models\JobOffer;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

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
                'in:full_time,part_time,internship,contract',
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

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if (
                    $validator->errors()->has('salary_min') ||
                    $validator->errors()->has('salary_max')
                ) {
                    return;
                }

                $jobOffer = JobOffer::find(
                    $this->route('job_offer')
                );

                $salaryMin = $this->input(
                    'salary_min',
                    $jobOffer->salary_min
                );

                $salaryMax = $this->input(
                    'salary_max',
                    $jobOffer->salary_max
                );

                if (
                    $salaryMin !== null &&
                    $salaryMax !== null &&
                    (float)$salaryMax < (float)$salaryMin
                ) {
                    $validator->errors()->add('salary_max', 'El salario máximo no puede ser menor que el salario mínimo.');
                }
            },
        ];
    }
}
