<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreResumeRequest;
use App\Http\Resources\ResumeResource;
use App\Models\Resume;
use App\Services\ResumeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // <--- ត្រូវដាក់នៅត្រង់នេះ

class ResumeController extends Controller
{
    public function __construct(private ResumeService $resumeService)
    {
    }

    public function show(Request $request)
    {
        $resume = $request->user()->resume;

        return $resume ? new ResumeResource($resume) : response()->json(null);
    }

    public function store(StoreResumeRequest $request)
    {
        $resume = $this->resumeService->upsert($request->user(), $request->validated());

        return new ResumeResource($resume);
    }

    public function uploadFile(Request $request)
    {
        $request->validate(['file' => ['required', 'file', 'mimes:pdf', 'max:5120']]);

        $resume = $this->resumeService->uploadFile($request->user(), $request->file('file'));

        return new ResumeResource($resume);
    }

    public function download(Request $request, Resume $resume)
    {
        if ($request->user()->id !== $resume->user_id) {
            abort(403, 'Unauthorized action.');
        }

        abort_unless($resume->file, 404, 'Resume file not found.');

        return Storage::disk('local')->download($resume->file);
    }

    public function downloadMyResume(Request $request)
{
    // ប្រសិនបើ request ផ្ញើ token តាម Query parameter
    if ($token = $request->query('token')) {
        $user = \Laravel\Sanctum\PersonalAccessToken::findToken($token)?->tokenable;
        if ($user) {
            auth()->setUser($user);
        }
    }

    $user = $request->user();

    if (!$user || !$user->resume || !$user->resume->file) {
        return response()->json(['message' => 'Resume file not found.'], 404);
    }

    $disk = Storage::disk('local')->exists($user->resume->file) ? 'local' : 'public';

    return Storage::disk($disk)->download($user->resume->file);
}
}