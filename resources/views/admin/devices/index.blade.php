@extends('layouts.admin')

@section('admin_content')
<div class="container-fluid p-0">
    <!-- Header Section with Banner-like feel -->
    <div class="row g-0 mb-4 px-4 pt-2">
        <div class="col-md-7">
            <span class="badge bg-primary text-white mb-2 px-3 py-2 rounded-pill fw-bold urban-badge shadow-sm animate__animated animate__fadeInDown">
                <i class="bi bi-cpu me-1"></i> HARDWARE FLEET
            </span>
            <h2 class="fw-bold text-dark m-0 animate__animated animate__fadeInLeft">Smart Dustbins</h2>
            <p class="text-muted small mb-0 animate__animated animate__fadeInUp">Monitor hardware status and bin capacity in real-time across your fleet.</p>
        </div>
        <div class="col-md-5 text-md-end mt-3 mt-md-0 d-flex align-items-center justify-content-md-end">
            <a href="{{ route('admin.devices.create') }}" class="btn btn-primary rounded-pill px-4 py-2 shadow-blue fw-bold animate__animated animate__fadeInRight">
                <i class="bi bi-plus-circle me-2"></i>REGISTER NEW BIN
            </a>
        </div>
    </div>

    <!-- Quick Insights -->
    <div class="row g-4 mb-5 px-4">
        <div class="col-md-4">
            <div class="stats-glass bg-primary-gradient animate__animated animate__fadeInUp">
                <div class="d-flex align-items-center">
                    <div class="glass-icon-circle me-3">
                        <i class="bi bi-broadcast"></i>
                    </div>
                    <div>
                        <p class="text-white-50 small fw-bold mb-1 uppercase tracking-wider">NETWORK STATUS</p>
                        <h4 class="fw-bold text-white mb-0">{{ $devices->where('status', 'active')->count() }} / {{ $devices->count() }} Online</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <!-- Space for more quick stats if needed, or just layout balance -->
        </div>
    </div>

    <!-- Main Table Card -->
    <div class="px-4 pb-5">
        <div class="card border-0 shadow-premium rounded-5 overflow-hidden bg-white animate__animated animate__fadeIn">
            <div class="card-header bg-white border-0 p-4 pb-2">
                <h5 class="fw-bold m-0 d-flex align-items-center">
                    <i class="bi bi-list-nested text-primary me-2"></i>Device Directory
                    <span class="badge bg-light text-muted rounded-pill ms-3 small fw-normal">{{ $devices->total() }} units</span>
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 custom-table">
                        <thead class="table-light-premium">
                            <tr>
                                <th class="ps-4">BIN ID</th>
                                <th>DEVICE DETAILS</th>
                                <th>LOCATION</th>
                                <th>CAPACITY</th>
                                <th>HEALTH</th>
                                <th>LAST PULSE</th>
                                <th class="text-end pe-4">MANAGEMENT</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($devices as $device)
                            <tr class="transition-all">
                                <td class="ps-4">
                                    <span class="badge bg-light text-primary border border-primary-subtle fw-bold rounded-3 py-1 px-2">#{{ $device->id }}</span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="device-avatar me-3">
                                            <i class="bi bi-cpu"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark">{{ $device->name }}</div>
                                            <code class="small text-muted">{{ $device->serial_number ?? 'N/A' }}</code>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="text-dark fw-medium">
                                        <i class="bi bi-geo-alt-fill text-danger me-1"></i>{{ $device->location ?? 'Global' }}
                                    </div>
                                    <div class="d-flex align-items-center gap-2 mt-1 flex-wrap">
                                        @if($device->floor)
                                            <span class="badge bg-light text-secondary border px-2 py-0.5 rounded-pill" style="font-size: 0.65rem; font-weight: 600;">{{ $device->floor }}</span>
                                        @endif
                                        @php
                                            $building = \App\Models\Building::where('name', $device->location)->where('floor', $device->floor)->first();
                                        @endphp
                                        @if($building && $building->description)
                                            <small class="text-muted text-truncate" style="max-width: 180px; font-size: 0.72rem;" title="{{ $building->description }}">
                                                {{ $building->description }}
                                            </small>
                                        @else
                                            <small class="text-muted small italic" style="font-size: 0.72rem; opacity: 0.6;">No description</small>
                                        @endif
                                    </div>
                                </td>
                                <td style="min-width: 180px;">
                                    @php
                                        $cap = $device->capacity ?? 0;
                                        $barColor = $cap >= 80 ? 'bg-danger' : ($cap >= 50 ? 'bg-warning-gradient-flat' : 'bg-primary-gradient-flat');
                                    @endphp
                                    <div class="d-flex justify-content-between mb-1">
                                        <small class="small fw-bold {{ $cap >= 80 ? 'text-danger' : 'text-muted' }}">LEVEL</small>
                                        <small class="small fw-bold {{ $cap >= 80 ? 'text-danger' : 'text-primary' }}">{{ $cap }}%</small>
                                    </div>
                                    <div class="progress rounded-pill shadow-none" style="height: 10px; background-color: #f1f5f9;">
                                        <div class="progress-bar {{ $barColor }} {{ $cap >= 80 ? 'progress-bar-striped progress-bar-animated' : '' }} rounded-pill" 
                                             role="progressbar" style="width: {{ $cap }}%"></div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @php
                                            $statusDot = $device->status === 'active' ? 'dot-success' : ($device->status === 'inactive' ? 'dot-secondary' : 'dot-warning');
                                            $statusText = $device->status === 'active' ? 'OPERATIONAL' : ($device->status === 'inactive' ? 'OFFLINE' : 'MAINTENANCE');
                                        @endphp
                                        <span class="dot {{ $statusDot }} me-2"></span>
                                        <span class="small fw-bold text-muted urban-badge">{{ $statusText }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <small class="text-dark fw-bold" style="font-size: 0.75rem;">
                                            <i class="bi bi-clock-history me-1 text-primary"></i>
                                            {{ $device->last_seen ? $device->last_seen->diffForHumans() : 'Never' }}
                                        </small>
                                        <small class="text-muted small" style="font-size: 0.6rem;">LAST HEARTBEAT</small>
                                    </div>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="{{ route('admin.devices.show', $device) }}" class="btn btn-action-square" title="View Details">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.devices.edit', $device) }}" class="btn btn-action-square" title="Edit Device">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <form action="{{ route('admin.devices.destroy', $device) }}" method="POST" onsubmit="return confirm('Disconnect and delete this bin?')" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-action-square text-danger" title="Unregister Device">
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <img src="https://cdni.iconscout.com/illustration/premium/thumb/empty-state-4811123-4008137.png" style="height: 150px; opacity: 0.6;">
                                    <p class="text-muted mt-3 fw-bold">No smart devices registered in your network.</p>
                                    <a href="{{ route('admin.devices.create') }}" class="btn btn-primary rounded-pill px-5 py-2 shadow-blue">
                                        <i class="bi bi-plus-lg me-1"></i>REGISTER FIRST UNIT
                                    </a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            
            @if($devices->hasPages())
            <div class="card-footer bg-white border-0 px-4 py-0 d-flex justify-content-center">
                {{ $devices->links('vendor.pagination.premium-admin') }}
            </div>
            @endif
        </div>
    </div>
</div>

<style>
    /* Premium UI Components */
    .shadow-premium { box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.08); }
    .shadow-blue { box-shadow: 0 10px 15px -3px rgba(59, 130, 246, 0.4); }
    .urban-badge { letter-spacing: 1px; font-size: 0.65rem; }
    
    /* Stats Glass */
    .stats-glass {
        padding: 20px 25px;
        border-radius: 24px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        transition: transform 0.3s ease;
    }
    .stats-glass:hover { transform: translateY(-5px); }
    .bg-primary-gradient { background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%); }
    .glass-icon-circle {
        width: 45px; height: 45px;
        background: rgba(255, 255, 255, 0.15);
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        color: white; font-size: 1.4rem;
    }

    /* Table Customization */
    .custom-table thead.table-light-premium tr th {
        background-color: #f8fafc;
        border: none;
        padding: 18px 12px;
        color: #64748b;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.7rem;
        letter-spacing: 1px;
    }
    .custom-table tbody tr { border-bottom: 1px solid #f1f5f9; }
    .custom-table tbody tr:hover { background-color: #fcfdfe; }
    
    .device-avatar {
        width: 40px; height: 40px;
        background: #f1f5f9;
        color: #3b82f6;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.2rem;
    }

    /* Progress Colors */
    .bg-primary-gradient-flat { background: #3b82f6; }
    .bg-warning-gradient-flat { background: #f59e0b; }

    /* Dot Status */
    .dot { width: 8px; height: 8px; border-radius: 50%; display: inline-block; }
    .dot-success { background: #10b981; box-shadow: 0 0 8px rgba(16, 185, 129, 0.6); animation: pulse-status 2s infinite; }
    .dot-secondary { background: #94a3b8; }
    .dot-warning { background: #f59e0b; }

    @keyframes pulse-status {
        0% { transform: scale(0.95); opacity: 1; }
        70% { transform: scale(1.2); opacity: 0.5; }
        100% { transform: scale(0.95); opacity: 1; }
    }

    /* Action Buttons Redesign */
    .btn-action-square {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        color: #475569;
        font-size: 1.1rem;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    .btn-action-square:hover {
        background: #fff;
        border-color: #3b82f6;
        color: #3b82f6;
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(59, 130, 246, 0.15);
    }
    .btn-action-square.text-danger:hover {
        border-color: #ef4444;
        color: #ef4444 !important;
        box-shadow: 0 5px 15px rgba(239, 68, 68, 0.15);
    }

    .transition-all { transition: all 0.2s ease; }
</style>

<!-- Add Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
@endsection