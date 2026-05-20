<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function __construct(private ReportService $reportService) {}

    public function index()
    {
        $userId = (string) Auth::id();
        $reports = Report::where('user_id', $userId)
            ->orderBy('generated_at', 'desc')
            ->get();

        return view('reports.index', compact('reports'));
    }

    public function soilHealth(Request $request)
    {
        $userId = (string) Auth::id();
        $dateRange = [
            'from' => $request->get('from', now()->subMonths(3)->format('Y-m-d')),
            'to'   => $request->get('to', now()->format('Y-m-d')),
        ];

        $report = $this->reportService->generateSoilHealthReport($userId, $dateRange);

        return view('reports.soil_health', compact('report', 'dateRange'));
    }

    public function fertilizerUsage(Request $request)
    {
        $userId = (string) Auth::id();
        $dateRange = [
            'from' => $request->get('from', now()->subMonths(3)->format('Y-m-d')),
            'to'   => $request->get('to', now()->format('Y-m-d')),
        ];

        $report = $this->reportService->generateFertilizerUsageReport($userId, $dateRange);

        return view('reports.fertilizer_usage', compact('report', 'dateRange'));
    }

    public function yieldImprovement(Request $request)
    {
        $userId = (string) Auth::id();
        $dateRange = [
            'from' => $request->get('from', now()->subMonths(3)->format('Y-m-d')),
            'to'   => $request->get('to', now()->format('Y-m-d')),
        ];

        $report = $this->reportService->generateYieldImprovementReport($userId, $dateRange);

        return view('reports.yield_improvement', compact('report', 'dateRange'));
    }

    public function export(string $id, string $format)
    {
        $report = Report::where('_id', $id)
            ->where('user_id', (string) Auth::id())
            ->firstOrFail();

        if ($format === 'json') {
            return response()->json($report->data)
                ->header('Content-Disposition', "attachment; filename=report-{$id}.json");
        }

        return redirect()->route('reports.index')->with('error', 'Format not supported.');
    }
}
