<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ApplicationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'cover_letter' => $this->cover_letter,
            'status' => $this->status,
            'applied_at' => $this->applied_at?->toISOString(),

            'student' => $this->whenLoaded('user', function () {
                return [
                    'id' => $this->user->id,
                    'name' => $this->user->name,
                    'email' => $this->user->email,
                ];
            }),

            'job_offer' => $this->whenLoaded('jobOffer', function () {
                return [
                    'id' => $this->jobOffer->id,
                    'title' => $this->jobOffer->title,
                    'status' => $this->jobOffer->status,
                    'company' => [
                        'id' => $this->jobOffer->company->id,
                        'name' => $this->jobOffer->company->name,
                    ],
                ];
            }),

            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
