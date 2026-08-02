<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, HasRoles, Notifiable;

    /**
     * Fields allowed for mass assignment
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'avatar',
    ];

    /**
     * Hidden fields in API response
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Data casting
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function company()
    {
        return $this->hasOne(Company::class);
    }


    public function resume()
    {
        return $this->hasOne(Resume::class);
    }


    public function applications()
    {
        return $this->hasMany(JobApplication::class);
    }


    public function savedJobs()
    {
        return $this->belongsToMany(
            JobPost::class,
            'saved_jobs',
            'user_id',
            'job_id'
        )->withTimestamps();
    }


    public function appNotifications()
    {
        return $this->hasMany(Notification::class)
            ->latest();
    }


    /*
    |--------------------------------------------------------------------------
    | Role Checking
    |--------------------------------------------------------------------------
    */

    public function isCandidate(): bool
    {
        return $this->hasRole('candidate');
    }


    public function isEmployer(): bool
    {
        return $this->hasRole('employer');
    }


    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }
}