@extends('layouts.admin')

@section('admin_content')
<div class="p-0">
    <!-- Premium Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-5 animate__animated animate__fadeIn">
        <div>
            <span class="badge bg-primary-subtle text-primary mb-2 px-3 py-2 rounded-pill fw-bold urban-badge shadow-sm">
                <i class="bi bi-clock-history me-1"></i> CLEARANCE ARCHIVE
            </span>
            <h2 class="fw-bold text-dark m-0">Bin Clearance Logs</h2>
            <p class="text-muted small mb-0">Complete historical record of all hardware sanitation and sensor-reset events.</p>
        </div>
        <a href="{{ route('admin.history.index') }}" class="btn btn-light border rounded-pill px-4 py-2 fw-bold shadow-sm transition-all">
            <i class="bi bi-arrow-left me-2"></i>Back to Archive
        </a>
    </div>

    <!-- Filter Suite -->
    <div class="card border-0 shadow-premium rounded-5 mb-5 animate__animated animate__fadeIn">
        <div class="card-body p-4">
            <form method="GET" class="row g-4 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-muted uppercase tracking-wider mb-2">TARGET DEVICE</label>
                    <div class="input-group-premium">
                        <i class="bi bi-cpu input-icon"></i>
                        <select name="device_id" class="form-control-premium">
                            <option value="">All Fleet Units</option>
                            @foreach($devices as $device)
                                <option value="{{ $device->id }}" {{ request('device_id') == $device->id ? 'selected' : '' }}>
                                    {{ $device->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-muted uppercase tracking-wider mb-2">FIELD SPECIALIST</label>
                    <div class="input-group-premium">
                        <i class="bi bi-person-badge input-icon"></i>
                        <select name="staff_id" class="form-control-premium">
                            <option value="">All Field Staff</option>
                            @foreach($staff as $member)
                                <option value="{{ $member->id }}" {{ request('staff_id') == $member->id ? 'selected' : '' }}>
                                    {{ $member->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted uppercase tracking-wider mb-2">TEMPORAL LOG</label>
                    <div class="input-group-premium">
                        <i class="bi bi-calendar-check input-icon"></i>
                        <input type="date" name="date" class="form-control-premium" value="{{ request('date') }}">
                    </div>
                </div>
                <div class="col-md-1">
                    <button type="submit" class="btn btn-primary rounded-pill w-100 py-2 fw-bold shadow-blue transition-all">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Archival Feed -->
    <div class="card border-0 shadow-premium rounded-5 overflow-hidden bg-white animate__animated animate__fadeIn">
        <div class="card-header bg-white border-0 p-4 pb-1">
            <h5 class="fw-bold m-0 d-flex align-items-center">
                <i class="bi bi-journal-check text-success me-2"></i>Unit Sanitation Feed
            </h5>
        </div>
        <div class="card-body p-0">
            @if($logs->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle border-0 mb-0 custom-history-table">
                        <thead class="table-light-premium">
                            <tr class="text-muted small fw-bold">
                                <th class="ps-4">UNIT IDENTITY</th>
                                <th>OPERATED BY</th>
                                <th>CAPACITY RESET</th>
                                <th>TIMESTAMP</th>
                                <th class="text-end pe-4">STATUS</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($logs as $log)
                                <tr class="transition-all">
                                    <td class="ps-4">
                                        <div class="fw-bold text-dark small">{{ $log->device->name ?? 'Unknown Device' }}</div>
                                        <small class="text-muted" style="font-size: 0.65rem;"><i class="bi bi-geo-alt me-1"></i>{{ $log->device->location ?? 'Global' }}</small>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="member-avatar-mini me-2 bg-light text-primary fw-bold">
                                                {{ substr($log->staff->name ?? '?', 0, 1) }}
                                            </div>
                                            <span class="fw-bold text-dark small">{{ $log->staff->name ?? 'System' }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1 urban-badge">
                                            <i class="bi bi-droplet-slash me-1"></i> RESET TO 0%
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <small class="text-dark fw-bold" style="font-size: 0.75rem;">
                                                <i class="bi bi-calendar3 me-1 text-primary"></i>
                                                {{ $log->created_at->format('M d, Y') }}
                                            </small>
                                            <small class="text-muted" style="font-size: 0.65rem;"><i class="bi bi-clock me-1"></i>{{ $log->created_at->format('H:i:s') }}</small>
                                        </div>
                                    </td>
                                    <td class="text-end pe-4">
                                        <span class="badge bg-success text-white rounded-pill px-3 py-2 urban-badge shadow-sm">
                                            <i class="bi bi-shield-check me-1"></i> ARCHIVED
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="card-footer bg-white border-0 px-4 py-0 d-flex justify-content-center">
                    {{ $logs->links('vendor.pagination.premium-admin') }}
                </div>
            @else
                <div class="py-5 text-center">
                    <i class="bi bi-archive display-1 text-light"></i>
                    <h5 class="fw-bold text-dark mt-3">No Clearance Logs</h5>
                    <p class="text-muted">No historical sanitation data found for the current selection.</p>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    /* Premium UI Tokens */
    .shadow-premium { box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.08); }
    .shadow-blue { box-shadow: 0 10px 15px -3px rgba(59, 130, 246, 0.4); }
    .urban-badge { letter-spacing: 1.2px; font-size: 0.65rem; font-weight: 800; }
    
    /* Premium Inputs */
    .input-group-premium {
        position: relative;
        display: flex;
        align-items: center;
    }
    .input-icon {
        position: absolute;
        left: 15px;
        color: #94a3b8;
        font-size: 1.1rem;
        z-index: 5;
    }
    .form-control-premium {
        width: 100%;
        padding: 10px 15px 10px 45px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        background-color: #f8fafc;
        font-weight: 600;
        color: #1e293b;
        transition: all 0.3s;
        appearance: none;
    }
    .form-control-premium:focus {
        outline: none;
        background-color: #fff;
        border-color: #3b82f6;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
    }

    /* Table Customization */
    .custom-history-table thead.table-light-premium tr th {
        background-color: #f8fafc;
        border: none;
        padding: 18px 12px;
        color: #64748b;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.7rem;
        letter-spacing: 1px;
    }
    .custom-history-table tbody tr { border-bottom: 1px solid #f1f5f9; }
    .custom-history-table tbody tr:hover { background-color: #fcfdfe; }

    .member-avatar-mini {
        width: 28px; height: 28px;
        border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        font-size: 0.75rem;
    }

    .bg-primary-subtle { background-color: rgba(59, 130, 246, 0.1) !important; }
    .bg-success-subtle { background-color: rgba(16, 185, 129, 0.1) !important; }

    .transition-all { transition: all 0.25s ease; }
    .uppercase { text-transform: uppercase; }
    .tracking-wider { letter-spacing: 0.1em; }
</style>

<!-- Add Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
@endsection
