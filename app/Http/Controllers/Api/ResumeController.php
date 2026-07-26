<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreResumeRequest;
use App\Http\Resources\ResumeResource;
use App\Models\Resume;
use App\Services\ResumeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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

    public function download(Resume $resume)
    {
        $this->authorize('view', $resume); // define via Gate or simple owner/employer check
        abort_unless($resume->file, 404);

        return Storage::disk('local')->download($resume->file);
    }
}
