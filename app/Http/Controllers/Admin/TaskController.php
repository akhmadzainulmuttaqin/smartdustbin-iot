<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\Device;
use App\Models\User;
use App\Models\Building;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TaskController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin|super_admin']);
    }

    public function index()
    {
        $tasks = Task::with('device', 'assignee')->orderBy('id', 'desc')->paginate(15);
        return view('admin.tasks.index', compact('tasks'));
    }

    public function show(Task $task)
    {
        $task->load(['device', 'assignee']);

        return view('admin.resource-details', [
            'title' => $task->title,
            'resource' => 'tasks',
            'record' => $task,
            'details' => [
                'Description' => $task->description,
                'Location' => $task->location ?? $task->device?->location,
                'Device' => $task->device?->name,
                'Assigned to' => $task->assignee?->name ?? 'Unassigned',
                'Status' => ucwords(str_replace('_', ' ', $task->status)),
                'Scheduled at' => $task->scheduled_at?->format('d M Y, H:i') ?? 'Not scheduled',
            ],
        ]);
    }

    public function create()
    {
        $devices = Device::all();
        $staff = User::where('role', 'staff')->get();
        $buildings = Building::where('status', 'active')->orderBy('name')->get();
        return view('admin.tasks.create', compact('devices', 'staff', 'buildings'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'location' => 'nullable|string|max:255',
            'assigned_to' => ['nullable', Rule::exists('users', 'id')->where('company_id', $request->user()->company_id)->where('role', 'staff')],
            'device_id' => ['nullable', Rule::exists('devices', 'id')->where('company_id', $request->user()->company_id)],
            'scheduled_at' => 'nullable|date_format:Y-m-d\TH:i',
            'status' => 'required|in:pending,in_progress,in-progress,completed,cancelled',
        ]);

        // Convert datetime-local format to Y-m-d H:i
        if (!empty($data['scheduled_at'])) {
            $data['scheduled_at'] = str_replace('T', ' ', $data['scheduled_at']);
        }

        Task::create($data);
        return redirect()->route('admin.tasks.index')->with('success', 'Task created.');
    }

    public function edit(Task $task)
    {
        $devices = Device::all();
        $staff = User::where('role', 'staff')->get();
        $buildings = Building::where('status', 'active')->orderBy('name')->get();
        return view('admin.tasks.edit', compact('task', 'devices', 'staff', 'buildings'));
    }

    public function update(Request $request, Task $task)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'location' => 'nullable|string|max:255',
            'assigned_to' => ['nullable', Rule::exists('users', 'id')->where('company_id', $request->user()->company_id)->where('role', 'staff')],
            'device_id' => ['nullable', Rule::exists('devices', 'id')->where('company_id', $request->user()->company_id)],
            'scheduled_at' => 'nullable|date_format:Y-m-d\TH:i',
            'status' => 'required|in:pending,in_progress,in-progress,completed,cancelled',
        ]);

        // Convert datetime-local format to Y-m-d H:i
        if (!empty($data['scheduled_at'])) {
            $data['scheduled_at'] = str_replace('T', ' ', $data['scheduled_at']);
        }

        $task->update($data);
        return redirect()->route('admin.tasks.index')->with('success', 'Task updated.');
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->route('admin.tasks.index')->with('success', 'Task deleted.');
    }
}
