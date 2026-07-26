<?php

namespace App\Services;

use App\Models\Company;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class CompanyService
{
    public function create(User $user, array $data): Company
    {
        return Company::create([
            'user_id'     => $user->id,
            'name'        => $data['name'],
            'website'     => $data['website'] ?? null,
            'industry'    => $data['industry'] ?? null,
            'location'    => $data['location'] ?? null,
            'description' => $data['description'] ?? null,
        ]);
    }

    public function update(Company $company, array $data): Company
    {
        $company->update(array_filter($data, fn ($v) => $v !== null));

        return $company->fresh();
    }

    public function uploadLogo(Company $company, UploadedFile $file): Company
    {
        if ($company->logo && Storage::disk('public')->exists($company->logo)) {
            Storage::disk('public')->delete($company->logo);
        }

        $path = $file->store('logos', 'public');

        $company->update(['logo' => $path]);

        return $company->fresh();
    }

    public function delete(Company $company): void
    {
        if ($company->logo && Storage::disk('public')->exists($company->logo)) {
            Storage::disk('public')->delete($company->logo);
        }

        $company->delete();
    }
}
