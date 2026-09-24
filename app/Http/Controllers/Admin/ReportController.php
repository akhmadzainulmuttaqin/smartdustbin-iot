<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MaintenanceLog;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Display a listing of reports.
     */
    public function index()
    {
        $reports = MaintenanceLog::with(['device', 'reporter'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $activeReportsCount = MaintenanceLog::where('is_viewed', false)->count();
        return view('admin.reports.index', compact('reports', 'activeReportsCount'));
    }

    /**
     * Display the specified report.
     */
    public function show(MaintenanceLog $report)
    {
        if (!$report->is_viewed) {
            $report->update(['is_viewed' => true]);
        }
        $report->load(['device', 'reporter']);
        return view('admin.reports.show', compact('report'));
    }

    /**
     * Mark a report as resolved (optional functionality)
     */
    public function resolve(MaintenanceLog $report)
    {
        // Logic to mark as resolved could be added here
        // For now, it just demonstrates the controller's potential
        return redirect()->back()->with('success', 'Report marked as resolved.');
    }
}
