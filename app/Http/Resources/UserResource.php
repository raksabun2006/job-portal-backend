<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'User',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'name', type: 'string', example: 'Jane Doe'),
        new OA\Property(property: 'email', type: 'string', format: 'email', example: 'jane@example.com'),
        new OA\Property(property: 'phone', type: 'string', nullable: true, example: '+1 555 0100'),
        new OA\Property(property: 'avatar', type: 'string', nullable: true, format: 'uri', example: 'http://127.0.0.1:8000/api/media/avatars/jane.jpg'),
        new OA\Property(property: 'roles', type: 'array', items: new OA\Items(type: 'string'), example: ['candidate']),
        new OA\Property(property: 'company', ref: '#/components/schemas/Company', nullable: true),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
    ]
)]
class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'     => $this->id,
            'name'   => $this->name,
            'email'  => $this->email,
            'phone'  => $this->phone,
            'avatar' => $this->avatar ? url('/api/media/' . $this->avatar) : null,
            'roles'  => $this->whenLoaded('roles', fn () => $this->roles->pluck('name')),
            'company' => $this->whenLoaded('company', fn () => $this->company ? new CompanyResource($this->company) : null),
            'created_at' => $this->created_at,
        ];
    }
}
