<?php

namespace App\Services;

use App\Models\Company;
use App\Models\JobApplication;
use App\Models\JobPost;
use App\Models\User;

class ReportService
{
    public function dashboardStats(): array
    {
        return [
            'total_users'        => User::count(),
            'total_candidates'   => User::role('candidate')->count(),
            'total_employers'    => User::role('employer')->count(),
            'total_companies'    => Company::count(),
            'total_jobs'         => JobPost::count(),
            'published_jobs'     => JobPost::published()->count(),
            'total_applications' => JobApplication::count(),
            'applications_by_status' => JobApplication::selectRaw('status, count(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status'),
            'jobs_by_category' => JobPost::selectRaw('category, count(*) as total')
                ->whereNotNull('category')
                ->groupBy('category')
                ->pluck('total', 'category'),
        ];
    }
}
