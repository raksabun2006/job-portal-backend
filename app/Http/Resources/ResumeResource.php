<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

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
