<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCompanyRequest;
use App\Http\Requests\UpdateCompanyRequest;
use App\Http\Resources\CompanyResource;
use App\Models\Company;
use App\Services\CompanyService;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class CompanyController extends Controller
{
    public function __construct(private CompanyService $companyService)
    {
    }

    #[OA\Get(
        path: '/api/companies',
        summary: 'List/search companies',
        tags: ['Companies (Public)'],
        parameters: [
            new OA\Parameter(name: 'keyword', in: 'query', schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Paginated list of companies',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/Company')),
                    ]
                )
            ),
        ]
    )]
    public function index(Request $request)
    {
        $companies = Company::withCount('jobs')
            ->when($request->keyword, fn ($q, $v) => $q->where('name', 'like', "%{$v}%"))
            ->latest()
            ->paginate(15);

        return CompanyResource::collection($companies);
    }

    #[OA\Get(
        path: '/api/companies/{company}',
        summary: 'Get a single company',
        tags: ['Companies (Public)'],
        parameters: [
            new OA\Parameter(name: 'company', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Company detail',
                content: new OA\JsonContent(ref: '#/components/schemas/Company')
            ),
            new OA\Response(response: 404, description: 'Company not found'),
        ]
    )]
    public function show(Company $company)
    {
        return new CompanyResource($company->loadCount('jobs'));
    }

    #[OA\Post(
        path: '/api/companies',
        summary: 'Create a company profile (employer)',
        tags: ['Companies (Employer)'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'Acme Inc.'),
                    new OA\Property(property: 'website', type: 'string', nullable: true),
                    new OA\Property(property: 'industry', type: 'string', nullable: true),
                    new OA\Property(property: 'location', type: 'string', nullable: true),
                    new OA\Property(property: 'description', type: 'string', nullable: true),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Company created',
                content: new OA\JsonContent(ref: '#/components/schemas/Company')
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function store(StoreCompanyRequest $request)
    {
        $company = $this->companyService->create($request->user(), $request->validated());

        return new CompanyResource($company);
    }

    #[OA\Put(
        path: '/api/companies/{company}',
        summary: 'Update a company profile (employer)',
        tags: ['Companies (Employer)'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'company', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'name', type: 'string'),
                    new OA\Property(property: 'website', type: 'string', nullable: true),
                    new OA\Property(property: 'industry', type: 'string', nullable: true),
                    new OA\Property(property: 'location', type: 'string', nullable: true),
                    new OA\Property(property: 'description', type: 'string', nullable: true),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Company updated',
                content: new OA\JsonContent(ref: '#/components/schemas/Company')
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function update(UpdateCompanyRequest $request, Company $company)
    {
        $company = $this->companyService->update($company, $request->validated());

        return new CompanyResource($company);
    }

    #[OA\Post(
        path: '/api/companies/{company}/logo',
        summary: 'Upload/replace a company logo (employer)',
        tags: ['Companies (Employer)'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'company', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    required: ['logo'],
                    properties: [
                        new OA\Property(property: 'logo', type: 'string', format: 'binary', description: 'Image file, max 2MB'),
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Company with updated logo',
                content: new OA\JsonContent(ref: '#/components/schemas/Company')
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function uploadLogo(Request $request, Company $company)
    {
        $this->authorize('update', $company);
        $request->validate(['logo' => ['required', 'image', 'max:2048']]);

        $company = $this->companyService->uploadLogo($company, $request->file('logo'));

        return new CompanyResource($company);
    }

    #[OA\Delete(
        path: '/api/companies/{company}',
        summary: 'Delete a company profile (employer)',
        tags: ['Companies (Employer)'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'company', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Company deleted',
                content: new OA\JsonContent(properties: [
                    new OA\Property(property: 'message', type: 'string', example: 'Company deleted.'),
                ])
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden'),
        ]
    )]
    public function destroy(Company $company)
    {
        $this->authorize('delete', $company);
        $this->companyService->delete($company);

        return response()->json(['message' => 'Company deleted.']);
    }
}
