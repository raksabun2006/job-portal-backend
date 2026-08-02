<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'JobApplication',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'status', type: 'string', enum: ['applied', 'reviewed', 'interview', 'rejected', 'accepted']),
        new OA\Property(property: 'cover_letter', type: 'string', nullable: true),
        new OA\Property(property: 'job', ref: '#/components/schemas/Job'),
        new OA\Property(property: 'candidate', ref: '#/components/schemas/User'),
        new OA\Property(property: 'resume', ref: '#/components/schemas/Resume'),
        new OA\Property(property: 'interview', ref: '#/components/schemas/Interview'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
    ]
)]
class JobApplicationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'status'        => $this->status,
            'cover_letter'  => $this->cover_letter,
            'job'           => new JobResource($this->whenLoaded('job')),
            'candidate'     => new UserResource($this->whenLoaded('candidate')),
            'resume'        => new ResumeResource($this->whenLoaded('resume')),
            'interview'     => new InterviewResource($this->whenLoaded('interview')),
            'created_at'    => $this->created_at,
        ];
    }
}
