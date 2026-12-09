<?php

namespace App\Services;

use App\Models\Company;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class CompanyService
{
    public function store(array $data): Company
    {
        if (isset($data['logo']) && $data['logo'] instanceof UploadedFile) {
            $data['logo'] = $data['logo']->store('companies', 'public');
        }

        return Company::create($data);
    }

    public function update(Company $company, array $data): Company
    {
        if (isset($data['logo']) && $data['logo'] instanceof UploadedFile) {
            if ($company->logo) {
                Storage::disk('public')->delete($company->logo);
            }

            $data['logo'] = $data['logo']->store('companies', 'public');
        }

        $company->update($data);

        return $company;
    }
}
