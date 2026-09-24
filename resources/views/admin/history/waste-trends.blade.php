@extends('layouts.admin')

@section('admin_content')
<div class="p-2">
    <div class="mb-4">
        <h3 class="fw-bold text-dark mb-1">Waste Trends</h3>
        <p class="text-muted">Compare waste amounts and bin usage by month.</p>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white border-0 py-3">
            <h5 class="fw-bold m-0"><i class="bi bi-funnel text-primary me-2"></i>Filter Trends</h5>
        </div>
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Device</label>
                    <select name="device_id" class="form-select rounded-3">
                        <option value="">All Devices</option>
                        @foreach($devices as $device)
                            <option value="{{ $device->id }}" {{ request('device_id') == $device->id ? 'selected' : '' }}>
                                {{ $device->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label small fw-bold">Year</label>
                    <select name="year" class="form-select rounded-3">
                        <option value="">All Years</option>
                        @foreach($years as $year)
                            <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>
                                {{ $year }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100 rounded-3">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="bg-light border-bottom">
                    <tr>
                        <th class="fw-bold text-dark">Device</th>
                        <th class="fw-bold text-dark">Period</th>
                        <th class="fw-bold text-dark">Total Waste</th>
                        <th class="fw-bold text-dark">Avg Capacity</th>
                        <th class="fw-bold text-dark">Collections</th>
                        <th class="fw-bold text-dark">Times Bin Was Full</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($trends as $trend)
                        <tr>
                            <td>
                                <span class="badge bg-primary-subtle text-primary">{{ $trend->device->name ?? 'N/A' }}</span>
                            </td>
                            <td>
                                <small class="text-muted">
                                    {{ date('F', mktime(0, 0, 0, $trend->month, 1)) }} {{ $trend->year }}
                                </small>
                            </td>
                            <td>
                                <span class="fw-bold">{{ number_format($trend->total_waste_weight, 2) }} kg</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="progress rounded-pill me-2" style="width: 60px; height: 20px;">
                                        @php
                                            $capacityPercent = min($trend->avg_bin_capacity, 100);
                                            $barColor = $capacityPercent >= 80 ? 'bg-danger' : ($capacityPercent >= 50 ? 'bg-warning' : 'bg-success');
                                        @endphp
                                        <div class="progress-bar {{ $barColor }}" style="width: {{ $capacityPercent }}%"></div>
                                    </div>
                                    <small>{{ number_format($trend->avg_bin_capacity, 1) }}%</small>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-info-subtle text-info">{{ $trend->clearance_count }}</span>
                            </td>
                            <td>
                                @php
                                    $fullColor = $trend->full_events > 5 ? 'bg-danger-subtle text-danger' : 'bg-warning-subtle text-warning';
                                @endphp
                                <span class="badge {{ $fullColor }}">{{ $trend->full_events }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="bi bi-inbox text-muted" style="font-size: 2rem;"></i>
                                <p class="text-muted mt-2">No waste trend data found</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white border-top py-3">
            {{ $trends->links() }}
        </div>
    </div>
</div>
@endsection
