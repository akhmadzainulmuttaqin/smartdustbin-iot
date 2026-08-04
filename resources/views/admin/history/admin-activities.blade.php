@extends('layouts.admin')

@section('admin_content')
<div class="p-0">
    <!-- Premium Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-5 animate__animated animate__fadeIn">
        <div>
            <span class="badge bg-warning-subtle text-warning-emphasis mb-2 px-3 py-2 rounded-pill fw-bold urban-badge shadow-sm border border-warning-subtle">
                <i class="bi bi-shield-lock me-1"></i> SECURITY AUDIT
            </span>
            <h2 class="fw-bold text-dark m-0">Admin Activities</h2>
            <p class="text-muted small mb-0">High-fidelity log of all administrative operations, entity modifications, and security-sensitive actions.</p>
        </div>
        <a href="{{ route('admin.history.index') }}" class="btn btn-light border rounded-pill px-4 py-2 fw-bold shadow-sm transition-all">
            <i class="bi bi-arrow-left me-2"></i>Back to Archive
        </a>
    </div>

    <!-- Filter Suite -->
    <div class="card border-0 shadow-premium rounded-5 mb-5 animate__animated animate__fadeIn">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('admin.history.admin-activities') }}" class="row g-4 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted uppercase tracking-wider mb-2">OPERATION TYPE</label>
                    <div class="input-group-premium">
                        <i class="bi bi-diagram-3 input-icon"></i>
                        <select name="activity_type" class="form-control-premium">
                            <option value="">All Operations</option>
                            @foreach($activityTypes as $key => $label)
                                <option value="{{ $key }}" {{ request('activity_type') === $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted uppercase tracking-wider mb-2">TARGET ENTITY</label>
                    <div class="input-group-premium">
                        <i class="bi bi-box-seam input-icon"></i>
                        <select name="entity_type" class="form-control-premium">
                            <option value="">All System Entities</option>
                            @foreach($entityTypes as $key => $label)
                                <option value="{{ $key }}" {{ request('entity_type') === $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted uppercase tracking-wider mb-2">RESPONSIBLE ADMIN</label>
                    <div class="input-group-premium">
                        <i class="bi bi-person-badge input-icon"></i>
                        <select name="user_id" class="form-control-premium">
                            <option value="">All Administrators</option>
                            @foreach($admins as $admin)
                                <option value="{{ $admin->id }}" {{ request('user_id') == $admin->id ? 'selected' : '' }}>
                                    {{ $admin->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary rounded-pill px-4 flex-grow-1 fw-bold shadow-blue transition-all">
                        <i class="bi bi-search me-1"></i>Apply Filter
                    </button>
                    @if(request()->hasAny(['activity_type', 'entity_type', 'user_id']))
                        <a href="{{ route('admin.history.admin-activities') }}" class="btn btn-danger-subtle rounded-pill px-3 transition-all">
                            <i class="bi bi-x-circle"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Archival Table -->
    <div class="card border-0 shadow-premium rounded-5 overflow-hidden bg-white animate__animated animate__fadeIn">
        <div class="card-header bg-white border-0 p-4 pb-1">
            <h5 class="fw-bold m-0 d-flex align-items-center">
                <i class="bi bi-journal-text text-warning me-2"></i>Security Audit Feed
                <span class="badge bg-light text-muted rounded-pill ms-3 small fw-normal">{{ $activities->total() ?? 0 }} entries</span>
            </h5>
        </div>
        <div class="card-body p-0">
            @if($activities->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle border-0 mb-0 custom-history-table">
                        <thead class="table-light-premium">
                            <tr class="text-muted small fw-bold">
                                <th class="ps-4">ADMINISTRATOR</th>
                                <th>ACTIVITY</th>
                                <th>ENTITY</th>
                                <th>DESCRIPTION</th>
                                <th>TIMESTAMP</th>
                                <th class="pe-4 text-center">ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($activities as $activity)
                                <tr class="transition-all">
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="admin-avatar shadow-sm me-2 bg-warning-gradient text-white fw-bold">
                                                {{ substr($activity->user->name ?? '?', 0, 1) }}
                                            </div>
                                            <div class="fw-bold text-dark small">{{ $activity->user->name ?? 'System' }}</div>
                                        </div>
                                    </td>
                                    <td>
                                        @php
                                            $typeClass = match($activity->activity_type) {
                                                'create' => 'bg-success-subtle text-success',
                                                'update' => 'bg-info-subtle text-info',
                                                'delete' => 'bg-danger-subtle text-danger',
                                                default => 'bg-primary-subtle text-primary',
                                            };
                                            $typeIcon = match($activity->activity_type) {
                                                'create' => 'bi-plus-circle',
                                                'update' => 'bi-pencil-square',
                                                'delete' => 'bi-trash',
                                                default => 'bi-gear',
                                            };
                                        @endphp
                                        <span class="badge {{ $typeClass }} rounded-pill px-3 py-2 urban-badge uppercase">
                                            <i class="bi {{ $typeIcon }} me-1"></i> {{ $activity->activity_type }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark fw-bold border rounded-pill px-3 py-2 urban-badge uppercase">
                                            {{ $activity->entity_type }}
                                        </span>
                                    </td>
                                    <td style="max-width: 250px;">
                                        <div class="small text-muted text-truncate italic">
                                            "{{ $activity->description }}"
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <small class="text-dark fw-bold" style="font-size: 0.75rem;">
                                                <i class="bi bi-calendar3 me-1 text-primary"></i>
                                                {{ $activity->created_at->format('M d, Y') }}
                                            </small>
                                            <small class="text-muted" style="font-size: 0.65rem;"><i class="bi bi-clock me-1"></i>{{ $activity->created_at->format('H:i:s') }}</small>
                                        </div>
                                    </td>
                                    <td class="pe-4 text-center">
                                        <button class="btn btn-action-pill-mini">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="card-footer bg-white border-0 px-4 py-0 d-flex justify-content-center">
                    {{ $activities->links('vendor.pagination.premium-admin') }}
                </div>
            @else
                <div class="py-5 text-center">
                    <div class="empty-state bg-light rounded-circle d-inline-flex p-5 mb-4 border border-white shadow-sm">
                        <i class="bi bi-shield-slash text-muted display-4"></i>
                    </div>
                    <h5 class="fw-bold text-dark mt-2">No Security Logs Found</h5>
                    <p class="text-muted px-5">Your archive is currently empty for the selected temporal window or filters.</p>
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
    
    .bg-warning-gradient { background: linear-gradient(135deg, #f59e0b 0%, #92400e 100%); }

    /* Admin Avatar */
    .admin-avatar {
        width: 32px; height: 32px;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 0.8rem;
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

    /* Action Mini Pill */
    .btn-action-pill-mini {
        width: 35px; height: 35px;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        color: #64748b;
        display: inline-flex; align-items: center; justify-content: center;
        transition: all 0.2s ease;
    }
    .btn-action-pill-mini:hover { background: #3b82f6; color: white; border-color: #3b82f6; }

    /* Badges */
    .bg-success-subtle { background-color: rgba(16, 185, 129, 0.1) !important; }
    .bg-info-subtle { background-color: rgba(6, 182, 212, 0.1) !important; }
    .bg-danger-subtle { background-color: rgba(239, 68, 68, 0.1) !important; }
    .bg-primary-subtle { background-color: rgba(59, 130, 246, 0.1) !important; }
    .btn-danger-subtle { background-color: rgba(239, 68, 68, 0.1); color: #ef4444; border: none; }

    .transition-all { transition: all 0.25s ease; }
    .uppercase { text-transform: uppercase; }
    .tracking-wider { letter-spacing: 0.1em; }
    .italic { font-style: italic; }
</style>

<!-- Add Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
@endsection
