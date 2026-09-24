<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\Building;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;

class DeviceController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin|super_admin']);
    }

    public function index()
    {
        $devices = Device::orderBy('id', 'desc')->paginate(15);
        return view('admin.devices.index', compact('devices'));
    }

    public function show(Device $device)
    {
        return view('admin.resource-details', [
            'title' => $device->name,
            'resource' => 'devices',
            'record' => $device,
            'details' => [
                'Serial number' => $device->serial_number,
                'Location' => $device->location,
                'Floor' => $device->floor,
                'Status' => ucfirst($device->status),
                'Capacity' => $device->capacity.'%',
                'Last seen' => $device->last_seen?->format('d M Y, H:i') ?? 'Never',
            ],
        ]);
    }

    public function create()
    {
        $buildings = Building::where('status', 'active')->orderBy('name')->get();
        return view('admin.devices.create', compact('buildings'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'serial_number' => 'nullable|string|unique:devices,serial_number',
            'location' => 'nullable|string|max:255',
            'floor' => 'nullable|string|max:50',
            'status' => 'required|in:active,inactive,maintenance',
        ]);

        $device = Device::create($data);
        
        // Log the device creation activity
        ActivityLogger::logDeviceCreated($data, $device->id);
        
        return redirect()->route('admin.devices.index')->with('success', 'Device added.');
    }

    public function edit(Device $device)
    {
        $buildings = Building::where('status', 'active')->orderBy('name')->get();
        return view('admin.devices.edit', compact('device', 'buildings'));
    }

    public function update(Request $request, Device $device)
    {
        $oldData = $device->attributesToArray();
        
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'serial_number' => 'nullable|string|unique:devices,serial_number,'.$device->id,
            'location' => 'nullable|string|max:255',
            'floor' => 'nullable|string|max:50',
            'status' => 'required|in:active,inactive,maintenance',
        ]);

        $device->update($data);
        
        // Log the device update activity
        ActivityLogger::logDeviceUpdated($device, $oldData, $data);
        
        return redirect()->route('admin.devices.index')->with('success', 'Device updated.');
    }

    public function destroy(Device $device)
    {
        // Log the device deletion activity before deleting
        ActivityLogger::logDeviceDeleted($device);
        
        $device->delete();
        return redirect()->route('admin.devices.index')->with('success', 'Device deleted.');
    }
}
