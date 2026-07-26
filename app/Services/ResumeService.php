<?php

namespace App\Services;

use App\Models\Resume;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ResumeService
{
    /**
     * Create or update the candidate's single resume profile.
     */
    public function upsert(User $user, array $data): Resume
    {
        return Resume::updateOrCreate(
            ['user_id' => $user->id],
            [
                'education'  => $data['education'] ?? null,
                'experience' => $data['experience'] ?? null,
                'skills'     => $data['skills'] ?? [],
                'portfolio'  => $data['portfolio'] ?? null,
                'github'     => $data['github'] ?? null,
                'linkedin'   => $data['linkedin'] ?? null,
            ]
        );
    }

    public function uploadFile(User $user, UploadedFile $file): Resume
    {
        $resume = Resume::firstOrCreate(['user_id' => $user->id]);

        if ($resume->file && Storage::disk('local')->exists($resume->file)) {
            Storage::disk('local')->delete($resume->file);
        }

        // Stored privately; served through a signed/authenticated download route.
        $path = $file->store('resumes/' . $user->id, 'local');

        $resume->update(['file' => $path]);

        return $resume->fresh();
    }
}
