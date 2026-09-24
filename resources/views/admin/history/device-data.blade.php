@extends('layouts.admin')

@section('admin_content')
<div class="p-2">
    <div class="mb-4">
        <h3 class="fw-bold text-dark mb-1">Device Data</h3>
        <p class="text-muted">View bin distance readings and fill status from the sensor.</p>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white border-0 py-3">
            <div class="row align-items-center">
                <div class="col">
                    <h5 class="fw-bold m-0"><i class="bi bi-funnel text-primary me-2"></i>Filter Sensor Data</h5>
                </div>
            </div>
        </div>
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <label for="device_id" class="form-label">Device</label>
                    <select name="device_id" id="device_id" class="form-select">
                        <option value="">All Devices</option>
                        @foreach($devices as $device)
                            <option value="{{ $device->id }}" {{ request('device_id') == $device->id ? 'selected' : '' }}>
                                {{ $device->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="date" class="form-label">Date</label>
                    <input type="date" name="date" id="date" class="form-control" value="{{ request('date') }}">
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2 w-50">
                        <i class="bi bi-search me-1"></i>Filter
                    </button>
                    <a href="{{ route('admin.history.device-data') }}" class="btn btn-secondary w-50">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white border-0 py-3">
            <h5 class="fw-bold m-0"><i class="bi bi-cpu text-info me-2"></i>Sensor Readings</h5>
        </div>
        <div class="card-body p-0">
            @if($sensorData->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Device</th>
                                <th>Distance (cm)</th>
                                <th>Status</th>
                                <th>Recorded At</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sensorData as $data)
                                <tr>
                                    <td>
                                        <span class="fw-semibold">{{ $data->device->name ?? 'N/A' }}</span>
                                        <br>
                                        <small class="text-muted">{{ $data->device->serial_number ?? 'N/A' }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-info-subtle text-info">{{ $data->distance ?? 0 }} cm</span>
                                    </td>
                                    <td>
                                        @if($data->status === 'full')
                                            <span class="badge bg-danger-subtle text-danger">Full</span>
                                        @elseif($data->status === 'half')
                                            <span class="badge bg-warning-subtle text-warning">Half-Full</span>
                                        @else
                                            <span class="badge bg-success-subtle text-success">Empty</span>
                                        @endif
                                    </td>
                                    <td>
                                        <small>{{ $data->created_at->format('M d, Y H:i') }}</small>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="card-footer bg-white border-top py-3">
                    {{ $sensorData->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-inbox text-muted" style="font-size: 2.5rem;"></i>
                    <p class="text-muted mt-3">No sensor data found.</p>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    .table-hover tbody tr:hover {
        background-color: rgba(59, 130, 246, 0.05);
    }
</style>
@endsection
