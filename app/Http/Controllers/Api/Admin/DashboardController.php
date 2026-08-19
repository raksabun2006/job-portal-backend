<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Services\ReportService;
use OpenApi\Attributes as OA;

class DashboardController extends Controller
{
    public function __construct(private ReportService $reportService)
    {
    }

    #[OA\Get(
        path: '/api/admin/dashboard',
        summary: 'Get admin dashboard statistics',
        tags: ['Admin - Dashboard'],
        security: [['bearerAuth' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Dashboard statistics'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden'),
        ]
    )]
    public function index()
    {
        return response()->json($this->reportService->dashboardStats());
    }
}
