<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    protected $guarded = ['id'];

    const STATUS_APPLIED = 'applied';
    const STATUS_REVIEWED = 'reviewed';
    const STATUS_INTERVIEW = 'interview';
    const STATUS_REJECTED = 'rejected';
    const STATUS_ACCEPTED = 'accepted';

    public function job()
    {
        return $this->belongsTo(JobPost::class, 'job_id');
    }

    public function candidate()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function resume()
    {
        return $this->belongsTo(Resume::class);
    }

    public function interview()
    {
        return $this->hasOne(Interview::class, 'application_id');
    }
}
