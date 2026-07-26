<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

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
