<?php

use App\Http\Controllers\Api\Admin\CompanyController as AdminCompanyController;
use App\Http\Controllers\Api\Admin\DashboardController;
use App\Http\Controllers\Api\Admin\JobController as AdminJobController;
use App\Http\Controllers\Api\Admin\UserController as AdminUserController;
use App\Http\Controllers\Api\ApplicationController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CompanyController;
use App\Http\Controllers\Api\InterviewController;
use App\Http\Controllers\Api\JobController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\ResumeController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

// ---------- Public ----------
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/auth/google', [AuthController::class, 'google']);

Route::get('/jobs', [JobController::class, 'index']);
Route::get('/jobs/{job}', [JobController::class, 'show']);
Route::get('/companies', [CompanyController::class, 'index']);
Route::get('/companies/{company}', [CompanyController::class, 'show']);


Route::get('/media/{path}', function (string $path) {
    abort_unless(Storage::disk('public')->exists($path), 404);

    return Storage::disk('public')->response($path);
})->where('path', '.*')->name('media');

// ---------- Authenticated (any role) ----------
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar']);

    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::put('/notifications/{notification}/read', [NotificationController::class, 'markAsRead']);
    Route::put('/notifications/read-all', [NotificationController::class, 'markAllAsRead']);

    // Download resume by ID (For Employers / Admins viewing applicant resumes)
    Route::get('/resumes/{resume}/download', [ResumeController::class, 'download'])->name('resumes.download');

    // ---------- Candidate ----------
    Route::middleware('role:candidate')->group(function () {
        Route::get('/resume', [ResumeController::class, 'show']);
        Route::post('/resume', [ResumeController::class, 'store']);
        Route::post('/resume/file', [ResumeController::class, 'uploadFile']);
        
        // Added: Route for candidates to download/view their own resume directly
        Route::get('/resume/download', [ResumeController::class, 'downloadMyResume']);

        Route::post('/jobs/{job}/apply', [ApplicationController::class, 'store']);
        Route::post('/jobs/{job}/save', [JobController::class, 'toggleSave']);
        Route::get('/saved-jobs', [JobController::class, 'savedJobs']);

        Route::get('/applications', [ApplicationController::class, 'index']);
        Route::get('/applications/{application}', [ApplicationController::class, 'show']);
    });

    // ---------- Employer ----------
    Route::middleware('role:employer')->group(function () {
        Route::post('/companies', [CompanyController::class, 'store']);
        Route::put('/companies/{company}', [CompanyController::class, 'update']);
        Route::post('/companies/{company}/logo', [CompanyController::class, 'uploadLogo']);
        Route::delete('/companies/{company}', [CompanyController::class, 'destroy']);

        Route::get('/my-jobs', [JobController::class, 'myJobs']);
        Route::post('/jobs', [JobController::class, 'store']);
        Route::put('/jobs/{job}', [JobController::class, 'update']);
        Route::delete('/jobs/{job}', [JobController::class, 'destroy']);

        Route::get('/jobs/{job}/applicants', [ApplicationController::class, 'forJob']);
        Route::put('/applications/{application}/status', [ApplicationController::class, 'updateStatus']);

        Route::post('/applications/{application}/interview', [InterviewController::class, 'store']);
        Route::put('/interviews/{interview}', [InterviewController::class, 'update']);
        Route::put('/interviews/{interview}/cancel', [InterviewController::class, 'cancel']);
    });

    // ---------- Admin ----------
    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index']);

        Route::get('/users', [AdminUserController::class, 'index']);
        Route::get('/users/{user}', [AdminUserController::class, 'show']);
        Route::put('/users/{user}/suspend', [AdminUserController::class, 'suspend']);
        Route::delete('/users/{user}', [AdminUserController::class, 'destroy']);

        Route::get('/jobs', [AdminJobController::class, 'index']);
        Route::delete('/jobs/{job}', [AdminJobController::class, 'destroy']);

        Route::get('/companies', [AdminCompanyController::class, 'index']);
        Route::delete('/companies/{company}', [AdminCompanyController::class, 'destroy']);
    });
});