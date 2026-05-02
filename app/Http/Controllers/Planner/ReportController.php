<?php

namespace App\Http\Controllers\Planner;

use App\Http\Controllers\Controller;
use App\Services\PlannerOpsReportService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request, PlannerOpsReportService $reportService)
    {
        $planner = auth('planner')->user();
        $report = $reportService->plannerReport($planner, $request->only(['event_type', 'date_from', 'date_to']));

        return view('planner-views.reports.index', $report + [
            'planner' => $planner,
        ]);
    }
}