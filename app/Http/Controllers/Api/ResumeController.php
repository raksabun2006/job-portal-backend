<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreResumeRequest;
use App\Http\Resources\ResumeResource;
use App\Models\Resume;
use App\Services\ResumeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // <--- ត្រូវដាក់នៅត្រង់នេះ
use OpenApi\Attributes as OA;

class ResumeController extends Controller
{
    public function __construct(private ResumeService $resumeService)
    {
    }

    #[OA\Get(
        path: '/api/resume',
        summary: "Get the authenticated candidate's resume",
        tags: ['Resumes (Candidate)'],
        security: [['bearerAuth' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Resume, or null if none exists',
                content: new OA\JsonContent(ref: '#/components/schemas/Resume')
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function show(Request $request)
    {
        $resume = $request->user()->resume;

        return $resume ? new ResumeResource($resume) : response()->json(null);
    }

    #[OA\Post(
        path: '/api/resume',
        summary: "Create or update the authenticated candidate's resume details",
        tags: ['Resumes (Candidate)'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'education', type: 'string', nullable: true),
                    new OA\Property(property: 'experience', type: 'string', nullable: true),
                    new OA\Property(property: 'skills', type: 'array', nullable: true, items: new OA\Items(type: 'string')),
                    new OA\Property(property: 'portfolio', type: 'string', nullable: true, format: 'uri'),
                    new OA\Property(property: 'github', type: 'string', nullable: true, format: 'uri'),
                    new OA\Property(property: 'linkedin', type: 'string', nullable: true, format: 'uri'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Resume saved',
                content: new OA\JsonContent(ref: '#/components/schemas/Resume')
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function store(StoreResumeRequest $request)
    {
        $resume = $this->resumeService->upsert($request->user(), $request->validated());

        return new ResumeResource($resume);
    }

    #[OA\Post(
        path: '/api/resume/file',
        summary: "Upload the authenticated candidate's resume PDF",
        tags: ['Resumes (Candidate)'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    required: ['file'],
                    properties: [
                        new OA\Property(property: 'file', type: 'string', format: 'binary', description: 'PDF file, max 5MB'),
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Resume with uploaded file',
                content: new OA\JsonContent(ref: '#/components/schemas/Resume')
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function uploadFile(Request $request)
    {
        $request->validate(['file' => ['required', 'file', 'mimes:pdf', 'max:5120']]);

        $resume = $this->resumeService->uploadFile($request->user(), $request->file('file'));

        return new ResumeResource($resume);
    }

    #[OA\Get(
        path: '/api/resumes/{resume}/download',
        summary: "Download a resume by ID (employer/admin viewing an applicant's resume)",
        tags: ['Resumes (Candidate)'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'resume', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Resume file stream'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Resume file not found'),
        ]
    )]
    public function download(Request $request, Resume $resume)
    {
        if ($request->user()->id !== $resume->user_id) {
            abort(403, 'Unauthorized action.');
        }

        abort_unless($resume->file, 404, 'Resume file not found.');

        return Storage::disk('local')->download($resume->file);
    }

    #[OA\Get(
        path: '/api/resume/download',
        summary: "Download the authenticated candidate's own resume",
        tags: ['Resumes (Candidate)'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'token', in: 'query', description: 'Optional Sanctum token, e.g. for direct-link downloads', schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Resume file stream'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Resume file not found'),
        ]
    )]
    public function downloadMyResume(Request $request)
    {
        // ប្រសិនបើ request ផ្ញើ token តាម Query parameter
        if ($token = $request->query('token')) {
            $user = \Laravel\Sanctum\PersonalAccessToken::findToken($token)?->tokenable;
            if ($user) {
                auth()->setUser($user);
            }
        }

        $user = $request->user();

        if (!$user || !$user->resume || !$user->resume->file) {
            return response()->json(['message' => 'Resume file not found.'], 404);
        }

        $disk = Storage::disk('local')->exists($user->resume->file) ? 'local' : 'public';

        return Storage::disk($disk)->download($user->resume->file);
    }
}
