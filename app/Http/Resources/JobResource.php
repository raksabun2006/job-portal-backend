<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Job',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'title', type: 'string', example: 'Backend Engineer'),
        new OA\Property(property: 'category', type: 'string', nullable: true, example: 'Engineering'),
        new OA\Property(property: 'type', type: 'string', nullable: true, enum: ['full-time', 'part-time', 'contract', 'internship', 'remote']),
        new OA\Property(property: 'salary_min', type: 'integer', nullable: true, example: 800),
        new OA\Property(property: 'salary_max', type: 'integer', nullable: true, example: 1500),
        new OA\Property(property: 'experience', type: 'string', nullable: true, example: '2+ years'),
        new OA\Property(property: 'location', type: 'string', nullable: true, example: 'Remote'),
        new OA\Property(property: 'deadline', type: 'string', format: 'date', nullable: true),
        new OA\Property(property: 'description', type: 'string'),
        new OA\Property(property: 'requirement', type: 'string', nullable: true),
        new OA\Property(property: 'status', type: 'string', enum: ['draft', 'published', 'closed']),
        new OA\Property(property: 'company', ref: '#/components/schemas/Company'),
        new OA\Property(property: 'applications_count', type: 'integer', nullable: true, example: 3),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
    ]
)]
class JobResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'title'       => $this->title,
            'category'    => $this->category,
            'type'        => $this->type,
            'salary_min'  => $this->salary_min,
            'salary_max'  => $this->salary_max,
            'experience'  => $this->experience,
            'location'    => $this->location,
            'deadline'    => $this->deadline?->toDateString(),
            'description' => $this->description,
            'requirement' => $this->requirement,
            'status'      => $this->status,
            'company'     => new CompanyResource($this->whenLoaded('company')),
            'applications_count' => $this->whenCounted('applications'),
            'created_at'  => $this->created_at,
        ];
    }
}
