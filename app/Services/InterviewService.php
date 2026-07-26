<?php

namespace App\Services;

use App\Models\Interview;
use App\Models\JobApplication;
use App\Notifications\InterviewScheduled;

class InterviewService
{
    public function __construct(private NotificationService $notifications)
    {
    }

    public function schedule(JobApplication $application, array $data): Interview
    {
        $interview = Interview::create([
            'application_id' => $application->id,
            'date'           => $data['date'],
            'location'       => $data['location'] ?? null,
            'meeting_link'   => $data['meeting_link'] ?? null,
            'status'         => Interview::STATUS_SCHEDULED,
        ]);

        $application->update(['status' => JobApplication::STATUS_INTERVIEW]);

        $this->notifications->send(
            $application->user_id,
            'Interview scheduled',
            "An interview has been scheduled for {$application->job->title} on {$interview->date}."
        );

        $application->candidate->notify(new InterviewScheduled($interview));

        return $interview;
    }

    public function reschedule(Interview $interview, array $data): Interview
    {
        $interview->update(array_filter($data, fn ($v) => $v !== null));

        $this->notifications->send(
            $interview->application->user_id,
            'Interview updated',
            "Your interview for {$interview->application->job->title} has been updated."
        );

        return $interview->fresh();
    }

    public function cancel(Interview $interview): Interview
    {
        $interview->update(['status' => Interview::STATUS_CANCELLED]);

        return $interview->fresh();
    }
}
