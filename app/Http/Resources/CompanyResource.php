<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Company',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'name', type: 'string', example: 'Acme Inc.'),
        new OA\Property(property: 'logo', type: 'string', nullable: true, format: 'uri', example: 'http://127.0.0.1:8000/api/media/logos/acme.png'),
        new OA\Property(property: 'website', type: 'string', nullable: true, example: 'https://acme.com'),
        new OA\Property(property: 'industry', type: 'string', nullable: true, example: 'Technology'),
        new OA\Property(property: 'location', type: 'string', nullable: true, example: 'Phnom Penh, Cambodia'),
        new OA\Property(property: 'description', type: 'string', nullable: true),
        new OA\Property(property: 'jobs_count', type: 'integer', nullable: true, example: 5),
    ]
)]
class CompanyResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'name'        => $this->name,
            'logo'        => $this->logo ? url('/api/media/' . $this->logo) : null,
            'website'     => $this->website,
            'industry'    => $this->industry,
            'location'    => $this->location,
            'description' => $this->description,
            'jobs_count'  => $this->whenCounted('jobs'),
        ];
    }
}
