<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\WasteReport;
use App\Services\AnalyticsService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class AnalyticsController extends Controller
{
    protected $analyticsService;

    public function __construct(AnalyticsService $analyticsService)
    {
        $this->middleware(['auth', 'role:admin|super_admin']);
        $this->analyticsService = $analyticsService;
    }

    public function index()
    {
        $startDate = Carbon::now()->subDays(30);
        $endDate = Carbon::now();

        return view('admin.analytics.index', [
            'totalDevices' => Device::count(),
            'activeDevices' => Device::where('status', 'active')->count(),
            'avgCapacity' => Device::where('status', 'active')->avg('capacity') ?? 0,
            'areas' => $this->analyticsService->getAreas(),
            'capacityData' => $this->analyticsService->getCapacityByArea(7),
            'startDate' => $startDate,
            'endDate' => $endDate,
        ]);
    }

    public function getFillingSpeedByArea(Request $request)
    {
        $request->validate(['days' => 'sometimes|integer|min:1|max:365', 'area' => 'nullable|string|max:255']);
        $days = (int) $request->get('days', 7);
        $area = $request->get('area');

        return response()->json(
            $this->analyticsService->getFillingSpeedByArea($days, $area)
        );
    }

    public function getCapacityByArea(Request $request)
    {
        $request->validate(['days' => 'sometimes|integer|min:1|max:365', 'area' => 'nullable|string|max:255']);
        $days = (int) $request->get('days', 7);

        return response()->json(
            $this->analyticsService->getCapacityByArea($days)
        );
    }

    public function getWasteReportSummary(Request $request)
    {
        $request->validate(['days' => 'sometimes|integer|min:1|max:365', 'area' => 'nullable|string|max:255']);
        $days = (int) $request->get('days', 7);

        return response()->json(
            $this->analyticsService->getWasteReportSummary($days)
        );
    }

    public function getDeviceAnalytics(Request $request)
    {
        $request->validate(['days' => 'sometimes|integer|min:1|max:365', 'area' => 'nullable|string|max:255']);
        $days = (int) $request->get('days', 7);
        $area = $request->get('area');

        return response()->json(
            $this->analyticsService->getDeviceAnalytics($days, $area)
        );
    }

    public function getFillingTrend(Request $request)
    {
        $request->validate(['days' => 'sometimes|integer|min:1|max:365', 'area' => 'nullable|string|max:255']);
        $days = (int) $request->get('days', 7);
        $area = $request->get('area');

        return response()->json(
            $this->analyticsService->getFillingTrend($days, $area)
        );
    }

    public function exportAnalytics(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date_format:Y-m-d',
            'end_date' => ['nullable', 'date_format:Y-m-d', ...($request->filled('start_date') ? ['after_or_equal:start_date'] : [])],
            'area' => 'nullable|string|max:255',
        ]);
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        $area = $request->get('area');

        $query = WasteReport::with('device')->whereHas('device');

        if ($startDate) {
            $query->where('reported_at', '>=', Carbon::parse($startDate)->startOfDay());
        }

        if ($endDate) {
            $query->where('reported_at', '<=', Carbon::parse($endDate)->endOfDay());
        }

        if ($area) {
            $query->where('area', $area);
        }

        $reports = $query->orderBy('reported_at', 'desc')->get();

        // Calculate summary stats
        $stats = [
            'total_reports' => $reports->count(),
            'avg_capacity' => round($reports->avg('capacity_level') ?? 0, 1),
            'max_capacity' => round($reports->max('capacity_level') ?? 0, 1),
            'avg_fill_speed' => round($reports->avg('fill_speed') ?? 0, 2),
            'max_fill_speed' => round($reports->max('fill_speed') ?? 0, 2),
            'most_active_area' => $reports->groupBy('area')->map->count()->sortDesc()->keys()->first() ?? 'N/A',
        ];

        // Group by area for more analytics in PDF
        $areaSummaries = $reports->groupBy('area')->map(function ($group) {
            return [
                'count' => $group->count(),
                'avg_capacity' => round($group->avg('capacity_level'), 1),
                'max_fill_speed' => round($group->max('fill_speed'), 2),
            ];
        });

        $company = auth()->user()->company ?? null;

        $pdf = Pdf::loadView('admin.analytics.pdf_report', [
            'reports' => $reports,
            'stats' => $stats,
            'areaSummaries' => $areaSummaries,
            'startDate' => $startDate ? Carbon::parse($startDate) : null,
            'endDate' => $endDate ? Carbon::parse($endDate) : null,
            'area' => $area,
            'company' => $company,
        ]);

        return $pdf->download('Waste_Analytics_Report_' . now()->format('Ymd_His') . '.pdf');
    }
}
