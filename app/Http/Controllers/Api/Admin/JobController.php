<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\JobResource;
use App\Models\JobPost;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class JobController extends Controller
{
    #[OA\Get(
        path: '/api/admin/jobs',
        summary: 'List all jobs (admin)',
        tags: ['Admin - Jobs'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'status', in: 'query', schema: new OA\Schema(type: 'string', enum: ['draft', 'published', 'closed'])),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Paginated list of jobs',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/Job')),
                    ]
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden'),
        ]
    )]
    public function index(Request $request)
    {
        $jobs = JobPost::with('company')
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->latest()
            ->paginate(20);

        return JobResource::collection($jobs);
    }

    #[OA\Delete(
        path: '/api/admin/jobs/{job}',
        summary: 'Remove a job (admin)',
        tags: ['Admin - Jobs'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'job', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Job removed',
                content: new OA\JsonContent(properties: [
                    new OA\Property(property: 'message', type: 'string', example: 'Job removed.'),
                ])
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden'),
        ]
    )]
    public function destroy(JobPost $job)
    {
        $job->delete();

        return response()->json(['message' => 'Job removed.']);
    }
}
