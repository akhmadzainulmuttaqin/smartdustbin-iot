@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">
    <div class="row g-0">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 sidebar shadow-lg">
            <div class="sidebar-header d-flex align-items-center">
                <div class="logo-box me-2 shadow-sm">
                    <i class="bi bi-recycle text-white"></i>
                </div>
                <h5 class="m-0 fw-bold text-white">Staff <span class="text-blue-accent">Panel</span></h5>
            </div>

            <nav class="nav flex-column custom-nav">
                <div class="nav-label">Main Menu</div>
                <a href="{{ route('staff.dashboard') }}" class="nav-link">
                    <i class="bi bi-grid-1x2-fill"></i> Dashboard
                </a>

                <div class="nav-label mt-4">Tasks & Operations</div>
                <a href="{{ route('staff.dashboard') }}#assigned-tasks" class="nav-link">
                    <i class="bi bi-clipboard-check-fill"></i> Assigned Tasks
                </a>

                <a href="{{ route('staff.report') }}" class="nav-link">
                    <i class="bi bi-exclamation-triangle-fill"></i> Report Problem
                </a>

                <a href="{{ route('staff.history') }}" class="nav-link {{ request()->routeIs('staff.history') ? 'active' : '' }}">
                    <i class="bi bi-clock-history"></i> History
                </a>

                <div class="sidebar-footer mt-auto">
                    <hr class="mx-3 border-secondary opacity-25">
                    <a href="{{ route('staff.profile') }}" class="nav-link">
                        <i class="bi bi-person-circle"></i> My Profile
                    </a>
                    <a href="{{ route('logout') }}" class="nav-link text-danger logout-btn" 
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                </div>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="col-md-9 col-lg-10 content-area">
            <!-- Header Section -->
            <div class="d-flex justify-content-between align-items-center mb-4 px-4 pt-4">
                <div class="animate__animated animate__fadeInLeft">
                    <span class="badge bg-success text-white mb-2 px-3 py-2 rounded-pill fw-bold urban-badge shadow-sm">
                        <i class="bi bi-journal-check me-1"></i> PERFORMANCE LOG
                    </span>
                    <h2 class="fw-bold text-dark m-0">Work History</h2>
                    <p class="text-muted small mb-0">Audit trail of your completed maintenance work and sensor alerts.</p>
                </div>
                <a href="{{ route('staff.dashboard') }}" class="btn btn-light border rounded-pill px-4 py-2 fw-bold shadow-sm animate__animated animate__fadeInRight transition-all">
                    <i class="bi bi-arrow-left me-2"></i>Back to Ops
                </a>
            </div>

            <div class="px-4 pb-5">
                @if(session('success'))
                    <div class="alert alert-success border-0 shadow-premium rounded-4 mb-4 animate__animated animate__fadeInDown">
                        <div class="d-flex align-items-center">
                            <div class="bg-success text-white rounded-circle p-2 me-3">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0">System Updated</h6>
                                <p class="small mb-0 opacity-75">{{ session('success') }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Performance Stats -->
                <div class="row g-4 mb-5">
                    <div class="col-md-4">
                        <div class="stats-glass bg-success-gradient animate__animated animate__fadeInUp">
                            <div class="d-flex align-items-center">
                                <div class="glass-icon-circle me-3">
                                    <i class="bi bi-check-all"></i>
                                </div>
                                <div>
                                    <p class="text-white-50 small fw-bold mb-1 uppercase tracking-wider">LIFETIME COMPLETED</p>
                                    <h4 class="fw-bold text-white mb-0">{{ $completedTasks->total() }} Tasks</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stats-glass bg-primary-gradient animate__animated animate__fadeInUp" style="animation-delay: 0.1s;">
                            <div class="d-flex align-items-center">
                                <div class="glass-icon-circle me-3">
                                    <i class="bi bi-calendar-check"></i>
                                </div>
                                <div>
                                    <p class="text-white-50 small fw-bold mb-1 uppercase tracking-wider">RECENT ACTIVITY</p>
                                    <h4 class="fw-bold text-white mb-0">Active Period</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- History Table Card -->
                <div class="card border-0 shadow-premium rounded-5 overflow-hidden bg-white animate__animated animate__fadeIn">
                    <div class="card-header bg-white border-0 p-4 pb-1">
                        <h5 class="fw-bold m-0 d-flex align-items-center">
                            <i class="bi bi-clock-history text-primary me-2"></i>Activity Log
                            <span class="badge bg-light text-muted rounded-pill ms-3 small fw-normal">{{ $completedTasks->total() }} records</span>
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        @if($completedTasks->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover align-middle border-0 mb-0 custom-history-table">
                                    <thead class="table-light-premium">
                                        <tr class="text-muted small fw-bold">
                                            <th class="ps-4">TASK ID</th>
                                            <th>DEVICE / LOCATION</th>
                                            <th>COMPLETED AT</th>
                                            <th>PRIORITY</th>
                                            <th class="text-end pe-4">STATUS</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($completedTasks as $task)
                                            <tr class="transition-all">
                                                <td class="ps-4">
                                                    <span class="badge bg-light text-primary border border-primary-subtle fw-bold rounded-3 py-1 px-2">#{{ $task->id }}</span>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="device-icon-mini me-2 text-primary">
                                                            <i class="bi bi-trash3"></i>
                                                        </div>
                                                        <div>
                                                            <div class="fw-bold text-dark small">{{ $task->device->name ?? 'System Unit' }}</div>
                                                            <div class="text-muted small mt-1">
                                                                <div class="d-flex align-items-center gap-1.5 flex-wrap">
                                                                    <i class="bi bi-geo-alt text-primary" style="font-size: 0.75rem;"></i>
                                                                    <span style="font-size: 0.68rem;">{{ $task->device->location ?? 'Global' }}</span>
                                                                    @if($task->device && $task->device->floor)
                                                                        <span class="badge bg-light text-secondary border px-1.5 py-0.5 rounded-pill" style="font-size: 0.55rem;">{{ $task->device->floor }}</span>
                                                                    @endif
                                                                </div>
                                                                @if($task->device)
                                                                    @php
                                                                        $building = \App\Models\Building::where('name', $task->device->location)->where('floor', $task->device->floor)->first();
                                                                    @endphp
                                                                    @if($building && $building->description)
                                                                        <small class="d-block text-muted mt-0.5" style="font-size: 0.68rem; font-style: italic; opacity: 0.85;">{{ $building->description }}</small>
                                                                    @endif
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="d-flex flex-column">
                                                        <small class="text-dark fw-bold" style="font-size: 0.75rem;">
                                                            <i class="bi bi-calendar3 me-1 text-primary"></i>
                                                            {{ $task->updated_at->format('d M Y') }}
                                                        </small>
                                                        <small class="text-muted" style="font-size: 0.65rem;"><i class="bi bi-clock me-1"></i>{{ $task->updated_at->format('H:i') }}</small>
                                                    </div>
                                                </td>
                                                <td>
                                                    @php
                                                        $priorityClass = match($task->priority) {
                                                            'high' => 'bg-danger-subtle text-danger',
                                                            'medium' => 'bg-warning-subtle text-warning-emphasis',
                                                            default => 'bg-info-subtle text-info',
                                                        };
                                                        $priorityIcon = match($task->priority) {
                                                            'high' => 'bi-fire',
                                                            'medium' => 'bi-exclamation-circle',
                                                            default => 'bi-info-circle',
                                                        };
                                                    @endphp
                                                    <span class="badge {{ $priorityClass }} rounded-pill border-0 px-3 py-2 urban-badge uppercase">
                                                        <i class="bi {{ $priorityIcon }} me-1"></i> {{ strtoupper($task->priority ?? 'normal') }}
                                                    </span>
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
                                {{ $completedTasks->links('vendor.pagination.premium-admin') }}
                            </div>
                        @else
                            <div class="py-5 text-center">
                                <div class="empty-state-icon bg-light rounded-circle d-inline-flex p-5 mb-4 border border-white shadow-sm">
                                    <i class="bi bi-clipboard-x text-muted display-4"></i>
                                </div>
                                <h5 class="fw-bold text-dark">No Finished Jobs</h5>
                                <p class="text-muted px-4">You haven't completed any maintenance tasks yet. Start operations to see your history here.</p>
                                <a href="{{ route('staff.dashboard') }}" class="btn btn-primary rounded-pill px-4 shadow-blue fw-bold mt-2">
                                    Start Now <i class="bi bi-lightning-auto ms-1"></i>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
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
        padding: 20px 25px;
        border-radius: 24px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        transition: transform 0.3s ease;
    }
    .stats-glass:hover { transform: translateY(-5px); }
    .bg-primary-gradient { background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%); }
    .bg-success-gradient { background: linear-gradient(135deg, #10b981 0%, #064e3b 100%); }
    
    .glass-icon-circle {
        width: 45px; height: 45px;
        background: rgba(255, 255, 255, 0.15);
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        color: white; font-size: 1.4rem;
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

    /* Icons and Avatars */
    .device-icon-mini {
        width: 32px; height: 32px;
        background: #f1f5f9;
        border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1rem;
    }

    /* Badges */
    .bg-success-subtle { background-color: rgba(16, 185, 129, 0.1) !important; }
    .bg-danger-subtle { background-color: rgba(239, 68, 68, 0.1) !important; }
    .bg-warning-subtle { background-color: rgba(245, 158, 11, 0.1) !important; }
    .bg-info-subtle { background-color: rgba(6, 182, 212, 0.1) !important; }

    /* Action Buttons */
    .btn-action-pill {
        background: #f8fafc;
        color: #475569;
        border: 1px solid #e2e8f0;
        border-radius: 50px;
        padding: 7px 18px;
        font-size: 0.75rem;
        font-weight: 800;
        transition: all 0.25s ease;
    }
    .btn-action-pill:hover { background: #3b82f6; color: #fff; border-color: #3b82f6; box-shadow: 0 4px 10px rgba(59, 130, 246, 0.3); }

    /* SIDEBAR & NAV */
    .sidebar { background-color: #0f172a; min-height: 100vh; position: sticky; top: 0; z-index: 1000; }
    .sidebar-header { padding: 30px 25px; }
    .logo-box { background: #3b82f6; width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; border-radius: 10px; font-size: 1.2rem; }
    .text-blue-accent { color: #60a5fa; }
    .nav-label { color: #64748b; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 1.5px; font-weight: 700; padding: 10px 25px; }
    .custom-nav .nav-link { color: #94a3b8; padding: 12px 25px; display: flex; align-items: center; font-weight: 500; transition: all 0.3s ease; border-left: 4px solid transparent; text-decoration: none; }
    .custom-nav .nav-link i { margin-right: 15px; font-size: 1.1rem; }
    .custom-nav .nav-link:hover { background-color: rgba(255, 255, 255, 0.05); color: #ffffff; padding-left: 30px; }
    .custom-nav .nav-link.active { background: linear-gradient(90deg, rgba(59, 130, 246, 0.15) 0%, rgba(59, 130, 246, 0) 100%); color: #60a5fa; border-left-color: #3b82f6; font-weight: 600; }
    .sidebar-footer { padding-bottom: 30px; }
    .logout-btn:hover { background: rgba(239, 68, 68, 0.1) !important; color: #ef4444 !important; }

    /* CONTENT AREA */
    .content-area { background-color: #f8fafc; min-height: 100vh; }

    .empty-state-icon { transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
    .empty-state-icon:hover { transform: scale(1.1) rotate(5deg); }

    .transition-all { transition: all 0.25s ease; }
    .uppercase { text-transform: uppercase; }
    .tracking-wider { letter-spacing: 0.1em; }
</style>

<!-- Add Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
@endsection
