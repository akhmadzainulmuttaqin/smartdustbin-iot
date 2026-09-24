@extends('layouts.admin')

@section('admin_content')
<div class="p-2">
    <div class="mb-4">
        <h3 class="fw-bold text-dark mb-1">Staff Performance</h3>
        <p class="text-muted">See how many tasks each staff member has completed.</p>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white border-0 py-3">
            <h5 class="fw-bold m-0"><i class="bi bi-funnel text-primary me-2"></i>Filter Performance</h5>
        </div>
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Staff Member</label>
                    <select name="staff_id" class="form-select rounded-3">
                        <option value="">All Staff</option>
                        @foreach($staff as $member)
                            <option value="{{ $member->id }}" {{ request('staff_id') == $member->id ? 'selected' : '' }}>
                                {{ $member->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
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
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Month</label>
                    <select name="month" class="form-select rounded-3">
                        <option value="">All Months</option>
                        @for($i = 1; $i <= 12; $i++)
                            <option value="{{ $i }}" {{ request('month') == $i ? 'selected' : '' }}>
                                {{ date('F', mktime(0, 0, 0, $i, 1)) }}
                            </option>
                        @endfor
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
                        <th class="fw-bold text-dark">Staff Member</th>
                        <th class="fw-bold text-dark">Period</th>
                        <th class="fw-bold text-dark">Tasks Assigned</th>
                        <th class="fw-bold text-dark">Tasks Completed</th>
                        <th class="fw-bold text-dark">Completed Schedules</th>
                        <th class="fw-bold text-dark">Completion Rate</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($performance as $log)
                        <tr>
                            <td>
                                <span class="text-dark fw-bold">{{ $log->staff->name ?? 'Unknown' }}</span>
                            </td>
                            <td>
                                <small class="text-muted">
                                    {{ date('F', mktime(0, 0, 0, $log->month, 1)) }} {{ $log->year }}
                                </small>
                            </td>
                            <td>
                                <span class="badge bg-info-subtle text-info">{{ $log->tasks_assigned }}</span>
                            </td>
                            <td>
                                <span class="badge bg-success-subtle text-success">{{ $log->tasks_completed }}</span>
                            </td>
                            <td>
                                <span class="badge bg-primary-subtle text-primary">{{ $log->schedules_completed }}</span>
                            </td>
                            <td>
                                @php
                                    $rate = $log->completion_rate;
                                    $badgeColor = $rate >= 90 ? 'bg-success-subtle text-success' : ($rate >= 70 ? 'bg-warning-subtle text-warning' : 'bg-danger-subtle text-danger');
                                @endphp
                                <span class="badge {{ $badgeColor }}">{{ number_format($rate, 2) }}%</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="bi bi-inbox text-muted" style="font-size: 2rem;"></i>
                                <p class="text-muted mt-2">No performance data found</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white border-top py-3">
            {{ $performance->links() }}
        </div>
    </div>
</div>
@endsection
