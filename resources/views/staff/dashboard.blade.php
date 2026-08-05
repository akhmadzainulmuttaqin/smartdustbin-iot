@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">
    <div class="row g-0">
        <!-- Sidebar remains similar for consistency with Admin/Report panels -->
        <div class="col-md-3 col-lg-2 sidebar shadow-lg">
            <div class="sidebar-header d-flex align-items-center">
                <div class="logo-box me-2 shadow-sm">
                    <i class="bi bi-recycle text-white"></i>
                </div>
                <h5 class="m-0 fw-bold text-white">Staff <span class="text-blue-accent">Panel</span></h5>
            </div>

            <nav class="nav flex-column custom-nav">
                <div class="nav-label">Main Menu</div>
                <a href="{{ route('staff.dashboard') }}" class="nav-link {{ request()->routeIs('staff.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill"></i> Dashboard
                </a>

                <div class="nav-label mt-4">Tasks & Operations</div>
                <a href="#assigned-tasks" class="nav-link">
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
                    <a href="{{ route('staff.profile') }}" class="nav-link {{ request()->routeIs('staff.profile') ? 'active' : '' }}">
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

        <div class="col-md-9 col-lg-10 content-area">
            <!-- New Premium Header Banner -->
            <div class="header-banner">
                <div class="overlay p-5 d-flex align-items-center">
                    <div class="container-fluid">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <span class="badge bg-primary text-white mb-2 px-3 py-2 rounded-pill fw-bold urban-badge shadow-sm">
                                    <i class="bi bi-activity me-1"></i> OPERATIONAL DASHBOARD
                                </span>
                                <h1 class="display-5 fw-bold text-white mb-2">Staff Dashboard</h1>
                                <p class="text-white-50 fs-5 mb-0">Welcome back, <span class="text-white fw-bold">{{ auth()->user()->name }}</span>. Here's your shift overview.</p>
                            </div>
                            <div class="col-md-4 text-md-end mt-4 mt-md-0">
                                <div class="glass-clock p-3 rounded-4 d-inline-block shadow-sm">
                                    <h4 class="text-white mb-1 fw-bold" id="liveTime">00:00:00</h4>
                                    <p class="text-white-50 small mb-0">{{ date('l, d M Y') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="container-fluid px-4 pb-5" style="margin-top: -60px;">
                @if(session('success'))
                    <div class="alert alert-success border-0 shadow-lg rounded-4 mb-4 p-4 animate__animated animate__fadeIn">
                        <div class="d-flex align-items-center">
                            <div class="bg-success text-white rounded-circle p-2 me-3">
                                <i class="bi bi-check-lg fs-4"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0">Action Successful</h6>
                                <p class="mb-0 small opacity-75">{{ session('success') }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Stats Cards Section -->
                <div class="row g-4 mb-5">
                    <div class="col-md-3">
                        <div class="stats-glass bg-primary-gradient animate__animated animate__fadeInUp">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <p class="text-white-50 small fw-bold mb-1">TOTAL DEVICES</p>
                                    <h2 class="display-6 fw-bold text-white">{{ $totalDevices }}</h2>
                                </div>
                                <div class="glass-icon"><i class="bi bi-trash3"></i></div>
                            </div>
                            <div class="mt-3 small text-white-50">Deployed across floors</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-glass bg-success-gradient animate__animated animate__fadeInUp" style="animation-delay: 0.1s">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <p class="text-white-50 small fw-bold mb-1">ONLINE NOW</p>
                                    <h2 class="display-6 fw-bold text-white">{{ $activeDevices }}</h2>
                                </div>
                                <div class="glass-icon"><i class="bi bi-wifi"></i></div>
                            </div>
                            <div class="mt-3 small text-white-50">{{ $totalDevices > 0 ? number_format(($activeDevices/$totalDevices)*100, 1) : 0 }}% network uptime</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-glass bg-warning-gradient animate__animated animate__fadeInUp" style="animation-delay: 0.2s">
                            <div class="d-flex justify-content-between align-items-start text-dark">
                                <div>
                                    <p class="text-black-50 small fw-bold mb-1">CAPACITY ALERT</p>
                                    <h2 class="display-6 fw-bold">{{ $fullBins }}</h2>
                                </div>
                                <div class="glass-icon"><i class="bi bi-exclamation-diamond"></i></div>
                            </div>
                            <div class="mt-3 small text-black-50">Bins requiring attention</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-glass bg-info-gradient animate__animated animate__fadeInUp" style="animation-delay: 0.3s">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <p class="text-white-50 small fw-bold mb-1">MY TASKS</p>
                                    <h2 class="display-6 fw-bold text-white">{{ $assignedTasks->count() }}</h2>
                                </div>
                                <div class="glass-icon"><i class="bi bi-clipboard2-check"></i></div>
                            </div>
                            <div class="mt-3 small text-white-50">Active assignments</div>
                        </div>
                    </div>
                </div>

                <div class="row g-4 mb-5">
                    <!-- Task Management Section -->
                    <div class="col-lg-8">
                        <div id="assigned-tasks" class="card border-0 shadow-premium rounded-5 overflow-hidden bg-white h-100">
                            <div class="card-header bg-white border-0 p-4 pb-0 d-flex justify-content-between align-items-center">
                                <h5 class="fw-bold m-0"><i class="bi bi-list-task me-2 text-primary"></i>Assigned Operations</h5>
                                <div class="d-flex gap-2">
                                    <span class="badge bg-light text-dark border rounded-pill px-3">Total: {{ $assignedTasks->count() }}</span>
                                </div>
                            </div>
                            <div class="card-body p-4">
                                <!-- Tabs for Task Source -->
                                <ul class="nav nav-pills modern-pills mb-4" id="taskTab" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active rounded-pill px-4" id="admin-tab" data-bs-toggle="pill" data-bs-target="#admin-tasks" type="button" role="tab">
                                            Admin Assigned 
                                            @if($adminTasks->count() > 0)
                                                <span class="badge bg-white text-primary ms-2">{{ $adminTasks->count() }}</span>
                                            @endif
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link rounded-pill px-4 ms-2" id="device-tab" data-bs-toggle="pill" data-bs-target="#device-tasks" type="button" role="tab">
                                            Auto Generated
                                            @if($deviceTasks->count() > 0)
                                                <span class="badge bg-white text-info ms-2">{{ $deviceTasks->count() }}</span>
                                            @endif
                                        </button>
                                    </li>
                                </ul>

                                <div class="tab-content" id="taskTabContent">
                                    <!-- Admin Tasks -->
                                    <div class="tab-pane fade show active" id="admin-tasks" role="tabpanel">
                                        @if($adminTasks->count() > 0)
                                            <div class="table-responsive">
                                                <table class="table table-hover align-middle border-0">
                                                    <thead class="table-light">
                                                        <tr class="text-muted small fw-bold">
                                                            <th>SHIFT ID</th>
                                                            <th>DEVICE LOCATION</th>
                                                            <th>STATUS</th>
                                                            <th class="text-end">ACTION</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($adminTasks as $task)
                                                            <tr>
                                                                <td class="fw-bold text-primary">#{{ $adminTasks->count() - $loop->index }}</td>
                                                                 <td>
                                                                     <div class="fw-semibold">{{ $task->device->name ?? 'N/A' }}</div>
                                                                     <div class="text-muted small mt-1">
                                                                         <div class="d-flex align-items-center gap-1.5 flex-wrap">
                                                                             <span class="fw-semibold text-secondary">{{ $task->device->location ?? 'Global' }}</span>
                                                                             @if($task->device && $task->device->floor)
                                                                                 <span class="badge bg-light text-secondary border px-1.5 py-0.5 rounded-pill" style="font-size: 0.6rem;">{{ $task->device->floor }}</span>
                                                                             @endif
                                                                         </div>
                                                                         @if($task->device)
                                                                             @php
                                                                                 $building = \App\Models\Building::where('name', $task->device->location)->where('floor', $task->device->floor)->first();
                                                                             @endphp
                                                                             @if($building && $building->description)
                                                                                 <small class="d-block text-muted-50 mt-1" style="font-size: 0.70rem; font-style: italic; opacity: 0.85;">{{ $building->description }}</small>
                                                                             @endif
                                                                         @endif
                                                                     </div>
                                                                 </td>
                                                                <td>
                                                                    @php
                                                                        $statusClass = $task->status === 'pending' ? 'bg-danger text-white' : ($task->status === 'in_progress' ? 'bg-warning text-dark' : 'bg-success text-white');
                                                                    @endphp
                                                                    <span class="badge {{ $statusClass }} rounded-pill border-0 px-3 py-1 urban-badge">
                                                                        {{ strtoupper($task->status) }}
                                                                    </span>
                                                                </td>
                                                                <td class="text-end">
                                                                    <button type="button" class="btn btn-sm btn-action rounded-pill" data-bs-toggle="modal" data-bs-target="#proofModal{{ $task->id }}">
                                                                        Update Status <i class="bi bi-chevron-right ms-1"></i>
                                                                    </button>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>

                                            @foreach($adminTasks as $task)
                                                <div class="modal fade" id="proofModal{{ $task->id }}" tabindex="-1" aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered">
                                                        <div class="modal-content border-0 shadow-premium rounded-5 overflow-hidden">
                                                            <div class="modal-header bg-gradient-staff text-white border-0 p-4">
                                                                <h5 class="modal-title fw-bold">
                                                                    <i class="bi bi-pencil-square me-2"></i>Update Task #{{ $adminTasks->count() - $loop->index }}
                                                                </h5>
                                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <form method="POST" action="{{ route('staff.tasks.updateStatus', $task->id) }}" enctype="multipart/form-data">
                                                                @csrf
                                                                <div class="modal-body p-4">
                                                                    <div class="mb-4">
                                                                        <label class="form-label fw-bold text-dark small">OPERATIONAL STATUS</label>
                                                                        <select name="status" class="form-select modern-control rounded-4 shadow-none">
                                                                            <option value="pending" {{ $task->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                                                            <option value="in_progress" {{ $task->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                                                            <option value="completed" {{ $task->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                                                        </select>
                                                                    </div>

                                                                    <div class="mb-4">
                                                                        <label class="form-label fw-bold text-dark small mb-3">
                                                                            <i class="bi bi-camera-fill me-2 text-primary"></i>PROOF OF COMPLETION
                                                                        </label>
                                                                        <div class="file-drop-zone rounded-4 text-center p-4 border-dashed" 
                                                                             onclick="document.getElementById('proof_image{{ $task->id }}').click()"
                                                                             style="cursor: pointer;">
                                                                            <i class="bi bi-cloud-arrow-up display-6 text-primary mb-2 d-block"></i>
                                                                            <p class="mb-1 fw-medium small">Click to upload work proof</p>
                                                                            <input type="file" name="proof_image" id="proof_image{{ $task->id }}" class="d-none" accept="image/*" onchange="previewTaskProof(this, {{ $task->id }})">
                                                                            
                                                                            <div id="taskProofPreviewContainer{{ $task->id }}" class="mt-2 {{ $task->proof_image ? '' : 'd-none' }}">
                                                                                <img id="taskProofPreview{{ $task->id }}" 
                                                                                     src="{{ $task->proof_image ? asset('storage/' . $task->proof_image) : '#' }}" 
                                                                                     class="rounded-3 shadow-sm border" style="max-height: 120px;">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer border-0 p-4 pt-0">
                                                                    <button type="button" class="btn btn-light rounded-pill px-4 fw-bold text-muted" data-bs-dismiss="modal">CANCEL</button>
                                                                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-blue">
                                                                        SAVE CHANGES
                                                                    </button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        @else
                                            <div class="text-center py-5">
                                                <img src="https://cdni.iconscout.com/illustration/premium/thumb/no-data-found-8867280-7225211.png" style="height: 120px; opacity: 0.5;">
                                                <p class="text-muted mt-3">All clear! No pending admin tasks.</p>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Device Tasks -->
                                    <div class="tab-pane fade" id="device-tasks" role="tabpanel">
                                        @if($deviceTasks->count() > 0)
                                            <div class="table-responsive">
                                                <table class="table table-hover align-middle border-0">
                                                    <thead class="table-light">
                                                        <tr class="text-muted small fw-bold">
                                                            <th>SENSOR ALERT</th>
                                                            <th>DEVICE LOCATION</th>
                                                            <th>STATUS</th>
                                                            <th class="text-end">ACTION</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($deviceTasks as $task)
                                                            <tr>
                                                                <td class="fw-bold text-info">#{{ $deviceTasks->count() - $loop->index }}</td>
                                                                 <td>
                                                                     <div class="fw-semibold">{{ $task->device->name ?? 'N/A' }}</div>
                                                                     <div class="text-muted small mt-1">
                                                                         <div class="d-flex align-items-center gap-1.5 flex-wrap">
                                                                             <span class="fw-semibold text-secondary">{{ $task->device->location ?? 'Global' }}</span>
                                                                             @if($task->device && $task->device->floor)
                                                                                 <span class="badge bg-light text-secondary border px-1.5 py-0.5 rounded-pill" style="font-size: 0.6rem;">{{ $task->device->floor }}</span>
                                                                             @endif
                                                                         </div>
                                                                         @if($task->device)
                                                                             @php
                                                                                 $building = \App\Models\Building::where('name', $task->device->location)->where('floor', $task->device->floor)->first();
                                                                             @endphp
                                                                             @if($building && $building->description)
                                                                                 <small class="d-block text-muted-50 mt-1" style="font-size: 0.70rem; font-style: italic; opacity: 0.85;">{{ $building->description }}</small>
                                                                             @endif
                                                                         @endif
                                                                     </div>
                                                                 </td>
                                                                <td>
                                                                    <span class="badge bg-danger rounded-pill border-0 px-3 py-1 urban-badge">FULL BIN</span>
                                                                </td>
                                                                <td class="text-end text-nowrap">
                                                                    <form method="POST" action="{{ route('staff.tasks.updateStatus', $task->id) }}" class="d-inline">
                                                                        @csrf
                                                                        <select name="status" class="form-select form-select-sm modern-select d-inline-block w-auto" onchange="this.form.submit();">
                                                                            <option value="pending" {{ $task->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                                                            <option value="in_progress" {{ $task->status === 'in_progress' ? 'selected' : '' }}>Clearing</option>
                                                                            <option value="completed" {{ $task->status === 'completed' ? 'selected' : '' }}>Cleared</option>
                                                                        </select>
                                                                    </form>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        @else
                                            <div class="text-center py-5">
                                                <img src="https://cdni.iconscout.com/illustration/premium/thumb/empty-box-4811123-4008137.png" style="height: 120px; opacity: 0.5;">
                                                <p class="text-muted mt-3">Smart network is healthy. No sensor alerts.</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Quick Stats / Info -->
                    <div class="col-lg-4">
                        <div class="card border-0 shadow-premium rounded-5 bg-gradient-staff p-4 text-white h-100 overflow-hidden">
                            <h5 class="fw-bold mb-4"><i class="bi bi-info-circle me-2"></i>Shift Info</h5>
                            <div class="d-flex align-items-center mb-4 p-3 glass-item rounded-4">
                                <div class="bg-white text-primary rounded-circle p-2 me-3 fs-3">
                                    <i class="bi bi-person-badge"></i>
                                </div>
                                <div>
                                    <p class="small opacity-75 mb-0 text-white">Logged in as</p>
                                    <h6 class="fw-bold mb-0 text-white">{{ auth()->user()->name }}</h6>
                                </div>
                            </div>


                            <div class="mt-auto">
                                <a href="{{ route('staff.report') }}" class="btn btn-warning w-100 rounded-pill py-3 fw-bold shadow-lg">
                                    <i class="bi bi-exclamation-triangle-fill me-2"></i>NEW REPORT
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bin Status Grid -->
                <div class="d-flex justify-content-between align-items-center mb-4 px-2">
                    <h5 class="fw-bold m-0 text-dark"><i class="bi bi-broadcast-pin me-2 text-primary"></i>Live Sensor Grid</h5>
                    <div class="d-flex align-items-center text-muted small">
                        <span class="pulsating-dot me-2"></span> Real-time monitoring
                    </div>
                </div>

                <div class="row g-4 pb-5">
                    @foreach($devices as $device)
                        <div class="col-md-4 col-xl-3">
                            <div class="card bin-modern rounded-5 border-0 shadow-premium overflow-hidden h-100 animate__animated animate__zoomIn">
                                <div class="card-body p-4">
                                    <div class="d-flex justify-content-between align-items-center mb-4">
                                        <div class="bg-light rounded-circle p-2 icon-box">
                                            <i class="bi bi-trash text-primary fs-4"></i>
                                        </div>
                                        <span class="badge {{ $device->status === 'active' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }} rounded-pill border-0 px-3 py-2 small fw-bold urban-badge">
                                            {{ strtoupper($device->status) }}
                                        </span>
                                    </div>
                                    
                                    <h6 class="fw-bold text-dark mb-1 text-truncate">{{ $device->name }}</h6>
                                    <div class="text-muted small mb-3">
                                        <div class="d-flex align-items-center gap-1.5 flex-wrap">
                                            <i class="bi bi-geo-alt text-primary"></i>
                                            <span>{{ $device->location }}</span>
                                            @if($device->floor)
                                                <span class="badge bg-light text-secondary border px-1.5 py-0.5 rounded-pill" style="font-size: 0.6rem;">{{ $device->floor }}</span>
                                            @endif
                                        </div>
                                        @php
                                            $building = \App\Models\Building::where('name', $device->location)->where('floor', $device->floor)->first();
                                        @endphp
                                        @if($building && $building->description)
                                            <small class="d-block text-muted mt-1" style="font-size: 0.72rem; font-style: italic; opacity: 0.85;">{{ $building->description }}</small>
                                        @endif
                                    </div>

                                    <div class="capacity-gauge mb-4">
                                        @php
                                            $capacity = $device->capacity;
                                            $gaugeColor = $capacity >= 80 ? '#ef4444' : ($capacity >= 50 ? '#f59e0b' : '#3b82f6');
                                        @endphp
                                        <div class="gauge-ring" style="--percent: {{ $capacity }}; --color: {{ $gaugeColor }};">
                                            <div class="gauge-inner">
                                                <h4 class="fw-bold mb-0 {{ $capacity >= 80 ? 'text-danger' : 'text-dark' }}">{{ round($capacity) }}%</h4>
                                                <small class="text-muted" style="font-size: 0.6rem;">FULL</small>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center pt-3 border-top border-light">
                                        <small class="text-muted small"><i class="bi bi-clock-history me-1"></i>{{ $device->updated_at->diffForHumans(null, true) }}</small>
                                        <button class="btn btn-sm btn-light border rounded-pill px-3 fw-bold" style="font-size: 0.7rem;">DETAILS</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Logic remains similar for adminTasks (already in loop) but updated with better styling if needed -->

<style>
    /* BASE SYSTEM COLORS */
    :root {
        --blue-accent: #60a5fa;
        --sidebar-bg: #0f172a;
        --sidebar-active: #3b82f6;
    }

    /* SIDEBAR (Standard) */
    .sidebar { background-color: var(--sidebar-bg); min-height: 100vh; position: sticky; top: 0; z-index: 1000; }
    .sidebar-header { padding: 30px 25px; }
    .logo-box { background: var(--sidebar-active); width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; border-radius: 10px; font-size: 1.2rem; }
    .text-blue-accent { color: var(--blue-accent); }
    .nav-label { color: #64748b; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 1.5px; font-weight: 700; padding: 10px 25px; }
    .custom-nav .nav-link { color: #94a3b8; padding: 12px 25px; display: flex; align-items: center; font-weight: 500; transition: all 0.3s ease; border-left: 4px solid transparent; text-decoration: none; }
    .custom-nav .nav-link i { margin-right: 15px; font-size: 1.1rem; }
    .custom-nav .nav-link:hover { background-color: rgba(255, 255, 255, 0.05); color: #ffffff; padding-left: 30px; }
    .custom-nav .nav-link.active { background: linear-gradient(90deg, rgba(59, 130, 246, 0.15) 0%, rgba(59, 130, 246, 0) 100%); color: var(--blue-accent); border-left-color: var(--sidebar-active); font-weight: 600; }

    /* CONTENT AREA REDESIGN */
    .content-area { background-color: #f1f5f9; min-height: 100vh; }
    
    .header-banner { 
        background: url('https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?q=80&w=2013&auto=format&fit=crop') center/cover no-repeat;
        height: 300px;
        position: relative;
    }
    
    .header-banner .overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(15, 23, 42, 0.95) 0%, rgba(30, 41, 59, 0.75) 100%);
    }

    .glass-clock {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .shadow-premium { box-shadow: 0 15px 35px -5px rgba(0, 0, 0, 0.07), 0 5px 15px -3px rgba(0, 0, 0, 0.04); }

    /* GLASS CARDS */
    .stats-glass {
        padding: 25px;
        border-radius: 28px;
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.1);
        transition: all 0.3s ease;
    }
    .stats-glass:hover { transform: translateY(-5px); }
    .bg-primary-gradient { background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%); }
    .bg-success-gradient { background: linear-gradient(135deg, #10b981 0%, #064e3b 100%); }
    .bg-warning-gradient { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); }
    .bg-info-gradient { background: linear-gradient(135deg, #0ea5e9 0%, #0369a1 100%); }

    .glass-icon { font-size: 3rem; color: rgba(255, 255, 255, 0.2); position: absolute; right: 15px; bottom: 10px; }

    /* MODERN TABS & ELEMENTS */
    .modern-pills .nav-link { background: #f1f5f9; color: #64748b; font-weight: 600; border: 1px solid #e2e8f0; }
    .modern-pills .nav-link.active { background: #3b82f6 !important; color: white !important; border-color: #3b82f6; box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3); }

    .btn-action { background: #f1f5f9; color: #3b82f6; border: none; font-weight: bold; transition: all 0.3s; }
    .btn-action:hover { background: #3b82f6; color: white; }

    .modern-select {
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        padding-left: 10px;
        padding-right: 30px;
        font-weight: 600;
        cursor: pointer;
    }

    .bg-gradient-staff { background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%); }
    .glass-item { background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.1); }

    /* BIN GAUGE */
    .bin-modern { 
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        backdrop-filter: blur(5px);
    }
    .bin-modern:hover { 
        transform: translateY(-8px) scale(1.02); 
        box-shadow: 0 30px 60px -12px rgba(0, 0, 0, 0.15) !important;
    }
    .gauge-ring {
        width: 120px; height: 120px;
        margin: 0 auto;
        border-radius: 50%;
        background: conic-gradient(var(--color) calc(var(--percent) * 1%), #f1f5f9 0);
        display: flex;
        align-items: center; justify-content: center;
        position: relative;
    }
    .gauge-ring::before { content: ""; position: absolute; width: 100px; height: 100px; background: white; border-radius: 50%; box-shadow: inset 0 2px 10px rgba(0,0,0,0.05); }
    .gauge-inner { position: relative; z-index: 1; text-align: center; }

    .urban-badge { letter-spacing: 1px; font-size: 0.65rem; }
    .bg-success-subtle { background-color: rgba(16, 185, 129, 0.1) !important; }
    .bg-warning-subtle { background-color: rgba(245, 158, 11, 0.1) !important; }
    .bg-secondary-subtle { background-color: rgba(100, 116, 139, 0.1) !important; }
    .bg-danger-subtle { background-color: rgba(239, 68, 68, 0.1) !important; }

    .pulsating-dot {
        width: 8px; height: 8px;
        background: #10b981;
        border-radius: 50%;
        display: inline-block;
        animation: pulse 1.5s infinite;
    }
    @keyframes pulse {
        0% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.5); opacity: 0.5; }
        100% { transform: scale(1); opacity: 1; }
    }
</style>

<script>
    // Live Clock
    function updateClock() {
        const now = new Date();
        const timeStr = now.toLocaleTimeString('en-US', { hour12: false });
        document.getElementById('liveTime').textContent = timeStr;
    }
    setInterval(updateClock, 1000);
    updateClock();

    // Task Proof Preview JS
    window.previewTaskProof = function(input, taskId) {
        const container = document.getElementById('taskProofPreviewContainer' + taskId);
        const preview = document.getElementById('taskProofPreview' + taskId);

        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                container.classList.remove('d-none');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Live Bin Update Logic Integration
    document.addEventListener('DOMContentLoaded', function() {
        function updateAllGauges() {
            fetch('/api/sensor/devices/live')
                .then(res => res.json())
                .then(data => {
                    if (data.success && data.data) {
                        data.data.forEach(device => {
                            const cards = document.querySelectorAll('.bin-modern');
                            cards.forEach(card => {
                                if (card.querySelector('h6').textContent.trim() === device.name) {
                                    // Update Gauge
                                    const gauge = card.querySelector('.gauge-ring');
                                    const h4 = card.querySelector('h4');
                                    const percent = Math.round(device.capacity);
                                    const color = percent >= 80 ? '#ef4444' : (percent >= 50 ? '#f59e0b' : '#3b82f6');
                                    
                                    gauge.style.setProperty('--percent', percent);
                                    gauge.style.setProperty('--color', color);
                                    h4.textContent = percent + '%';
                                    h4.classList.toggle('text-danger', percent >= 80);

                                    // Update Status Badge
                                    const badge = card.querySelector('.urban-badge');
                                    badge.textContent = device.status.toUpperCase();
                                    
                                    // Reset classes
                                    badge.className = 'badge rounded-pill border-0 px-3 py-2 small fw-bold urban-badge';
                                    if (device.status === 'active') {
                                        badge.classList.add('bg-success-subtle', 'text-success');
                                    } else if (device.status === 'maintenance') {
                                        badge.classList.add('bg-warning-subtle', 'text-warning');
                                    } else {
                                        badge.classList.add('bg-secondary-subtle', 'text-secondary');
                                    }

                                    // Update Timestamp
                                    const timeSmall = card.querySelector('.bi-clock-history').parentElement;
                                    timeSmall.innerHTML = `<i class="bi bi-clock-history me-1"></i>${device.last_seen}`;
                                }
                            });
                        });
                    }
                });
        }
        setInterval(updateAllGauges, 2000);
    });
</script>

<!-- ANIMATE CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
@endsection