@extends('layouts.admin')

@section('admin_content')
<div class="container-fluid px-4 py-4">
    <div class="row align-items-center mb-4">
        <div class="col-md-6">
            <h2 class="fw-bold text-dark m-0">Cleaning Schedules</h2>
            <p class="text-muted small mb-0">Plan bin cleaning tasks and check their progress.</p>
        </div>
        <div class="col-md-6 text-md-end mt-3 mt-md-0">
            <a href="{{ route('admin.schedules.create') }}" class="btn btn-primary rounded-pill px-4 shadow-sm">
                <i class="bi bi-calendar-plus me-2"></i>Add New Schedule
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr class="text-muted small">
                            <th class="ps-4 py-3">ID</th>
                            <th>DEVICE & LOCATION</th>
                            <th>DATE & TIME</th>
                            <th>STAFF</th>
                            <th>PRIORITY</th>
                            <th>STATUS</th>
                            <th>ACTIVE</th>
                            <th class="text-end pe-4">ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($schedules as $schedule)
                        <tr>
                            <td class="ps-4 fw-bold text-muted">#{{ $schedule->id }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-info-subtle p-2 rounded-3 me-3 text-info">
                                        <i class="bi bi-trash3-fill"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark">{{ $schedule->device->name ?? 'N/A' }}</div>
                                        <small class="text-muted"><i class="bi bi-geo-alt small"></i> {{ $schedule->device->location ?? 'No location' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark">
                                    <i class="bi bi-calendar3 me-1 text-primary"></i> 
                                    {{ $schedule->date ? $schedule->date->format('d M Y') : ($schedule->day_of_week ?? 'N/A') }}
                                </div>
                                <small class="text-muted"><i class="bi bi-clock me-1"></i> {{ $schedule->time ?? 'N/A' }}</small>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <span class="badge bg-secondary rounded-circle me-2 d-flex align-items-center justify-content-center" style="width:24px; height:24px; font-size: 10px;">
                                        {{ strtoupper(substr($schedule->assignee->name ?? 'U', 0, 1)) }}
                                    </span>
                                    <span class="small fw-medium">{{ $schedule->assignee->name ?? 'Unassigned' }}</span>
                                </div>
                            </td>
                            <td>
                                @php
                                    $priorityColor = [
                                        'High' => 'danger',
                                        'Normal' => 'primary',
                                        'Low' => 'info'
                                    ][$schedule->priority ?? 'Normal'] ?? 'secondary';
                                @endphp
                                <span class="badge bg-{{ $priorityColor }}-subtle text-{{ $priorityColor }} border-0 px-2 py-1 small">
                                    {{ $schedule->priority ?? 'Normal' }}
                                </span>
                            </td>
                            <td>
                                <span class="text-dark small fw-bold">
                                    <i class="bi bi-dot fs-4 align-middle text-primary"></i>{{ $schedule->status ?? 'Scheduled' }}
                                </span>
                            </td>
                            <td>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch" {{ $schedule->active ? 'checked' : '' }} disabled>
                                </div>
                            </td>
                            <td class="text-end pe-4">
                                <div class="btn-group shadow-sm rounded-pill overflow-hidden">
                                    <a href="{{ route('admin.schedules.edit', $schedule) }}" class="btn btn-white btn-sm px-3 border-end" title="Edit">
                                        <i class="bi bi-pencil-square text-secondary"></i>
                                    </a>
                                    <form action="{{ route('admin.schedules.destroy', $schedule) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this schedule?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-white btn-sm px-3" title="Delete">
                                            <i class="bi bi-trash3 text-danger"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <img src="https://illustrations.popsy.co/flat/calendar.svg" alt="No data" style="width: 120px;" class="mb-3 opacity-50">
                                <h6 class="text-muted">No schedules found for this period.</h6>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($schedules->hasPages())
            <div class="card-footer bg-white border-0 px-4 py-3">
                {{ $schedules->links() }}
            </div>
            @endif
        </div>
    </div>
</div>

<style>
    /* Custom Admin Styles */
    .bg-info-subtle { background-color: rgba(6, 182, 212, 0.1) !important; }
    .bg-danger-subtle { background-color: rgba(239, 68, 68, 0.1) !important; }
    .bg-primary-subtle { background-color: rgba(59, 130, 246, 0.1) !important; }
    
    .table thead th {
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.05em;
        border-bottom: 1px solid #f1f5f9;
    }

    .table tbody tr:hover {
        background-color: #f8fafc;
    }

    .btn-white {
        background-color: #fff;
        border: 1px solid #f1f5f9;
    }

    .btn-white:hover {
        background-color: #f8fafc;
    }

    .form-check-input:checked {
        background-color: #10b981;
        border-color: #10b981;
    }

    /* Avatar circle style */
    .badge.rounded-circle {
        line-height: 24px;
        padding: 0;
    }
</style>
@endsection