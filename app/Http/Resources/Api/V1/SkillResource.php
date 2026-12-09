<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SkillResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,

            'pivot' => $this->whenPivotLoaded('job_skill', function () {
                return [
                    'is_required' => $this->pivot->is_required,
                    'required_level' => $this->pivot->required_level,
                ];
            }),
        ];
    }
}
