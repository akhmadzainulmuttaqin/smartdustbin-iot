<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use App\Models\Device;
use App\Models\User;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin|system_admin']);
    }

    public function index()
    {
        $schedules = Schedule::with('device', 'assignee')->orderBy('id', 'desc')->paginate(15);
        return view('admin.schedules.index', compact('schedules'));
    }

    public function create()
    {
        $devices = Device::all();
        $staff = User::where('role', 'staff')->get();
        return view('admin.schedules.create', compact('devices', 'staff'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'device_id' => 'required|exists:devices,id',
            'day_of_week' => 'nullable|string|max:50',
            'date' => 'nullable|date',
            'time' => 'nullable|date_format:H:i',
            'assigned_to' => 'nullable|exists:users,id',
            'priority' => 'required|in:Normal,Urgent',
            'status' => 'required|in:Scheduled,In Progress,Completed',
            'active' => 'required|boolean',
        ]);

        Schedule::create($data);
        return redirect()->route('admin.schedules.index')->with('success', 'Schedule created.');
    }

    public function edit(Schedule $schedule)
    {
        $devices = Device::all();
        $staff = User::where('role', 'staff')->get();
        return view('admin.schedules.edit', compact('schedule', 'devices', 'staff'));
    }

    public function update(Request $request, Schedule $schedule)
    {
        $data = $request->validate([
            'device_id' => 'required|exists:devices,id',
            'day_of_week' => 'nullable|string|max:50',
            'date' => 'nullable|date',
            'time' => 'nullable|date_format:H:i',
            'assigned_to' => 'nullable|exists:users,id',
            'priority' => 'required|in:Normal,Urgent',
            'status' => 'required|in:Scheduled,In Progress,Completed',
            'active' => 'required|boolean',
        ]);

        $schedule->update($data);
        return redirect()->route('admin.schedules.index')->with('success', 'Schedule updated.');
    }

    public function destroy(Schedule $schedule)
    {
        $schedule->delete();
        return redirect()->route('admin.schedules.index')->with('success', 'Schedule deleted.');
    }
}
