@extends('layouts.super-admin')
@section('title', 'Overview | SmartDustbin')
@section('system_content')
<div class="overview-heading"><div><span class="eyebrow">YOUR WORKSPACE AT A GLANCE</span><h1>System overview<span>.</span></h1><p>Welcome back, {{ auth()->user()->name }}. Here's what's happening across your spaces.</p></div><a href="{{ route('super-admin.admins.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-2" aria-hidden="true"></i> Add administrator</a></div>
<section class="overview-banner"><div><span class="banner-kicker"><span></span> CONNECTED OPERATIONS</span><h2>A clearer view.<br>A cleaner tomorrow.</h2><p>People, places and devices. Working better together.</p><a href="{{ route('super-admin.admins.index') }}">Manage your administrators <i class="bi bi-arrow-right" aria-hidden="true"></i></a></div><div class="banner-art" aria-hidden="true"><div class="orbit orbit-one"></div><div class="orbit orbit-two"></div><div class="orbit-center"><i class="bi bi-recycle"></i></div><span class="orbit-node node-one"><i class="bi bi-buildings"></i></span><span class="orbit-node node-two"><i class="bi bi-cpu"></i></span><span class="orbit-node node-three"><i class="bi bi-people"></i></span><span class="orbit-caption">A CONNECTED ECOSYSTEM</span></div></section>
<div class="metric-grid">
    @foreach([['Administrators', $totalAdmins, 'person-badge', 'adminsModal', 'Manage system access', 'mint'], ['Team members', $totalStaff, 'people', 'staffModal', 'Across registered companies', 'blue'], ['Registered devices', $totalDevices, 'cpu', 'devicesModal', 'Explore your device network', 'peach'], ['Organizations', $companies->count(), 'buildings', null, 'Companies with administrators', 'lilac']] as [$label, $value, $icon, $target, $caption, $color])
    <article class="metric-card"><div class="metric-top"><span>{{ $label }}</span><span class="metric-icon {{ $color }}"><i class="bi bi-{{ $icon }}" aria-hidden="true"></i></span></div><strong>{{ number_format($value) }}</strong><div class="metric-foot">@if($target)<button type="button" data-bs-toggle="modal" data-bs-target="#{{ $target }}">{{ $caption }} <i class="bi bi-arrow-up-right" aria-hidden="true"></i></button>@else<span>{{ $caption }}</span>@endif</div></article>
    @endforeach
</div>
<div class="overview-columns">
    <section class="surface-panel"><div class="panel-heading"><div><h2>Admins and Staff by Company</h2><p>Compare the number of admins and staff in each company.</p></div><div class="chart-legend"><span><i class="legend-dot"></i> Admins</span><span><i class="legend-dot pale"></i> Staff</span></div></div><div class="resource-chart"><canvas id="resourceDistributionChart" role="img" aria-label="Administrator and staff counts by organization"></canvas>@if($companies->isEmpty())<div class="chart-empty"><span class="empty-symbol"><i class="bi bi-bar-chart-line" aria-hidden="true"></i></span><strong>No Company Data Yet</strong><p>Company details will appear after administrators finish setup.</p><a href="{{ route('super-admin.admins.index') }}">View administrators <i class="bi bi-arrow-right" aria-hidden="true"></i></a></div>@endif</div></section>
    <section class="surface-panel approval-panel"><div class="panel-heading"><div><h2>Needs your attention</h2><p>Administrator approvals</p></div><span class="count-pill">{{ $pendingAdmins }}</span></div><div class="approval-content">@forelse($admins->where('status', 'pending')->take(3) as $pending)<div class="approval-person"><span class="person-initial">{{ mb_substr($pending->name, 0, 1) }}</span><div><strong>{{ $pending->name }}</strong><small>{{ $pending->company->name ?? 'Company setup submitted' }}</small></div><span class="review-dot" title="Pending approval"></span></div>@empty<div class="approval-empty"><span class="approval-check"><i class="bi bi-check2" aria-hidden="true"></i></span><strong>No Pending Approvals</strong><p>New admin requests will appear here for review.</p></div>@endforelse</div><a class="panel-bottom-link" href="{{ route('super-admin.admins.index') }}">Review administrators <i class="bi bi-arrow-right" aria-hidden="true"></i></a></section>
</div>
<section class="surface-panel organization-panel"><div class="panel-heading"><div><h2>Your organizations</h2><p>View each company’s admins, staff, devices and tasks.</p></div><label class="table-search"><i class="bi bi-search" aria-hidden="true"></i><input type="search" placeholder="Find an organization" aria-label="Find an organization" data-filter-table="organization-table"></label></div><div class="table-responsive"><table class="table mb-0" id="organization-table"><thead><tr><th>Organization</th><th>Administrators</th><th>Staff</th><th>Devices</th><th>Tasks</th></tr></thead><tbody>@forelse($companies as $company)<tr data-search-row><td><span class="organization-name"><span class="organization-avatar"><i class="bi bi-building" aria-hidden="true"></i></span><strong>{{ $company->name }}</strong></span></td><td>{{ $company->admins_count }}</td><td>{{ $company->staff_count }}</td><td>{{ $company->devices_count }}</td><td>{{ $company->tasks_count }}</td></tr>@empty<tr><td colspan="5"><div class="table-empty"><i class="bi bi-buildings" aria-hidden="true"></i><strong>No Companies Yet</strong><p>Companies appear here once they have an administrator.</p></div></td></tr>@endforelse<tr data-filter-empty hidden><td colspan="5" class="text-center py-4 text-muted">No matching organizations. Try another name.</td></tr></tbody></table></div><div class="panel-note"><span><i class="bi bi-shield-check" aria-hidden="true"></i> Super Admin access</span><span>{{ $companies->count() }} organizations</span></div></section>

<!-- Admins Modal -->
<div class="modal fade" id="adminsModal" tabindex="-1" aria-labelledby="adminsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 bg-light py-3 px-4" style="border-radius: 16px 16px 0 0;">
                <div class="d-flex align-items-center">
                    <div class="avatar-circle bg-primary-soft text-primary me-3" style="width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                        <i class="bi bi-person-badge-fill"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-dark m-0" id="adminsModalLabel">Administrators by Company</h5>
                        <span class="text-muted small">View the administrators in each company.</span>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <!-- Nav tabs -->
                <ul class="nav nav-pills nav-fill gap-2 p-1 small bg-light rounded-3 mb-4" id="adminTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active rounded-2 py-2 fw-semibold" id="admin-company-tab" data-bs-toggle="tab" data-bs-target="#admin-company-content" type="button" role="tab" aria-controls="admin-company-content" aria-selected="true">
                            <i class="bi bi-building me-1"></i> Company Distribution
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-2 py-2 fw-semibold" id="admin-list-tab" data-bs-toggle="tab" data-bs-target="#admin-list-content" type="button" role="tab" aria-controls="admin-list-content" aria-selected="false">
                            <i class="bi bi-list-ul me-1"></i> Detailed Admin List
                        </button>
                    </li>
                </ul>

                <!-- Tab panes -->
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="admin-company-content" role="tabpanel" aria-labelledby="admin-company-tab">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="border-0 text-muted small text-uppercase">Company Name</th>
                                        <th class="border-0 text-muted small text-uppercase text-center">Admin Count</th>
                                        <th class="border-0 text-muted small text-uppercase">Status Summary</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($companies as $company)
                                    <tr>
                                        <td>
                                            <span class="fw-bold text-dark">{{ $company->name }}</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-primary-soft text-primary rounded-pill px-3 py-1 fw-bold">
                                                {{ $company->admins_count }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="progress rounded-pill" style="height: 6px; width: 100px;">
                                                <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $totalAdmins > 0 ? ($company->admins_count / $totalAdmins) * 100 : 0 }}%"></div>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-3">No companies registered.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <div class="tab-pane fade" id="admin-list-content" role="tabpanel" aria-labelledby="admin-list-tab">
                        <div class="table-responsive" style="max-height: 350px; overflow-y: auto;">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light sticky-top" style="z-index: 10;">
                                    <tr>
                                        <th class="border-0 text-muted small text-uppercase">Name & Email</th>
                                        <th class="border-0 text-muted small text-uppercase">Company</th>
                                        <th class="border-0 text-muted small text-uppercase">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($admins as $adminItem)
                                    <tr>
                                        <td>
                                            <div class="fw-bold text-dark">{{ $adminItem->name }}</div>
                                            <small class="text-muted">{{ $adminItem->email }}</small>
                                        </td>
                                        <td>
                                            <span class="text-secondary small fw-medium">{{ $adminItem->company->name ?? 'N/A' }}</span>
                                        </td>
                                        <td>
                                            @if($adminItem->status === 'approved')
                                                <span class="badge bg-success-soft text-success rounded-pill px-2 py-1 small">Approved</span>
                                            @elseif($adminItem->status === 'pending')
                                                <span class="badge bg-warning-soft text-warning rounded-pill px-2 py-1 small">Pending</span>
                                            @else
                                                <span class="badge bg-danger-soft text-danger rounded-pill px-2 py-1 small">Rejected</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-3">No administrators found.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 bg-light py-3 px-4 d-flex justify-content-between" style="border-radius: 0 0 16px 16px;">
                <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Close</button>
                <a href="{{ route('super-admin.admins.index') }}" class="btn btn-primary rounded-pill px-4">
                    <i class="bi bi-shield-lock-fill me-1"></i> Manage Administrators
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Staff Modal -->
<div class="modal fade" id="staffModal" tabindex="-1" aria-labelledby="staffModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 bg-light py-3 px-4" style="border-radius: 16px 16px 0 0;">
                <div class="d-flex align-items-center">
                    <div class="avatar-circle bg-success-soft text-success me-3" style="width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-dark m-0" id="staffModalLabel">Staff by Company</h5>
                        <span class="text-muted small">View the staff members in each company.</span>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <!-- Nav tabs -->
                <ul class="nav nav-pills nav-fill gap-2 p-1 small bg-light rounded-3 mb-4" id="staffTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active rounded-2 py-2 fw-semibold" id="staff-company-tab" data-bs-toggle="tab" data-bs-target="#staff-company-content" type="button" role="tab" aria-controls="staff-company-content" aria-selected="true">
                            <i class="bi bi-building me-1"></i> Company Distribution
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-2 py-2 fw-semibold" id="staff-list-tab" data-bs-toggle="tab" data-bs-target="#staff-list-content" type="button" role="tab" aria-controls="staff-list-content" aria-selected="false">
                            <i class="bi bi-list-ul me-1"></i> Detailed Staff List
                        </button>
                    </li>
                </ul>

                <!-- Tab panes -->
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="staff-company-content" role="tabpanel" aria-labelledby="staff-company-tab">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="border-0 text-muted small text-uppercase">Company Name</th>
                                        <th class="border-0 text-muted small text-uppercase text-center">Staff Count</th>
                                        <th class="border-0 text-muted small text-uppercase">Status Summary</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($companies as $company)
                                    <tr>
                                        <td>
                                            <span class="fw-bold text-dark">{{ $company->name }}</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-success-soft text-success rounded-pill px-3 py-1 fw-bold">
                                                {{ $company->staff_count }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="progress rounded-pill" style="height: 6px; width: 100px;">
                                                <div class="progress-bar bg-success" role="progressbar" style="width: {{ $totalStaff > 0 ? ($company->staff_count / $totalStaff) * 100 : 0 }}%"></div>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-3">No companies registered.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <div class="tab-pane fade" id="staff-list-content" role="tabpanel" aria-labelledby="staff-list-tab">
                        <div class="table-responsive" style="max-height: 350px; overflow-y: auto;">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light sticky-top" style="z-index: 10;">
                                    <tr>
                                        <th class="border-0 text-muted small text-uppercase">Name & Email</th>
                                        <th class="border-0 text-muted small text-uppercase">Company</th>
                                        <th class="border-0 text-muted small text-uppercase">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($staff as $staffItem)
                                    <tr>
                                        <td>
                                            <div class="fw-bold text-dark">{{ $staffItem->name }}</div>
                                            <small class="text-muted">{{ $staffItem->email }}</small>
                                        </td>
                                        <td>
                                            <span class="text-secondary small fw-medium">{{ $staffItem->company->name ?? 'N/A' }}</span>
                                        </td>
                                        <td>
                                            @if($staffItem->status === 'approved')
                                                <span class="badge bg-success-soft text-success rounded-pill px-2 py-1 small">Approved</span>
                                            @elseif($staffItem->status === 'pending')
                                                <span class="badge bg-warning-soft text-warning rounded-pill px-2 py-1 small">Pending</span>
                                            @else
                                                <span class="badge bg-danger-soft text-danger rounded-pill px-2 py-1 small">Rejected</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-3">No staff members found.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 bg-light py-3 px-4" style="border-radius: 0 0 16px 16px;">
                <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Devices Modal -->
<div class="modal fade" id="devicesModal" tabindex="-1" aria-labelledby="devicesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 bg-light py-3 px-4" style="border-radius: 16px 16px 0 0;">
                <div class="d-flex align-items-center">
                    <div class="avatar-circle bg-info-soft text-info me-3" style="width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                        <i class="bi bi-cpu-fill"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-dark m-0" id="devicesModalLabel">Devices by Company</h5>
                        <span class="text-muted small">View the devices in each company.</span>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <!-- Nav tabs -->
                <ul class="nav nav-pills nav-fill gap-2 p-1 small bg-light rounded-3 mb-4" id="deviceTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active rounded-2 py-2 fw-semibold" id="device-company-tab" data-bs-toggle="tab" data-bs-target="#device-company-content" type="button" role="tab" aria-controls="device-company-content" aria-selected="true">
                            <i class="bi bi-building me-1"></i> Company Distribution
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-2 py-2 fw-semibold" id="device-list-tab" data-bs-toggle="tab" data-bs-target="#device-list-content" type="button" role="tab" aria-controls="device-list-content" aria-selected="false">
                            <i class="bi bi-cpu-fill me-1"></i> Detailed Device List
                        </button>
                    </li>
                </ul>

                <!-- Tab panes -->
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="device-company-content" role="tabpanel" aria-labelledby="device-company-tab">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="border-0 text-muted small text-uppercase">Company Name</th>
                                        <th class="border-0 text-muted small text-uppercase text-center">Device Count</th>
                                        <th class="border-0 text-muted small text-uppercase">Status Summary</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($companies as $company)
                                    <tr>
                                        <td>
                                            <span class="fw-bold text-dark">{{ $company->name }}</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-info-soft text-info rounded-pill px-3 py-1 fw-bold">
                                                {{ $company->devices_count }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="progress rounded-pill" style="height: 6px; width: 100px;">
                                                <div class="progress-bar bg-info" role="progressbar" style="width: {{ $totalDevices > 0 ? ($company->devices_count / $totalDevices) * 100 : 0 }}%"></div>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-3">No companies registered.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <div class="tab-pane fade" id="device-list-content" role="tabpanel" aria-labelledby="device-list-tab">
                        <div class="table-responsive" style="max-height: 350px; overflow-y: auto;">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light sticky-top" style="z-index: 10;">
                                    <tr>
                                        <th class="border-0 text-muted small text-uppercase">Device Name</th>
                                        <th class="border-0 text-muted small text-uppercase">Serial Number</th>
                                        <th class="border-0 text-muted small text-uppercase">Company</th>
                                        <th class="border-0 text-muted small text-uppercase">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($devices as $deviceItem)
                                    <tr>
                                        <td>
                                            <div class="fw-bold text-dark">{{ $deviceItem->name }}</div>
                                            <small class="text-muted"><i class="bi bi-geo-alt-fill me-1 text-primary"></i> {{ $deviceItem->location ?? 'N/A' }}</small>
                                        </td>
                                        <td>
                                            <code class="text-purple fw-bold small">{{ $deviceItem->serial_number }}</code>
                                        </td>
                                        <td>
                                            <span class="text-secondary small fw-medium">{{ $deviceItem->company->name ?? 'N/A' }}</span>
                                        </td>
                                        <td>
                                            @if($deviceItem->status === 'active' || $deviceItem->status === 'online')
                                                <span class="badge bg-success-soft text-success rounded-pill px-2 py-1 small">Online</span>
                                            @else
                                                <span class="badge bg-secondary-soft text-secondary rounded-pill px-2 py-1 small">{{ ucfirst($deviceItem->status ?? 'Offline') }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-3">No connected devices found.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 bg-light py-3 px-4" style="border-radius: 0 0 16px 16px;">
                <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-primary-soft { background-color: rgba(13, 110, 253, 0.1); }
    .bg-success-soft { background-color: rgba(25, 135, 84, 0.1); }
    .bg-info-soft { background-color: rgba(13, 202, 240, 0.1); }
    .bg-warning-soft { background-color: rgba(255, 193, 7, 0.1); }
    .bg-danger-soft { background-color: rgba(220, 53, 69, 0.1); }
    .bg-secondary-soft { background-color: rgba(108, 117, 125, 0.1); }
    
    .stats-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 1.5rem;
    }
    
    .bg-purple {
        background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
    }
    
    .text-purple {
        color: #6366f1;
    }

    /* Modal Navigation Pills styling */
    .nav-pills .nav-link {
        color: #64748b;
        background-color: transparent;
        transition: all 0.2s ease;
    }
    .nav-pills .nav-link.active {
        background-color: #8b5cf6;
        color: white;
    }
    .nav-pills .nav-link:hover:not(.active) {
        background-color: rgba(139, 92, 246, 0.1);
        color: #8b5cf6;
    }
    
    /* Interactive Card Footer micro-animations */
    .card-footer-btn {
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
    }
    .card-footer-btn:hover {
        filter: brightness(0.9);
    }
    .card-footer-btn i {
        transition: transform 0.2s ease;
    }
    .card-footer-btn:hover i {
        transform: translateX(4px);
    }
    .tiny-font { font-size: 0.65rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }
</style>

<script src="{{ asset('vendor/chart.js/chart.umd.min.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('resourceDistributionChart').getContext('2d');
    
    const companyNames = {{ Illuminate\Support\Js::from($companies->pluck('name')) }};
    const adminCounts = {!! json_encode($companies->pluck('admins_count')) !!};
    const staffCounts = {!! json_encode($companies->pluck('staff_count')) !!};

    const gradientBlue = ctx.createLinearGradient(0, 0, 0, 400);
    gradientBlue.addColorStop(0, 'rgba(13, 110, 253, 0.4)');
    gradientBlue.addColorStop(1, 'rgba(13, 110, 253, 0)');

    const gradientGreen = ctx.createLinearGradient(0, 0, 0, 400);
    gradientGreen.addColorStop(0, 'rgba(25, 135, 84, 0.4)');
    gradientGreen.addColorStop(1, 'rgba(25, 135, 84, 0)');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: companyNames,
            datasets: [
                {
                    label: 'Admins',
                    data: adminCounts,
                    backgroundColor: '#247c65',
                    borderRadius: 6,
                    borderWidth: 0,
                    barPercentage: 0.6,
                    categoryPercentage: 0.5
                },
                {
                    label: 'Staff',
                    data: staffCounts,
                    backgroundColor: '#bdddcf',
                    borderRadius: 6,
                    borderWidth: 0,
                    barPercentage: 0.6,
                    categoryPercentage: 0.5
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    padding: 12,
                    backgroundColor: 'rgba(15, 23, 42, 0.9)',
                    titleFont: { size: 13, weight: 'bold' },
                    bodyFont: { size: 12 },
                    cornerRadius: 12,
                    displayColors: true
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { 
                        color: '#f1f5f9',
                        drawBorder: false
                    },
                    ticks: { 
                        font: { size: 10, weight: '600' },
                        color: '#64748b',
                        stepSize: 1
                    }
                },
                x: {
                    grid: { display: false },
                    ticks: { 
                        font: { size: 10, weight: '600' },
                        color: '#475569'
                    }
                }
            }
        }
    });
});
</script>
@endsection
