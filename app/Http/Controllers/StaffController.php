<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\Schedule;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class StaffController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Staff dashboard - show assigned tasks and bin status
     */
    public function dashboard()
    {
        $user = Auth::user();
        
        // Get admin-assigned tasks (not completed)
        $adminTasks = Task::where('assigned_to', $user->id)
            ->where('task_source', 'admin')
            ->active()
            ->orderBy('created_at', 'desc')
            ->get();

        // Fallback: Ensure any bin currently >= 80% has an active task for this staff member
        // This handles cases where a staff member was added while a bin was already full,
        // or if the sensor was triggered but the task didn't reach this specific user.
        $fullDevices = Device::where('capacity', '>=', 80)->get();
        foreach ($fullDevices as $device) {
            $existingTask = Task::where('assigned_to', $user->id)
                ->where('device_id', $device->id)
                ->where('task_source', 'device')
                ->active()
                ->exists();
            
            if (!$existingTask) {
                Task::create([
                    'title' => "Empty {$device->name} - Capacity at {$device->capacity}%",
                    'description' => "The dustbin '{$device->name}' at {$device->location} has reached {$device->capacity}% capacity. Please empty it as soon as possible.",
                    'device_id' => $device->id,
                    'assigned_to' => $user->id,
                    'status' => 'pending',
                    'task_source' => 'device',
                    'company_id' => $user->company_id, // Explicitly set company context
                ]);
            }
        }

        // Get device-triggered tasks (not completed)
        $deviceTasks = Task::where('assigned_to', $user->id)
            ->where('task_source', 'device')
            ->active()
            ->orderBy('created_at', 'desc')
            ->get();

        // Combine for backward compatibility
        $assignedTasks = $adminTasks->merge($deviceTasks);

        // Get assigned schedules
        $schedules = Schedule::where('assigned_to', $user->id)
            ->orderBy('date', 'desc')
            ->get();

        // Get all devices for status overview
        $devices = Device::all();
        $totalDevices = $devices->count();
        $activeDevices = $devices->where('status', 'active')->count();
        $fullBins = $devices->where('capacity', '>=', 80)->count();

        return view('staff.dashboard', compact('adminTasks', 'deviceTasks', 'assignedTasks', 'schedules', 'totalDevices', 'activeDevices', 'fullBins', 'devices'));
    }

    /**
     * View assigned cleaning schedules
     */
    public function schedules()
    {
        $user = Auth::user();
        $schedules = Schedule::where('assigned_to', $user->id)
            ->where('active', true)
            ->with('device')
            ->orderBy('date', 'asc')
            ->paginate(10);

        return view('staff.schedules', compact('schedules'));
    }

    public function updateScheduleStatus(Request $request, Schedule $schedule)
    {
        abort_unless((int) $schedule->assigned_to === (int) $request->user()->id && $schedule->active, 403);
        $data = $request->validate(['status' => 'required|in:Scheduled,In Progress,Completed']);
        $schedule->update($data);
        return redirect()->route('staff.schedules')->with('success', 'Schedule status updated.');
    }

    /**
     * View own staff profile
     */
    public function profile()
    {
        $user = Auth::user();
        return view('staff.profile.show', compact('user'));
    }

    /**
     * Edit own staff profile
     */
    public function editProfile()
    {
        $user = Auth::user();
        return view('staff.profile.edit', compact('user'));
    }

    /**
     * Update own staff profile
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        if ($request->has('phone') && !$request->filled('phone_number')) {
            $request->merge(['phone_number' => $request->input('phone')]);
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone_number' => 'nullable|string|max:20',
            'telegram_chat_id' => 'nullable|string|max:255',
        ]);


        $user->update($data);
        return redirect()->route('staff.profile')->with('success', 'Profile updated successfully.');
    }

    /**
     * Update task status (pending -> in_progress -> completed)
     */
    public function updateTaskStatus(Request $request, Task $task)
    {
        $user = Auth::user();

        // Check if task is assigned to current staff
        if ($task->assigned_to !== $user->id) {
            return redirect()->back()->with('error', 'You do not have permission to do this.');
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,in_progress,completed',
            'proof_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        $data = ['status' => $validated['status']];

        // Handle proof image upload
        if ($request->hasFile('proof_image')) {
            // Delete old image if exists
            if ($task->proof_image && \Storage::disk('public')->exists($task->proof_image)) {
                \Storage::disk('public')->delete($task->proof_image);
            }
            
            // Store new image
            $path = $request->file('proof_image')->store('task-proofs', 'public');
            $data['proof_image'] = $path;
        }

        $task->update($data);
        return redirect()->back()->with('success', 'Task status updated.' . ($request->hasFile('proof_image') ? ' Proof image uploaded.' : ''));
    }

    /**
     * Change current staff user's password.
     */
    public function changePassword(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if (!Hash::check($data['current_password'], $user->password)) {
            return redirect()->back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->password = Hash::make($data['password']);
        $user->save();

        return redirect()->back()->with('success', 'Password updated successfully.');
    }

    /**
     * View work history - completed tasks and schedules
     */
    public function history()
    {
        $user = Auth::user();
        
        // Get completed tasks
        $completedTasks = Task::where('assigned_to', $user->id)
            ->where('status', 'completed')
            ->orderBy('updated_at', 'desc')
            ->paginate(15);

        // Get completed schedules
        $completedSchedules = Schedule::where('assigned_to', $user->id)
            ->whereIn('status', ['Completed', 'completed'])
            ->orderBy('date', 'desc')
            ->get();

        return view('staff.history', compact('completedTasks', 'completedSchedules'));
    }
    /**
     * Show report form
     */
    public function report()
    {
        $devices = Device::all();
        return view('staff.report', compact('devices'));
    }

    /**
     * Store report and update device status
     */
    public function storeReport(Request $request)
    {
        $validated = $request->validate([
            'device_id' => ['required', Rule::exists('devices', 'id')->where('company_id', $request->user()->company_id)],
            'problem_category' => 'required|in:Sensor,Battery,Physical,Offline',
            'evidence_image' => 'required|image|mimes:jpeg,png,jpg|max:5120',
            'staff_review' => 'required|string',
        ]);

        $device = Device::findOrFail($validated['device_id']);
        $imagePath = $request->file('evidence_image')->store('maintenance-evidence', 'public');
        try {
            DB::transaction(function () use ($device, $validated, $imagePath) {
                $device->update(['status' => 'maintenance']);
                \App\Models\MaintenanceLog::create([
                    'device_id' => $validated['device_id'],
                    'reporter_id' => Auth::id(),
                    'problem_category' => $validated['problem_category'],
                    'description' => $validated['staff_review'],
                    'evidence_image_path' => $imagePath,
                ]);
            });
        } catch (\Throwable $exception) {
            Storage::disk('public')->delete($imagePath);
            throw $exception;
        }

        return redirect()->route('staff.report')->with('success', 'Report submitted successfully. Device status updated to Maintenance.');
    }
}
