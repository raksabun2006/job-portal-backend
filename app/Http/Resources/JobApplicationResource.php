<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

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
