<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CompanyResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'name'        => $this->name,
            'logo'        => $this->logo ? asset('storage/' . $this->logo) : null,
            'website'     => $this->website,
            'industry'    => $this->industry,
            'location'    => $this->location,
            'description' => $this->description,
            'jobs_count'  => $this->whenCounted('jobs'),
        ];
    }
}
