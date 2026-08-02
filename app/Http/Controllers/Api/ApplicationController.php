<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ApplyJobRequest;
use App\Http\Requests\UpdateApplicationStatusRequest;
use App\Http\Resources\JobApplicationResource;
use App\Models\JobApplication;
use App\Models\JobPost;
use App\Services\ApplicationService;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function __construct(private ApplicationService $applicationService)
    {
    }

    /**
     * @OA\Get(
     *     path="/api/applications",
     *     summary="List the authenticated candidate's application history",
     *     tags={"Applications (Candidate)"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Paginated list of applications",
     *         @OA\JsonContent(
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/JobApplication"))
     *         )
     *     ),
     *     @OA\Response(response=401, description="Unauthenticated")
     * )
     *
     * Candidate: my application history
     */
    public function index(Request $request)
    {
        return JobApplicationResource::collection(
            $this->applicationService->listForCandidate($request->user()->id)
        );
    }

    /**
     * @OA\Get(
     *     path="/api/jobs/{job}/applicants",
     *     summary="List applicants for one of the employer's jobs",
     *     tags={"Applications (Employer)"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="job", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(
     *         response=200,
     *         description="Paginated list of applications",
     *         @OA\JsonContent(
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/JobApplication"))
     *         )
     *     ),
     *     @OA\Response(response=401, description="Unauthenticated"),
     *     @OA\Response(response=403, description="Forbidden")
     * )
     *
     * Employer: view applicants for one of their jobs
     */
    public function forJob(JobPost $job)
    {
        $this->authorize('viewApplicants', $job);

        return JobApplicationResource::collection(
            $this->applicationService->listForJob($job)
        );
    }

    /**
     * @OA\Get(
     *     path="/api/applications/{application}",
     *     summary="Get a single application",
     *     tags={"Applications (Candidate)"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="application", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(
     *         response=200,
     *         description="Application detail",
     *         @OA\JsonContent(ref="#/components/schemas/JobApplication")
     *     ),
     *     @OA\Response(response=401, description="Unauthenticated"),
     *     @OA\Response(response=403, description="Forbidden")
     * )
     */
    public function show(JobApplication $application)
    {
        $this->authorize('view', $application);

        return new JobApplicationResource($application->load('job.company', 'candidate', 'resume', 'interview'));
    }

    /**
     * @OA\Post(
     *     path="/api/jobs/{job}/apply",
     *     summary="Apply for a job (candidate)",
     *     tags={"Applications (Candidate)"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="job", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(
     *         @OA\JsonContent(
     *             @OA\Property(property="cover_letter", type="string", nullable=true, maxLength=5000)
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Application submitted",
     *         @OA\JsonContent(ref="#/components/schemas/JobApplication")
     *     ),
     *     @OA\Response(response=401, description="Unauthenticated"),
     *     @OA\Response(response=403, description="Forbidden"),
     *     @OA\Response(response=422, description="Validation error")
     * )
     */
    public function store(ApplyJobRequest $request, JobPost $job)
    {
        $application = $this->applicationService->apply($request->user(), $job, $request->validated());

        return new JobApplicationResource($application);
    }

    /**
     * @OA\Put(
     *     path="/api/applications/{application}/status",
     *     summary="Update an application's status (employer)",
     *     tags={"Applications (Employer)"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="application", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"status"},
     *             @OA\Property(property="status", type="string", enum={"applied", "reviewed", "interview", "rejected", "accepted"})
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Application updated",
     *         @OA\JsonContent(ref="#/components/schemas/JobApplication")
     *     ),
     *     @OA\Response(response=401, description="Unauthenticated"),
     *     @OA\Response(response=403, description="Forbidden"),
     *     @OA\Response(response=422, description="Validation error")
     * )
     */
    public function updateStatus(UpdateApplicationStatusRequest $request, JobApplication $application)
    {
        $application = $this->applicationService->updateStatus($application, $request->validated()['status']);

        return new JobApplicationResource($application);
    }
}
