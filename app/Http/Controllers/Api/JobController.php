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

    public function index(Request $request)
    {
        $jobs = $this->jobService->list($request->only([
            'keyword', 'category', 'type', 'location', 'experience', 'min_salary',
        ]));

        return JobResource::collection($jobs);
    }

    public function show(JobPost $job)
    {
        return new JobResource($job->load('company')->loadCount('applications'));
    }

    public function store(StoreJobRequest $request)
    {
        $company = $request->user()->company;

        abort_if(! $company, 422, 'Create a company profile before posting jobs.');

        $job = $this->jobService->create($company, $request->validated());

        return new JobResource($job);
    }

    public function update(UpdateJobRequest $request, JobPost $job)
    {
        $job = $this->jobService->update($job, $request->validated());

        return new JobResource($job);
    }

    public function destroy(JobPost $job)
    {
        $this->authorize('delete', $job);
        $this->jobService->delete($job);

        return response()->json(['message' => 'Job deleted.']);
    }

    public function toggleSave(Request $request, JobPost $job)
    {
        $saved = $this->jobService->toggleSave($job, $request->user()->id);

        return response()->json(['saved' => $saved]);
    }

    public function savedJobs(Request $request)
    {
        return JobResource::collection(
            $request->user()->savedJobs()->with('company')->paginate(15)
        );
    }

    /** Employer: get all jobs posted by their company */
    public function myJobs(Request $request)
    {
        $company = $request->user()->company;

        abort_if(! $company, 422, 'You do not have a company profile.');

        return JobResource::collection(
            $company->jobs()->with('company')->withCount('applications')->latest()->paginate(15)
        );
    }
}
