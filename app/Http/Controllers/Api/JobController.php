<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreJobRequest;
use App\Http\Requests\UpdateJobRequest;
use App\Http\Resources\JobResource;
use App\Models\JobPost;
use App\Services\JobService;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function __construct(private JobService $jobService)
    {
    }

    /**
     * @OA\Get(
     *     path="/api/jobs",
     *     summary="List/search published jobs",
     *     tags={"Jobs (Public)"},
     *     @OA\Parameter(name="keyword", in="query", @OA\Schema(type="string")),
     *     @OA\Parameter(name="category", in="query", @OA\Schema(type="string")),
     *     @OA\Parameter(name="type", in="query", @OA\Schema(type="string", enum={"full-time", "part-time", "contract", "internship", "remote"})),
     *     @OA\Parameter(name="location", in="query", @OA\Schema(type="string")),
     *     @OA\Parameter(name="experience", in="query", @OA\Schema(type="string")),
     *     @OA\Parameter(name="min_salary", in="query", @OA\Schema(type="integer")),
     *     @OA\Response(
     *         response=200,
     *         description="Paginated list of jobs",
     *         @OA\JsonContent(
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Job"))
     *         )
     *     )
     * )
     */
    public function index(Request $request)
    {
        $jobs = $this->jobService->list($request->only([
            'keyword', 'category', 'type', 'location', 'experience', 'min_salary',
        ]));

        return JobResource::collection($jobs);
    }

    /**
     * @OA\Get(
     *     path="/api/jobs/{job}",
     *     summary="Get a single job",
     *     tags={"Jobs (Public)"},
     *     @OA\Parameter(name="job", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(
     *         response=200,
     *         description="Job detail",
     *         @OA\JsonContent(ref="#/components/schemas/Job")
     *     ),
     *     @OA\Response(response=404, description="Job not found")
     * )
     */
    public function show(JobPost $job)
    {
        return new JobResource($job->load('company')->loadCount('applications'));
    }

    /**
     * @OA\Post(
     *     path="/api/jobs",
     *     summary="Create a job posting (employer)",
     *     tags={"Jobs (Employer)"},
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"title","description"},
     *             @OA\Property(property="title", type="string", example="Backend Engineer"),
     *             @OA\Property(property="category", type="string", nullable=true),
     *             @OA\Property(property="type", type="string", nullable=true, enum={"full-time", "part-time", "contract", "internship", "remote"}),
     *             @OA\Property(property="salary_min", type="integer", nullable=true),
     *             @OA\Property(property="salary_max", type="integer", nullable=true),
     *             @OA\Property(property="experience", type="string", nullable=true),
     *             @OA\Property(property="location", type="string", nullable=true),
     *             @OA\Property(property="deadline", type="string", format="date", nullable=true),
     *             @OA\Property(property="description", type="string"),
     *             @OA\Property(property="requirement", type="string", nullable=true),
     *             @OA\Property(property="status", type="string", nullable=true, enum={"draft", "published", "closed"})
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Job created",
     *         @OA\JsonContent(ref="#/components/schemas/Job")
     *     ),
     *     @OA\Response(response=401, description="Unauthenticated"),
     *     @OA\Response(response=422, description="Validation error / no company profile")
     * )
     */
    public function store(StoreJobRequest $request)
    {
        $company = $request->user()->company;

        abort_if(! $company, 422, 'Create a company profile before posting jobs.');

        $job = $this->jobService->create($company, $request->validated());

        return new JobResource($job);
    }

    /**
     * @OA\Put(
     *     path="/api/jobs/{job}",
     *     summary="Update a job posting (employer)",
     *     tags={"Jobs (Employer)"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="job", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(
     *         @OA\JsonContent(
     *             @OA\Property(property="title", type="string"),
     *             @OA\Property(property="category", type="string", nullable=true),
     *             @OA\Property(property="type", type="string", nullable=true, enum={"full-time", "part-time", "contract", "internship", "remote"}),
     *             @OA\Property(property="salary_min", type="integer", nullable=true),
     *             @OA\Property(property="salary_max", type="integer", nullable=true),
     *             @OA\Property(property="experience", type="string", nullable=true),
     *             @OA\Property(property="location", type="string", nullable=true),
     *             @OA\Property(property="deadline", type="string", format="date", nullable=true),
     *             @OA\Property(property="description", type="string"),
     *             @OA\Property(property="requirement", type="string", nullable=true),
     *             @OA\Property(property="status", type="string", nullable=true, enum={"draft", "published", "closed"})
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Job updated",
     *         @OA\JsonContent(ref="#/components/schemas/Job")
     *     ),
     *     @OA\Response(response=401, description="Unauthenticated"),
     *     @OA\Response(response=403, description="Forbidden"),
     *     @OA\Response(response=422, description="Validation error")
     * )
     */
    public function update(UpdateJobRequest $request, JobPost $job)
    {
        $job = $this->jobService->update($job, $request->validated());

        return new JobResource($job);
    }

    /**
     * @OA\Delete(
     *     path="/api/jobs/{job}",
     *     summary="Delete a job posting (employer)",
     *     tags={"Jobs (Employer)"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="job", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(
     *         response=200,
     *         description="Job deleted",
     *         @OA\JsonContent(@OA\Property(property="message", type="string", example="Job deleted."))
     *     ),
     *     @OA\Response(response=401, description="Unauthenticated"),
     *     @OA\Response(response=403, description="Forbidden")
     * )
     */
    public function destroy(JobPost $job)
    {
        $this->authorize('delete', $job);
        $this->jobService->delete($job);

        return response()->json(['message' => 'Job deleted.']);
    }

    /**
     * @OA\Post(
     *     path="/api/jobs/{job}/save",
     *     summary="Toggle save/unsave a job (candidate)",
     *     tags={"Jobs (Candidate)"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="job", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(
     *         response=200,
     *         description="Save toggled",
     *         @OA\JsonContent(@OA\Property(property="saved", type="boolean"))
     *     ),
     *     @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function toggleSave(Request $request, JobPost $job)
    {
        $saved = $this->jobService->toggleSave($job, $request->user()->id);

        return response()->json(['saved' => $saved]);
    }

    /**
     * @OA\Get(
     *     path="/api/saved-jobs",
     *     summary="List jobs saved by the candidate",
     *     tags={"Jobs (Candidate)"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Paginated list of saved jobs",
     *         @OA\JsonContent(
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Job"))
     *         )
     *     ),
     *     @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function savedJobs(Request $request)
    {
        return JobResource::collection(
            $request->user()->savedJobs()->with('company')->paginate(15)
        );
    }

    /**
     * @OA\Get(
     *     path="/api/my-jobs",
     *     summary="List jobs posted by the employer's company",
     *     tags={"Jobs (Employer)"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Paginated list of jobs",
     *         @OA\JsonContent(
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Job"))
     *         )
     *     ),
     *     @OA\Response(response=401, description="Unauthenticated"),
     *     @OA\Response(response=422, description="No company profile")
     * )
     *
     * Employer: get all jobs posted by their company
     */
    public function myJobs(Request $request)
    {
        $company = $request->user()->company;

        abort_if(! $company, 422, 'You do not have a company profile.');

        return JobResource::collection(
            $company->jobs()->with('company')->withCount('applications')->latest()->paginate(15)
        );
    }
}
