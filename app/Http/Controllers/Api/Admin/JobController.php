<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\JobResource;
use App\Models\JobPost;
use Illuminate\Http\Request;

class JobController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/admin/jobs",
     *     summary="List all jobs (admin)",
     *     tags={"Admin - Jobs"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="status", in="query", @OA\Schema(type="string", enum={"draft", "published", "closed"})),
     *     @OA\Response(
     *         response=200,
     *         description="Paginated list of jobs",
     *         @OA\JsonContent(
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Job"))
     *         )
     *     ),
     *     @OA\Response(response=401, description="Unauthenticated"),
     *     @OA\Response(response=403, description="Forbidden")
     * )
     */
    public function index(Request $request)
    {
        $jobs = JobPost::with('company')
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->latest()
            ->paginate(20);

        return JobResource::collection($jobs);
    }

    /**
     * @OA\Delete(
     *     path="/api/admin/jobs/{job}",
     *     summary="Remove a job (admin)",
     *     tags={"Admin - Jobs"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="job", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(
     *         response=200,
     *         description="Job removed",
     *         @OA\JsonContent(@OA\Property(property="message", type="string", example="Job removed."))
     *     ),
     *     @OA\Response(response=401, description="Unauthenticated"),
     *     @OA\Response(response=403, description="Forbidden")
     * )
     */
    public function destroy(JobPost $job)
    {
        $job->delete();

        return response()->json(['message' => 'Job removed.']);
    }
}
