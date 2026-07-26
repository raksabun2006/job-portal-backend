<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCompanyRequest;
use App\Http\Requests\UpdateCompanyRequest;
use App\Http\Resources\CompanyResource;
use App\Models\Company;
use App\Services\CompanyService;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function __construct(private CompanyService $companyService)
    {
    }

    public function index(Request $request)
    {
        $companies = Company::withCount('jobs')
            ->when($request->keyword, fn ($q, $v) => $q->where('name', 'like', "%{$v}%"))
            ->latest()
            ->paginate(15);

        return CompanyResource::collection($companies);
    }

    public function show(Company $company)
    {
        return new CompanyResource($company->loadCount('jobs'));
    }

    public function store(StoreCompanyRequest $request)
    {
        $company = $this->companyService->create($request->user(), $request->validated());

        return new CompanyResource($company);
    }

    public function update(UpdateCompanyRequest $request, Company $company)
    {
        $company = $this->companyService->update($company, $request->validated());

        return new CompanyResource($company);
    }

    public function uploadLogo(Request $request, Company $company)
    {
        $this->authorize('update', $company);
        $request->validate(['logo' => ['required', 'image', 'max:2048']]);

        $company = $this->companyService->uploadLogo($company, $request->file('logo'));

        return new CompanyResource($company);
    }

    public function destroy(Company $company)
    {
        $this->authorize('delete', $company);
        $this->companyService->delete($company);

        return response()->json(['message' => 'Company deleted.']);
    }
}
