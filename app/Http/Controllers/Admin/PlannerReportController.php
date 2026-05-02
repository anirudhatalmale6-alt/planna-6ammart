<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\PlannerOpsReportService;
use Illuminate\Http\Request;

class PlannerReportController extends Controller
{
    public function index(Request $request, PlannerOpsReportService $reportService)
    {
        return view('admin-views.planner-report.index', $reportService->adminReport($request->only(['planner_id', 'event_type', 'date_from', 'date_to'])));
    }
}