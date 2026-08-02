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

    /**
     * @OA\Get(
     *     path="/api/companies",
     *     summary="List/search companies",
     *     tags={"Companies (Public)"},
     *     @OA\Parameter(name="keyword", in="query", @OA\Schema(type="string")),
     *     @OA\Response(
     *         response=200,
     *         description="Paginated list of companies",
     *         @OA\JsonContent(
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Company"))
     *         )
     *     )
     * )
     */
    public function index(Request $request)
    {
        $companies = Company::withCount('jobs')
            ->when($request->keyword, fn ($q, $v) => $q->where('name', 'like', "%{$v}%"))
            ->latest()
            ->paginate(15);

        return CompanyResource::collection($companies);
    }

    /**
     * @OA\Get(
     *     path="/api/companies/{company}",
     *     summary="Get a single company",
     *     tags={"Companies (Public)"},
     *     @OA\Parameter(name="company", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(
     *         response=200,
     *         description="Company detail",
     *         @OA\JsonContent(ref="#/components/schemas/Company")
     *     ),
     *     @OA\Response(response=404, description="Company not found")
     * )
     */
    public function show(Company $company)
    {
        return new CompanyResource($company->loadCount('jobs'));
    }

    /**
     * @OA\Post(
     *     path="/api/companies",
     *     summary="Create a company profile (employer)",
     *     tags={"Companies (Employer)"},
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name"},
     *             @OA\Property(property="name", type="string", example="Acme Inc."),
     *             @OA\Property(property="website", type="string", nullable=true),
     *             @OA\Property(property="industry", type="string", nullable=true),
     *             @OA\Property(property="location", type="string", nullable=true),
     *             @OA\Property(property="description", type="string", nullable=true)
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Company created",
     *         @OA\JsonContent(ref="#/components/schemas/Company")
     *     ),
     *     @OA\Response(response=401, description="Unauthenticated"),
     *     @OA\Response(response=422, description="Validation error")
     * )
     */
    public function store(StoreCompanyRequest $request)
    {
        $company = $this->companyService->create($request->user(), $request->validated());

        return new CompanyResource($company);
    }

    /**
     * @OA\Put(
     *     path="/api/companies/{company}",
     *     summary="Update a company profile (employer)",
     *     tags={"Companies (Employer)"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="company", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(
     *         @OA\JsonContent(
     *             @OA\Property(property="name", type="string"),
     *             @OA\Property(property="website", type="string", nullable=true),
     *             @OA\Property(property="industry", type="string", nullable=true),
     *             @OA\Property(property="location", type="string", nullable=true),
     *             @OA\Property(property="description", type="string", nullable=true)
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Company updated",
     *         @OA\JsonContent(ref="#/components/schemas/Company")
     *     ),
     *     @OA\Response(response=401, description="Unauthenticated"),
     *     @OA\Response(response=403, description="Forbidden"),
     *     @OA\Response(response=422, description="Validation error")
     * )
     */
    public function update(UpdateCompanyRequest $request, Company $company)
    {
        $company = $this->companyService->update($company, $request->validated());

        return new CompanyResource($company);
    }

    /**
     * @OA\Post(
     *     path="/api/companies/{company}/logo",
     *     summary="Upload/replace a company logo (employer)",
     *     tags={"Companies (Employer)"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="company", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 required={"logo"},
     *                 @OA\Property(property="logo", type="string", format="binary", description="Image file, max 2MB")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Company with updated logo",
     *         @OA\JsonContent(ref="#/components/schemas/Company")
     *     ),
     *     @OA\Response(response=401, description="Unauthenticated"),
     *     @OA\Response(response=403, description="Forbidden"),
     *     @OA\Response(response=422, description="Validation error")
     * )
     */
    public function uploadLogo(Request $request, Company $company)
    {
        $this->authorize('update', $company);
        $request->validate(['logo' => ['required', 'image', 'max:2048']]);

        $company = $this->companyService->uploadLogo($company, $request->file('logo'));

        return new CompanyResource($company);
    }

    /**
     * @OA\Delete(
     *     path="/api/companies/{company}",
     *     summary="Delete a company profile (employer)",
     *     tags={"Companies (Employer)"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="company", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(
     *         response=200,
     *         description="Company deleted",
     *         @OA\JsonContent(@OA\Property(property="message", type="string", example="Company deleted."))
     *     ),
     *     @OA\Response(response=401, description="Unauthenticated"),
     *     @OA\Response(response=403, description="Forbidden")
     * )
     */
    public function destroy(Company $company)
    {
        $this->authorize('delete', $company);
        $this->companyService->delete($company);

        return response()->json(['message' => 'Company deleted.']);
    }
}
