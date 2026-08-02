<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Resume',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'file_url', type: 'string', nullable: true, format: 'uri'),
        new OA\Property(property: 'education', type: 'string', nullable: true),
        new OA\Property(property: 'experience', type: 'string', nullable: true),
        new OA\Property(property: 'skills', type: 'array', nullable: true, items: new OA\Items(type: 'string')),
        new OA\Property(property: 'portfolio', type: 'string', nullable: true, format: 'uri'),
        new OA\Property(property: 'github', type: 'string', nullable: true, format: 'uri'),
        new OA\Property(property: 'linkedin', type: 'string', nullable: true, format: 'uri'),
    ]
)]
class ResumeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'file_url'   => $this->file ? route('resumes.download', $this->id) : null,
            'education'  => $this->education,
            'experience' => $this->experience,
            'skills'     => $this->skills,
            'portfolio'  => $this->portfolio,
            'github'     => $this->github,
            'linkedin'   => $this->linkedin,
        ];
    }
}
