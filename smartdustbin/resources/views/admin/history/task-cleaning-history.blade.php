@extends('layouts.admin')

@section('admin_content')
<div class="p-2">
    <div class="mb-4">
        <h3 class="fw-bold text-dark mb-1">Task Cleaning History</h3>
        <p class="text-muted">View all cleaning tasks assigned to staff and their completion status</p>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white border-0 py-3">
            <h5 class="fw-bold m-0"><i class="bi bi-funnel text-primary me-2"></i>Filter Tasks</h5>
        </div>
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Staff Member</label>
                    <select name="assigned_to" class="form-select rounded-3">
                        <option value="">All Staff</option>
                        @foreach($staff as $member)
                            <option value="{{ $member->id }}" {{ request('assigned_to') == $member->id ? 'selected' : '' }}>
                                {{ $member->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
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
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Status</label>
                    <select name="status" class="form-select rounded-3">
                        <option value="">All Status</option>
                        @foreach($statuses as $status)
                            <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold">Date</label>
                    <input type="date" name="date" class="form-control rounded-3" value="{{ request('date') }}">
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
                        <th class="fw-bold text-dark">Task Title</th>
                        <th class="fw-bold text-dark">Device</th>
                        <th class="fw-bold text-dark">Assigned To</th>
                        <th class="fw-bold text-dark">Scheduled Date</th>
                        <th class="fw-bold text-dark">Status</th>
                        <th class="fw-bold text-dark">Source</th>
                        <th class="fw-bold text-dark">Proof</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tasks as $task)
                        <tr>
                            <td>
                                <span class="text-dark fw-bold">{{ $task->title }}</span>
                                @if($task->description)
                                    <br><small class="text-muted">{{ Str::limit($task->description, 50) }}</small>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-primary-subtle text-primary">{{ $task->device->name ?? 'N/A' }}</span>
                            </td>
                            <td>
                                <span class="text-dark fw-bold">{{ $task->assignee->name ?? 'Unassigned' }}</span>
                            </td>
                            <td>
                                <small class="text-muted">
                                    @if($task->scheduled_at)
                                        {{ $task->scheduled_at->format('M d, Y H:i') }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </small>
                            </td>
                            <td>
                                @if($task->status === 'completed')
                                    <span class="badge bg-success-subtle text-success">
                                        <i class="bi bi-check-circle me-1"></i>Completed
                                    </span>
                                @elseif($task->status === 'pending')
                                    <span class="badge bg-warning-subtle text-warning">
                                        <i class="bi bi-clock me-1"></i>Pending
                                    </span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger">
                                        <i class="bi bi-x-circle me-1"></i>Cancelled
                                    </span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-info-subtle text-info">{{ ucfirst($task->task_source) }}</span>
                            </td>
                            <td>
                                @if($task->proof_image)
                                    <a href="{{ asset('storage/' . $task->proof_image) }}" target="_blank" class="btn btn-sm btn-outline-primary rounded-2">
                                        <i class="bi bi-image"></i>View
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="bi bi-inbox text-muted" style="font-size: 2rem;"></i>
                                <p class="text-muted mt-3">No tasks found</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $tasks->links() }}
    </div>
</div>
@endsection
