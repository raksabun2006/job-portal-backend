<?php

namespace App\Services;

use App\Models\JobApplication;
use App\Models\JobPost;
use App\Models\Resume;
use App\Models\User;
use App\Notifications\ApplicationStatusUpdated;
use Illuminate\Validation\ValidationException;

class ApplicationService
{
    public function __construct(private NotificationService $notifications)
    {
    }

    public function apply(User $candidate, JobPost $job, array $data): JobApplication
    {
        if ($job->applications()->where('user_id', $candidate->id)->exists()) {
            throw ValidationException::withMessages([
                'job_id' => ['You have already applied to this job.'],
            ]);
        }

        $resume = Resume::where('user_id', $candidate->id)->first();

        $application = JobApplication::create([
            'job_id'        => $job->id,
            'user_id'       => $candidate->id,
            'resume_id'     => $resume?->id,
            'cover_letter'  => $data['cover_letter'] ?? null,
            'status'        => JobApplication::STATUS_APPLIED,
        ]);

        $this->notifications->send(
            $job->company->user_id,
            'New job application',
            "{$candidate->name} applied for {$job->title}."
        );

        return $application->load('job', 'candidate', 'resume');
    }

    public function updateStatus(JobApplication $application, string $status): JobApplication
    {
        $application->update(['status' => $status]);

        $this->notifications->send(
            $application->user_id,
            'Application status updated',
            "Your application for {$application->job->title} is now: {$status}."
        );

        $application->candidate->notify(new ApplicationStatusUpdated($application));

        return $application->fresh();
    }

    public function listForCandidate(int $userId)
    {
        return JobApplication::with('job.company')
            ->where('user_id', $userId)
            ->latest()
            ->paginate(15);
    }

    public function listForJob(JobPost $job)
    {
        return $job->applications()->with('candidate', 'resume')->latest()->paginate(15);
    }
}
