<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ScheduleInterviewRequest;
use App\Http\Resources\InterviewResource;
use App\Models\Interview;
use App\Models\JobApplication;
use App\Services\InterviewService;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class InterviewController extends Controller
{
    public function __construct(private InterviewService $interviewService)
    {
    }

    #[OA\Post(
        path: '/api/applications/{application}/interview',
        summary: 'Schedule an interview for an application (employer)',
        tags: ['Interviews (Employer)'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'application', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['date'],
                properties: [
                    new OA\Property(property: 'date', type: 'string', format: 'date-time', description: 'Must be a future date'),
                    new OA\Property(property: 'location', type: 'string', nullable: true),
                    new OA\Property(property: 'meeting_link', type: 'string', nullable: true, format: 'uri'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Interview scheduled',
                content: new OA\JsonContent(ref: '#/components/schemas/Interview')
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function store(ScheduleInterviewRequest $request, JobApplication $application)
    {
        $interview = $this->interviewService->schedule($application, $request->validated());

        return new InterviewResource($interview);
    }

    #[OA\Put(
        path: '/api/interviews/{interview}',
        summary: 'Reschedule an interview (employer)',
        tags: ['Interviews (Employer)'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'interview', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'date', type: 'string', format: 'date-time'),
                    new OA\Property(property: 'location', type: 'string', nullable: true),
                    new OA\Property(property: 'meeting_link', type: 'string', nullable: true, format: 'uri'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Interview updated',
                content: new OA\JsonContent(ref: '#/components/schemas/Interview')
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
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

    #[OA\Put(
        path: '/api/interviews/{interview}/cancel',
        summary: 'Cancel an interview (employer)',
        tags: ['Interviews (Employer)'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'interview', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Interview cancelled',
                content: new OA\JsonContent(ref: '#/components/schemas/Interview')
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden'),
        ]
    )]
    public function cancel(Interview $interview)
    {
        $this->authorize('manage', $interview);
        $interview = $this->interviewService->cancel($interview);

        return new InterviewResource($interview);
    }
}
