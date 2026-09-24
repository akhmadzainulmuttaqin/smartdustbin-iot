<?php

namespace App\Http\Controllers\API;

use App\Events\DustbinFull;
use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\SensorData;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;

class SensorDataController extends Controller
{
    /**
     * Receive sensor data from ESP32
     */
    public function store(Request $request)
    {
        try {
            // Validate incoming data
            $validated = $request->validate([
                'serial_number' => 'required|string',
                'capacity_level' => 'required|numeric|min:0|max:100',
            ]);

            // Find device by serial number
            $device = Device::where('serial_number', $validated['serial_number'])->first();
            
            if (!$device) {
                return response()->json([
                    'success' => false,
                    'message' => 'Device not registered',
                ], 404);
            }

            // Create sensor data record
            $sensorData = SensorData::create([
                'device_id' => $device->id,
                'capacity_level' => $validated['capacity_level'],
            ]);

            // Update device capacity and last_seen
            $device->update([
                'capacity' => $validated['capacity_level'],
                'last_seen' => now()
            ]);

            // Check if capacity is >= 80% and send notification if not already sent
            if ($validated['capacity_level'] >= 80 && !$device->capacity_alert_sent) {
                // Dispatch event to send notifications
                DustbinFull::dispatch($device);
                
                // Mark that alert has been sent
                $device->update(['capacity_alert_sent' => true]);

                // Auto-create device-triggered tasks for all active staff
                $this->createDeviceTask($device);
                
            } elseif ($validated['capacity_level'] < 80 && $device->capacity_alert_sent) {
                // Reset alert flag when capacity drops below 80%
                $device->update(['capacity_alert_sent' => false]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Data received successfully',
                'data' => $sensorData
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $e->errors()
            ], 422);
        }
    }

    /**
     * Get latest sensor data for a device
     */
    public function getLatest(Device $device)
    {
        $sensorData = $device->sensorData()->latest()->first();

        if (!$sensorData) {
            return response()->json([
                'success' => false,
                'message' => 'No data found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $sensorData
        ]);
    }

    /**
     * Get sensor data history
     */
    public function getHistory(Device $device, Request $request)
    {
        $validated = $request->validate([
            'limit' => 'sometimes|integer|min:1|max:1000',
            'days' => 'sometimes|integer|min:1|max:365',
        ]);
        $limit = $validated['limit'] ?? 100;
        $days = $validated['days'] ?? 30;

        $sensorData = $device->sensorData()
            ->where('created_at', '>=', now()->subDays($days))
            ->latest()
            ->limit($limit)
            ->get();

        return response()->json([
            'success' => true,
            'count' => $sensorData->count(),
            'data' => $sensorData
        ]);
    }

    /**
     * Get all devices with latest sensor data for live updates
     */
    public function getLiveDevices()
    {
        $devices = Device::all()->map(function ($device) {
            $status = $device->status;
            
            // If status is active but hasn't been seen for more than 2 minutes, mark as offline
            if ($status === 'active' && (!$device->last_seen || $device->last_seen->diffInMinutes(now()) >= 2)) {
                $status = 'offline';
            }

            return [
                'id' => $device->id,
                'name' => $device->name,
                'location' => $device->location,
                'status' => $status,
                'capacity' => $device->capacity,
                'updated_at' => $device->updated_at->diffForHumans(null, true),
                'last_seen' => $device->last_seen ? $device->last_seen->diffForHumans(null, true) : 'Never',
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $devices
        ]);
    }

    /**
     * Create device-triggered tasks for staff when bin capacity is 80-100%
     */
    private function createDeviceTask(Device $device)
    {
        try {
            // Get staff members belonging to the same company as the device
            $staffMembers = User::where('role', 'staff')
                ->where('company_id', $device->company_id)
                ->get();

            // Create a task for each staff member in this company if no active device task exists for them
            $floorStr = $device->floor ? " (Floor: {$device->floor})" : "";
            $building = \App\Models\Building::where('name', $device->location)
                ->when($device->floor, function ($q) use ($device) {
                    $q->where('floor', $device->floor);
                })->first();
            $descStr = ($building && $building->description) ? " [Details: {$building->description}]" : "";

            foreach ($staffMembers as $staff) {
                // Check if there's already an active device task for this staff from this device
                $existingTask = Task::where('assigned_to', $staff->id)
                    ->where('device_id', $device->id)
                    ->where('task_source', 'device')
                    ->active()
                    ->exists();

                // Only create if no active task exists for this staff member
                if (!$existingTask) {
                    Task::create([
                        'title' => "Empty {$device->name} - Capacity at {$device->capacity}%",
                        'description' => "The dustbin '{$device->name}' at {$device->location}{$floorStr} has reached {$device->capacity}% capacity. Please empty it as soon as possible.{$descStr}",
                        'location' => $device->location . ($device->floor ? ' - ' . $device->floor : ''),
                        'device_id' => $device->id,
                        'assigned_to' => $staff->id,
                        'status' => 'pending',
                        'task_source' => 'device',
                        'company_id' => $device->company_id, // Ensure company_id is preserved
                    ]);
                }
            }
        } catch (\Exception $e) {
            // Log the error but don't fail the sensor data response
            \Log::error('Error creating device tasks for device ' . $device->id . ': ' . $e->getMessage());
        }
    }
}
