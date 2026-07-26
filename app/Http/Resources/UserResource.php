<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'     => $this->id,
            'name'   => $this->name,
            'email'  => $this->email,
            'phone'  => $this->phone,
            'avatar' => $this->avatar ? asset('storage/' . $this->avatar) : null,
            'roles'  => $this->whenLoaded('roles', fn () => $this->roles->pluck('name')),
            'company' => $this->whenLoaded('company', fn () => $this->company ? new CompanyResource($this->company) : null),
            'created_at' => $this->created_at,
        ];
    }
}
