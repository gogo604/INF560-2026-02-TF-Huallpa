<?php

namespace App\Http\Requests\Api\V1;

use App\Models\Application;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ApplicationStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Application::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'job_offer_id' => [
                'required',
                'integer',
                'exists:job_offers,id',
                Rule::unique('applications', 'job_offer_id')
                    ->where('user_id', $this->user()->id),
            ],
            'cover_letter' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ];
    }
}
