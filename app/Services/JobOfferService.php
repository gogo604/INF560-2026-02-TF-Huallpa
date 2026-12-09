<?php

namespace App\Services;

use App\Models\JobOffer;
use App\Models\User;

class JobOfferService
{
    public function create(User $user, array $data): JobOffer
    {
        // La empresa utiliza automáticamente su propia compañía.
        if ($user->hasRole('empresa')) {
            $company = $user->company;

            abort_unless($company, 403);

            $data['company_id'] = $company->id;
        }

        return JobOffer::create($data);
    }
}
