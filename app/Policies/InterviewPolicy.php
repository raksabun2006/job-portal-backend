<?php

namespace App\Policies;

use App\Models\Interview;
use App\Models\User;

class InterviewPolicy
{
    public function view(User $user, Interview $interview): bool
    {
        $application = $interview->application;

        return $user->id === $application->user_id
            || $user->id === $application->job->company->user_id
            || $user->isAdmin();
    }

    public function manage(User $user, Interview $interview): bool
    {
        return $user->id === $interview->application->job->company->user_id || $user->isAdmin();
    }
}
