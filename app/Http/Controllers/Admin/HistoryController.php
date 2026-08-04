<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SensorData;
use App\Models\BinClearanceLog;
use App\Models\Task;
use App\Models\Device;
use App\Models\User;
use App\Models\AdminActivityLog;
use Illuminate\Http\Request;

class HistoryController extends Controller
{
    public function index()
    {
        $totalDevices = Device::count();
        $activeDevices = Device::where('status', 'active')->count();
        $completedTasksCount = Task::where('status', 'completed')->count();

        return view('admin.history.index', compact('totalDevices', 'activeDevices', 'completedTasksCount'));
    }

    public function collectionRecords(Request $request)
    {
        $clearanceQuery = BinClearanceLog::query();
        $taskQuery = Task::query()->where('status', 'completed');

        if ($request->filled('device_id')) {
            $clearanceQuery->where('device_id', $request->device_id);
            $taskQuery->where('device_id', $request->device_id);
        }

        if ($request->filled('staff_id')) {
            $clearanceQuery->where('cleared_by', $request->staff_id);
            $taskQuery->where('assigned_to', $request->staff_id);
        }

        if ($request->filled('date')) {
            $clearanceQuery->whereDate('cleared_at', $request->date);
            $taskQuery->whereDate('updated_at', $request->date);
        }

        // Get clearance records
        $clearanceRecords = $clearanceQuery->with(['device', 'clearedBy'])->get();
        
        // Get completed tasks
        $completedTasks = $taskQuery->with(['device', 'assignee'])->get();

        // Merge and sort by date
        $allRecords = collect();
        
        foreach ($clearanceRecords as $record) {
            $allRecords->push([
                'type' => 'clearance',
                'id' => $record->id,
                'device' => $record->device,
                'device_name' => $record->device->name ?? 'Unknown',
                'location' => $record->device->location ?? 'Global',
                'staff' => $record->clearedBy,
                'staff_name' => $record->clearedBy->name ?? 'System',
                'weight' => $record->waste_weight,
                'date' => $record->cleared_at,
                'time' => $record->cleared_at,
                'details' => $record->notes ?? 'Standard clearance operation.',
                'notes' => $record->notes,
                'original' => $record
            ]);
        }
        
        foreach ($completedTasks as $task) {
            $allRecords->push([
                'type' => 'task',
                'id' => $task->id,
                'device' => $task->device,
                'device_name' => $task->device->name ?? 'Unknown',
                'location' => $task->device->location ?? 'Global',
                'staff' => $task->assignee,
                'staff_name' => $task->assignee->name ?? 'System',
                'title' => $task->title,
                'date' => $task->updated_at,
                'time' => $task->updated_at,
                'details' => $task->title . ': ' . $task->description,
                'notes' => $task->description,
                'original' => $task
            ]);
        }

        // Sort by date and manually paginate
        $sorted = $allRecords->sortByDesc('date')->values();
        $page = request()->get('page', 1);
        $perPage = 20;
        $records = $sorted->slice(($page - 1) * $perPage, $perPage);
        
        // Create a paginator instance
        $records = new \Illuminate\Pagination\LengthAwarePaginator(
            $records->values(),
            $sorted->count(),
            $perPage,
            $page,
            ['path' => route('admin.history.collection-records')]
        );
        
        $devices = Device::all();
        $staff = User::where('role', 'staff')->get();

        // Calculate stats
        $totalWaste = BinClearanceLog::sum('waste_weight');
        $activeStaff = User::where('role', 'staff')->count();
        $thisMonthCollections = BinClearanceLog::whereMonth('cleared_at', date('m'))
                                              ->whereYear('cleared_at', date('Y'))
                                              ->count();
        $completedTasksCount = Task::where('status', 'completed')->whereMonth('updated_at', date('m'))->whereYear('updated_at', date('Y'))->count();

        return view('admin.history.collection-records', compact('records', 'devices', 'staff', 'totalWaste', 'activeStaff', 'thisMonthCollections', 'completedTasksCount'));
    }

    public function adminActivities(Request $request)
    {
        $query = AdminActivityLog::with('user');

        // Filter by activity type
        if ($request->filled('activity_type')) {
            $query->byActivityType($request->activity_type);
        }

        // Filter by entity type
        if ($request->filled('entity_type')) {
            $query->byEntityType($request->entity_type);
        }

        // Filter by user
        if ($request->filled('user_id')) {
            $query->byUser($request->user_id);
        }

        // Filter by date range
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59'
            ]);
        }

        $activities = $query->orderBy('created_at', 'desc')->paginate(25);
        
        // Get filter options
        $admins = User::where('role', 'admin')->get();
        $activityTypes = [
            'device_created' => 'Device Created',
            'device_updated' => 'Device Updated',
            'device_deleted' => 'Device Deleted',
            'user_created' => 'User Created',
            'user_updated' => 'User Updated',
            'user_deleted' => 'User Deleted',
            'config_changed' => 'System Configuration Changed',
        ];
        $entityTypes = [
            'device' => 'Device',
            'user' => 'User',
            'system' => 'System',
        ];

        $totalDevices = Device::count();
        $activeDevices = Device::where('status', 'active')->count();

        return view('admin.history.admin-activities', compact(
            'activities',
            'admins',
            'activityTypes',
            'entityTypes',
            'totalDevices',
            'activeDevices'
        ));
    }
}
