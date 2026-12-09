<?php

namespace App\Http\Requests\Api\V1;

use App\Models\Application;
use Illuminate\Foundation\Http\FormRequest;

class ApplicationUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        $application = $this->route('application');

        return $application instanceof Application
            && $this->user()?->can('update', $application);
    }

    public function rules(): array
    {
        return [
            'status' => [
                'required',
                'string',
                'in:pending,reviewing,accepted,rejected',
            ],
        ];
    }
}
