<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\CompanyResource;
use App\Models\Company;

class CompanyController extends Controller
{
    public function index()
    {
        $companies = Company::withCount('jobs')->latest()->paginate(20);

        return CompanyResource::collection($companies);
    }

    public function destroy(Company $company)
    {
        $company->delete();

        return response()->json(['message' => 'Company removed.']);
    }
}
