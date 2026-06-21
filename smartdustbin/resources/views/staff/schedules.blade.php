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

                <a href="{{ route('staff.history') }}" class="nav-link">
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
                    <span class="badge bg-primary text-white mb-2 px-3 py-2 rounded-pill fw-bold urban-badge shadow-sm">
                        <i class="bi bi-calendar-event me-1"></i> DUTY ROSTER
                    </span>
                    <h2 class="fw-bold text-dark m-0">Cleaning Schedules</h2>
                    <p class="text-muted small mb-0">Track and manage your scheduled maintenance windows.</p>
                </div>
                <a href="{{ route('staff.dashboard') }}" class="btn btn-light border rounded-pill px-4 py-2 fw-bold shadow-sm animate__animated animate__fadeInRight transition-all">
                    <i class="bi bi-house-door me-2"></i>Back to Ops
                </a>
            </div>

            <div class="px-4 pb-5">
                @if(session('success'))
                    <div class="alert alert-success border-0 shadow-premium rounded-4 mb-4 animate__animated animate__fadeInDown">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                            <div>{{ session('success') }}</div>
                        </div>
                    </div>
                @endif

                <div class="card border-0 shadow-premium rounded-5 overflow-hidden bg-white animate__animated animate__fadeIn">
                    <div class="card-header bg-white border-0 p-4 pb-1">
                        <h5 class="fw-bold m-0 d-flex align-items-center">
                            <i class="bi bi-calendar-check text-primary me-2"></i>Upcoming Assignments
                            <span class="badge bg-light text-muted rounded-pill ms-3 small fw-normal">{{ $schedules->total() }} entries</span>
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        @if($schedules->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover align-middle border-0 mb-0 custom-schedule-table">
                                    <thead class="table-light-premium">
                                        <tr class="text-muted small fw-bold">
                                            <th class="ps-4">TASK ID</th>
                                            <th>LOCATION & DEVICE</th>
                                            <th>SCHEDULED AT</th>
                                            <th>PRIORITY</th>
                                            <th>STATUS</th>
                                            <th class="text-end pe-4">ACTION</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($schedules as $schedule)
                                        <tr class="transition-all">
                                            <td class="ps-4">
                                                <span class="badge bg-light text-dark border fw-bold rounded-3 py-1 px-2">#{{ $schedule->id }}</span>
                                            </td>
                                            <td>
                                                @if($schedule->device)
                                                    <div class="d-flex align-items-center">
                                                        <div class="device-icon-mini me-2 text-primary">
                                                            <i class="bi bi-trash3"></i>
                                                        </div>
                                                        <div>
                                                            <div class="fw-bold text-dark small">{{ $schedule->device->name }}</div>
                                                            <small class="text-muted" style="font-size: 0.65rem;"><i class="bi bi-geo-alt me-1"></i>{{ $schedule->device->location }}</small>
                                                        </div>
                                                    </div>
                                                @else
                                                    <span class="text-muted italic small">No device assigned</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex flex-column">
                                                    <small class="text-dark fw-bold" style="font-size: 0.75rem;">
                                                        <i class="bi bi-calendar3 me-1 text-primary"></i>
                                                        {{ $schedule->date ? \Carbon\Carbon::parse($schedule->date)->format('d M Y') : '—' }}
                                                    </small>
                                                    <small class="text-muted" style="font-size: 0.65rem;"><i class="bi bi-clock me-1"></i>{{ $schedule->time ? \Carbon\Carbon::parse($schedule->time)->format('H:i') : '—' }}</small>
                                                </div>
                                            </td>
                                            <td>
                                                @if($schedule->priority === 'urgent')
                                                    <span class="badge rounded-pill bg-danger-subtle text-danger px-3 py-2 urban-badge">
                                                        <i class="bi bi-fire me-1"></i> URGENT
                                                    </span>
                                                @else
                                                    <span class="badge rounded-pill bg-info-subtle text-info px-3 py-2 urban-badge">
                                                        <i class="bi bi-info-circle me-1"></i> NORMAL
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                @php
                                                    $statusConfig = [
                                                        'scheduled'   => ['bg' => 'primary', 'icon' => 'clock-history', 'text' => 'SCHEDULED'],
                                                        'in_progress' => ['bg' => 'warning', 'icon' => 'arrow-repeat', 'text' => 'IN PROGRESS'],
                                                        'completed'   => ['bg' => 'success', 'icon' => 'check2-all', 'text' => 'COMPLETED'],
                                                    ][$schedule->status] ?? ['bg' => 'secondary', 'icon' => 'question', 'text' => 'UNKNOWN'];
                                                @endphp
                                                <span class="badge bg-{{ $statusConfig['bg'] }} py-2 px-3 rounded-pill shadow-sm urban-badge text-white">
                                                    <i class="bi bi-{{ $statusConfig['icon'] }} me-1 {{ $schedule->status === 'in_progress' ? 'bi-spin' : '' }}"></i> {{ $statusConfig['text'] }}
                                                </span>
                                            </td>
                                            <td class="text-end pe-4">
                                                <a href="#" class="btn btn-action-pill">
                                                    VIEW <i class="bi bi-chevron-right ms-1"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="card-footer bg-white border-0 px-4 py-0 d-flex justify-content-center">
                                {{ $schedules->links('vendor.pagination.premium-admin') }}
                            </div>
                        @else
                            <div class="py-5 text-center">
                                <div class="empty-state-icon bg-light rounded-circle d-inline-flex p-5 mb-4 border border-white shadow-sm">
                                    <i class="bi bi-calendar-x text-muted display-4"></i>
                                </div>
                                <h5 class="fw-bold text-dark">No Duty Rosters</h5>
                                <p class="text-muted px-4">You have no assigned cleaning schedules at the moment.</p>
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
    
    /* Table Customization */
    .custom-schedule-table thead.table-light-premium tr th {
        background-color: #f8fafc;
        border: none;
        padding: 18px 12px;
        color: #64748b;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.7rem;
        letter-spacing: 1px;
    }
    .custom-schedule-table tbody tr { border-bottom: 1px solid #f1f5f9; }
    .custom-schedule-table tbody tr:hover { background-color: #fcfdfe; }

    /* Icons */
    .device-icon-mini {
        width: 32px; height: 32px;
        background: #f1f5f9;
        border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1rem;
    }

    /* Badges */
    .bg-danger-subtle { background-color: rgba(239, 68, 68, 0.1) !important; }
    .bg-info-subtle { background-color: rgba(6, 182, 212, 0.1) !important; }

    /* Action Buttons */
    .btn-action-pill {
        background: #f8fafc;
        color: #475569;
        border: 1px solid #e2e8f0;
        border-radius: 50px;
        padding: 6px 16px;
        font-size: 0.75rem;
        font-weight: 800;
        transition: all 0.25s ease;
        text-decoration: none;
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
    .transition-all { transition: all 0.25s ease; }
    .tracking-wider { letter-spacing: 0.1em; }

    /* Animation */
    .bi-spin { display: inline-block; animation: spin 2s linear infinite; }
    @keyframes spin { 100% { transform: rotate(360deg); } }
</style>

<!-- Add Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
@endsection