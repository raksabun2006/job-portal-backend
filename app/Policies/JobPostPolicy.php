<?php

namespace App\Policies;

use App\Models\JobPost;
use App\Models\User;

class JobPostPolicy
{
    public function update(User $user, JobPost $job): bool
    {
        return $user->id === $job->company->user_id || $user->isAdmin();
    }

    public function delete(User $user, JobPost $job): bool
    {
        return $user->id === $job->company->user_id || $user->isAdmin();
    }

    public function viewApplicants(User $user, JobPost $job): bool
    {
        return $user->id === $job->company->user_id || $user->isAdmin();
    }
}
