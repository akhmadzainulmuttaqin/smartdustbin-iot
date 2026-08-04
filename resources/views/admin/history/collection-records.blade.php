@extends('layouts.admin')

@section('admin_content')
<div class="p-0">
    <!-- Premium Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4 animate__animated animate__fadeIn">
        <div>
            <span class="badge bg-success-subtle text-success mb-2 px-3 py-2 rounded-pill fw-bold urban-badge shadow-sm">
                <i class="bi bi-clipboard-check me-1"></i> WORK AUDIT
            </span>
            <h2 class="fw-bold text-dark m-0">Collection Records</h2>
            <p class="text-muted small mb-0">Detailed timeline of waste collection cycles and maintenance tasks executed by staff.</p>
        </div>
        <a href="{{ route('admin.history.index') }}" class="btn btn-light border rounded-pill px-4 py-2 fw-bold shadow-sm transition-all">
            <i class="bi bi-arrow-left me-2"></i>Back to Archive
        </a>
    </div>

    <!-- Overview Stats -->
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="stats-glass bg-primary-gradient animate__animated animate__fadeInUp">
                <div class="d-flex align-items-center">
                    <div class="glass-icon-circle me-3">
                        <i class="bi bi-check2-all"></i>
                    </div>
                    <div>
                        <p class="text-white-50 small fw-bold mb-1 uppercase tracking-wider">TOTAL COMPLETIONS</p>
                        <h4 class="fw-bold text-white mb-0">{{ $completedTasksCount }} Records</h4>
                    </div>
                </div>
                <div class="overlay-icon"><i class="bi bi-journal-check"></i></div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="stats-glass bg-warning-gradient animate__animated animate__fadeInUp" style="animation-delay: 0.1s;">
                <div class="d-flex align-items-center">
                    <div class="glass-icon-circle me-3">
                        <i class="bi bi-people"></i>
                    </div>
                    <div>
                        <p class="text-white-50 small fw-bold mb-1 uppercase tracking-wider">ACTIVE FIELD STAFF</p>
                        <h4 class="fw-bold text-white mb-0">{{ $activeStaff }} Personnel</h4>
                    </div>
                </div>
                <div class="overlay-icon"><i class="bi bi-person-badge"></i></div>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="card border-0 shadow-premium rounded-5 mb-4 animate__animated animate__fadeIn">
        <div class="card-body p-4">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted uppercase tracking-wider mb-2">TARGET UNIT</label>
                    <div class="input-group-premium">
                        <i class="bi bi-trash3 input-icon"></i>
                        <select name="device_id" class="form-control-premium">
                            <option value="">All Hardware Fleet</option>
                            @foreach($devices as $device)
                                <option value="{{ $device->id }}" {{ request('device_id') == $device->id ? 'selected' : '' }}>
                                    {{ $device->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted uppercase tracking-wider mb-2">FIELD AGENT</label>
                    <div class="input-group-premium">
                        <i class="bi bi-person-vcard input-icon"></i>
                        <select name="staff_id" class="form-control-premium">
                            <option value="">All Personnel</option>
                            @foreach($staff as $member)
                                <option value="{{ $member->id }}" {{ request('staff_id') == $member->id ? 'selected' : '' }}>
                                    {{ $member->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted uppercase tracking-wider mb-2">ARCHIVE DATE</label>
                    <div class="input-group-premium">
                        <i class="bi bi-calendar-event input-icon"></i>
                        <input type="date" name="date" class="form-control-premium" value="{{ request('date') }}">
                    </div>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary rounded-pill px-4 flex-grow-1 fw-bold shadow-blue transition-all">
                        <i class="bi bi-search me-1"></i>Apply Filter
                    </button>
                    <a href="{{ route('admin.history.collection-records') }}" class="btn btn-light border rounded-pill px-3 fw-bold transition-all">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Data Table -->
    <div class="card border-0 shadow-premium rounded-5 overflow-hidden bg-white animate__animated animate__fadeIn">
        <div class="card-header bg-white border-0 p-4 pb-1">
            <h5 class="fw-bold m-0 d-flex align-items-center">
                <i class="bi bi-table text-primary me-2"></i>Staff Operational Data
            </h5>
        </div>
        <div class="card-body p-0">
            @if($records->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle border-0 mb-0 custom-history-table">
                        <thead class="table-light-premium">
                            <tr class="text-muted small fw-bold">
                                <th class="ps-4">LOG TYPE</th>
                                <th>ASSOCIATED DEVICE</th>
                                <th>OPERATED BY</th>
                                <th>JOB DETAILS</th>
                                <th>TIMESTAMP</th>
                                <th class="text-end pe-4">STATUS</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($records as $record)
                                <tr class="transition-all">
                                    <td class="ps-4">
                                        @if($record['type'] === 'clearance')
                                            <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2 urban-badge">
                                                <i class="bi bi-trash3-fill me-1"></i>COLLECTION
                                            </span>
                                        @else
                                            <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 urban-badge">
                                                <i class="bi bi-tools me-1"></i>TASK
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="fw-bold text-dark small">{{ $record['device_name'] }}</div>
                                        <small class="text-muted" style="font-size: 0.65rem;"><i class="bi bi-geo-alt me-1"></i>{{ $record['location'] }}</small>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="member-avatar-mini me-2 bg-light text-primary fw-bold">
                                                {{ substr($record['staff_name'], 0, 1) }}
                                            </div>
                                            <span class="fw-bold text-dark small">{{ $record['staff_name'] }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="small text-muted text-truncate" style="max-width: 200px;">
                                            {{ $record['details'] }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <small class="text-dark fw-bold" style="font-size: 0.75rem;">
                                                <i class="bi bi-calendar3 me-1 text-primary"></i>
                                                {{ $record['time']->format('M d, Y') }}
                                            </small>
                                            <small class="text-muted" style="font-size: 0.65rem;"><i class="bi bi-clock me-1"></i>{{ $record['time']->format('H:i') }}</small>
                                        </div>
                                    </td>
                                    <td class="text-end pe-4">
                                        <span class="badge bg-success text-white rounded-pill px-3 py-2 urban-badge shadow-sm">
                                            <i class="bi bi-check-lg me-1"></i> VERIFIED
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="card-footer bg-white border-0 px-4 py-0 d-flex justify-content-center">
                    {{ $records->links('vendor.pagination.premium-admin') }}
                </div>
            @else
                <div class="py-5 text-center">
                    <i class="bi bi-database-exclamation display-1 text-light"></i>
                    <h5 class="fw-bold text-dark mt-3">Archival Vacuum</h5>
                    <p class="text-muted">No operational records match the current filter criteria.</p>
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
    
    /* Stats Glass */
    .stats-glass {
        padding: 25px;
        border-radius: 24px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        transition: transform 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    .stats-glass:hover { transform: translateY(-5px); }
    .bg-primary-gradient { background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%); }
    .bg-warning-gradient { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); }
    
    .glass-icon-circle {
        width: 45px; height: 45px;
        background: rgba(255, 255, 255, 0.15);
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        color: white; font-size: 1.4rem;
    }
    .overlay-icon {
        position: absolute; right: -15px; bottom: -15px;
        font-size: 5rem; opacity: 0.1; color: white;
    }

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

    /* Badges */
    .bg-success-subtle { background-color: rgba(16, 185, 129, 0.1) !important; }
    .bg-primary-subtle { background-color: rgba(59, 130, 246, 0.1) !important; }

    .transition-all { transition: all 0.25s ease; }
    .uppercase { text-transform: uppercase; }
    .tracking-wider { letter-spacing: 0.1em; }
</style>

<!-- Add Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
@endsection
