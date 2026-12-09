<?php

namespace App\Services;

use App\Models\Application;
use App\Models\JobOffer;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ApplicationService
{
    public function create(User $user, array $data): Application
    {
        return DB::transaction(function () use ($user, $data) {
            $jobOffer = JobOffer::findOrFail($data['job_offer_id']);

            abort_unless($jobOffer->status === 'published', 422);

            return Application::create([
                'user_id' => $user->id,
                'job_offer_id' => $jobOffer->id,
                'cover_letter' => $data['cover_letter'] ?? null,
            ]);
        });
    }
}
