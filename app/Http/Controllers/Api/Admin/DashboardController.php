<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Services\ReportService;

class DashboardController extends Controller
{
    public function __construct(private ReportService $reportService)
    {
    }

    public function index()
    {
        return response()->json($this->reportService->dashboardStats());
    }
}
