<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Interview',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'date', type: 'string', format: 'date-time'),
        new OA\Property(property: 'location', type: 'string', nullable: true),
        new OA\Property(property: 'meeting_link', type: 'string', nullable: true, format: 'uri'),
        new OA\Property(property: 'status', type: 'string', example: 'scheduled'),
    ]
)]
class InterviewResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'date'          => $this->date,
            'location'      => $this->location,
            'meeting_link'  => $this->meeting_link,
            'status'        => $this->status,
        ];
    }
}
