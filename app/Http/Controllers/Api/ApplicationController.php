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

    /** Candidate: my application history */
    public function index(Request $request)
    {
        return JobApplicationResource::collection(
            $this->applicationService->listForCandidate($request->user()->id)
        );
    }

    /** Employer: view applicants for one of their jobs */
    public function forJob(JobPost $job)
    {
        $this->authorize('viewApplicants', $job);

        return JobApplicationResource::collection(
            $this->applicationService->listForJob($job)
        );
    }

    public function show(JobApplication $application)
    {
        $this->authorize('view', $application);

        return new JobApplicationResource($application->load('job.company', 'candidate', 'resume', 'interview'));
    }

    public function store(ApplyJobRequest $request, JobPost $job)
    {
        $application = $this->applicationService->apply($request->user(), $job, $request->validated());

        return new JobApplicationResource($application);
    }

    public function updateStatus(UpdateApplicationStatusRequest $request, JobApplication $application)
    {
        $application = $this->applicationService->updateStatus($application, $request->validated()['status']);

        return new JobApplicationResource($application);
    }
}
