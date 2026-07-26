<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ScheduleInterviewRequest;
use App\Http\Resources\InterviewResource;
use App\Models\Interview;
use App\Models\JobApplication;
use App\Services\InterviewService;
use Illuminate\Http\Request;

class InterviewController extends Controller
{
    public function __construct(private InterviewService $interviewService)
    {
    }

    public function store(ScheduleInterviewRequest $request, JobApplication $application)
    {
        $interview = $this->interviewService->schedule($application, $request->validated());

        return new InterviewResource($interview);
    }

    public function update(Request $request, Interview $interview)
    {
        $this->authorize('manage', $interview);

        $data = $request->validate([
            'date'         => ['sometimes', 'date'],
            'location'     => ['sometimes', 'nullable', 'string', 'max:255'],
            'meeting_link' => ['sometimes', 'nullable', 'url'],
        ]);

        $interview = $this->interviewService->reschedule($interview, $data);

        return new InterviewResource($interview);
    }

    public function cancel(Interview $interview)
    {
        $this->authorize('manage', $interview);
        $interview = $this->interviewService->cancel($interview);

        return new InterviewResource($interview);
    }
}
