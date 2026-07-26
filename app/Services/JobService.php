<?php

namespace App\Services;

use App\Models\Company;
use App\Models\JobPost;
use Illuminate\Pagination\LengthAwarePaginator;

class JobService
{
    /**
     * Paginated, filterable public job listing.
     *
     * @param array{keyword?:string,category?:string,type?:string,location?:string,experience?:string,min_salary?:int,max_salary?:int} $filters
     */
    public function list(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        return JobPost::query()
            ->with('company:id,name,logo,location')
            ->published()
            ->search($filters['keyword'] ?? null)
            ->when($filters['category'] ?? null, fn ($q, $v) => $q->where('category', $v))
            ->when($filters['type'] ?? null, fn ($q, $v) => $q->where('type', $v))
            ->when($filters['location'] ?? null, fn ($q, $v) => $q->where('location', 'like', "%{$v}%"))
            ->when($filters['experience'] ?? null, fn ($q, $v) => $q->where('experience', $v))
            ->when($filters['min_salary'] ?? null, fn ($q, $v) => $q->where('salary_max', '>=', $v))
            ->latest()
            ->paginate($perPage);
    }

    public function create(Company $company, array $data): JobPost
    {
        return $company->jobs()->create([
            'title'       => $data['title'],
            'category'    => $data['category'] ?? null,
            'type'        => $data['type'] ?? null,
            'salary_min'  => $data['salary_min'] ?? null,
            'salary_max'  => $data['salary_max'] ?? null,
            'experience'  => $data['experience'] ?? null,
            'location'    => $data['location'] ?? null,
            'deadline'    => $data['deadline'] ?? null,
            'description' => $data['description'],
            'requirement' => $data['requirement'] ?? null,
            'status'      => $data['status'] ?? JobPost::STATUS_PUBLISHED,
        ]);
    }

    public function update(JobPost $job, array $data): JobPost
    {
        $job->update(array_filter($data, fn ($v) => $v !== null));

        return $job->fresh();
    }

    public function delete(JobPost $job): void
    {
        $job->delete();
    }

    public function toggleSave(JobPost $job, int $userId): bool
    {
        $already = $job->savedByUsers()->where('user_id', $userId)->exists();

        if ($already) {
            $job->savedByUsers()->detach($userId);
            return false; // now unsaved
        }

        $job->savedByUsers()->attach($userId);
        return true; // now saved
    }
}
