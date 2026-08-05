@extends('layouts.admin')

@section('admin_content')
<div class="container-fluid p-0">
    <!-- Admin Hero Banner -->
    <div class="admin-hero banner-glass mb-4">
        <div class="overlay p-5 d-flex align-items-center">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-md-7">
                        <span class="badge bg-primary text-white mb-2 px-3 py-2 rounded-pill fw-bold urban-badge shadow-sm animate__animated animate__fadeInDown">
                            <i class="bi bi-building me-1"></i> {{ strtoupper(auth()->user()->company->name ?? 'System Control Center') }}
                        </span>
                        <h1 class="display-5 fw-bold text-white mb-2 animate__animated animate__fadeInLeft">Admin Dashboard</h1>
                        <p class="text-white-50 fs-5 mb-0 animate__animated animate__fadeInUp animate__delay-1s">
                            Welcome back, <span class="text-white fw-bold">{{ auth()->user()->name }}</span>. Monitoring active for <span class="text-blue-accent fw-bold">{{ auth()->user()->company->name ?? 'Global Network' }}</span>.
                        </p>
                    </div>
                    <div class="col-md-5 text-md-end mt-4 mt-md-0">
                        <div class="glass-status p-3 rounded-4 d-inline-block shadow-sm animate__animated animate__fadeInRight">
                            <div class="d-flex align-items-center text-white">
                                <div class="pulse-green me-3"></div>
                                <div>
                                    <h5 class="mb-0 fw-bold">Online</h5>
                                    <small class="opacity-75">All sensors communicating</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="px-4 pb-5">
        <!-- Stats Row -->
        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="stats-glass bg-primary-gradient animate__animated animate__fadeInUp">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-white-50 small fw-bold mb-1 uppercase tracking-wider">TOTAL DUSTBINS</p>
                            <h2 class="display-6 fw-bold text-white mb-0">{{ $totalDevices }}</h2>
                        </div>
                        <div class="glass-icon"><i class="bi bi-trash3-fill"></i></div>
                    </div>
                    <div class="mt-3 d-flex align-items-center">
                        <span class="badge bg-white bg-opacity-20 rounded-pill small">System Managed</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-glass bg-success-gradient animate__animated animate__fadeInUp" style="animation-delay: 0.1s">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-white-50 small fw-bold mb-1 uppercase tracking-wider">ACTIVE DEVICES</p>
                            <h2 class="display-6 fw-bold text-white mb-0">{{ $activeDevices }}</h2>
                        </div>
                        <div class="glass-icon"><i class="bi bi-broadcast-pin"></i></div>
                    </div>
                    <div class="mt-3 d-flex align-items-center text-white-50 small">
                        <i class="bi bi-arrow-up-circle-fill me-1 text-white"></i> {{ $totalDevices > 0 ? number_format(($activeDevices / $totalDevices) * 100, 1) : 0 }}% Coverage
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-glass bg-warning-gradient animate__animated animate__fadeInUp" style="animation-delay: 0.2s">
                    <div class="d-flex justify-content-between align-items-start text-dark">
                        <div>
                            <p class="text-black-50 small fw-bold mb-1 uppercase tracking-wider">FULL BINS</p>
                            <h2 class="display-6 fw-bold mb-0">{{ $fullBins }}</h2>
                        </div>
                        <div class="glass-icon"><i class="bi bi-exclamation-octagon-fill"></i></div>
                    </div>
                    <div class="mt-3 d-flex align-items-center text-black-50 small">
                        @if($fullBins > 0)
                            <span class="text-danger fw-bold"><i class="bi bi-megaphone-fill me-1"></i> Action Required</span>
                        @else
                            <i class="bi bi-check-circle-fill me-1"></i> No Alerts
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-glass bg-info-gradient animate__animated animate__fadeInUp" style="animation-delay: 0.3s">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-white-50 small fw-bold mb-1 uppercase tracking-wider">MAINTENANCE</p>
                            <h2 class="display-6 fw-bold text-white mb-0">{{ $totalDevices - $activeDevices }}</h2>
                        </div>
                        <div class="glass-icon"><i class="bi bi-tools"></i></div>
                    </div>
                    <div class="mt-3 d-flex align-items-center text-white-50 small">
                        <i class="bi bi-info-circle me-1 text-white"></i> Offline or repairs
                    </div>
                </div>
            </div>
        </div>

        <!-- Real-Time Grid -->
        <div class="card border-0 shadow-premium rounded-5 overflow-hidden bg-white mb-5 animate__animated animate__fadeIn">
            <div class="card-header bg-white border-0 p-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold m-0"><i class="bi bi-activity text-primary me-2"></i>Live Device Monitoring</h5>
                <div class="d-flex align-items-center">
                    <span class="pulsating-dot me-2"></span>
                    <small class="text-muted fw-bold small">REAL-TIME MONITORING</small>
                </div>
            </div>
            <div class="card-body p-4">
                @if($devices->count() > 0)
                    <div class="row g-4">
                        @foreach($devices as $device)
                            <div class="col-md-4">
                                <div class="device-card-premium rounded-4 border p-3 h-100 transition-all">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <div>
                                            <h6 class="fw-bold text-dark m-0">{{ $device->name }}</h6>
                                            <div class="text-muted small mt-1">
                                                <div class="d-flex align-items-center gap-1.5 flex-wrap">
                                                    <i class="bi bi-geo-alt-fill text-primary"></i>
                                                    <span>{{ $device->location ?? 'Global' }}</span>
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
                                        </div>
                                        <span class="badge {{ $device->status === 'active' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }} rounded-pill px-3 py-1 urban-badge">
                                            {{ strtoupper($device->status) }}
                                        </span>
                                    </div>

                                    <div class="row align-items-center mb-3">
                                        <div class="col-6">
                                            @php
                                                $capacity = $device->capacity ?? 0;
                                                $gaugeColor = $capacity >= 80 ? '#ef4444' : ($capacity >= 50 ? '#f59e0b' : '#3b82f6');
                                            @endphp
                                            <div class="gauge-compact" style="--percent: {{ $capacity }}; --color: {{ $gaugeColor }};">
                                                <div class="gauge-inner">
                                                    <span class="fw-bold {{ $capacity >= 80 ? 'text-danger' : 'text-primary' }}">{{ round($capacity) }}%</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="mb-2">
                                                <small class="text-muted d-block lh-1 small mb-1">SERIAL ID</small>
                                                <span class="fw-bold small text-dark">{{ $device->serial_number ?? 'N/A' }}</span>
                                            </div>
                                            <div>
                                                <small class="text-muted d-block lh-1 small mb-1">HEALTH</small>
                                                @if($device->status === 'active')
                                                    <span class="text-success small fw-bold">OPTIMAL</span>
                                                @else
                                                    <span class="text-warning small fw-bold">CHECKUP</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center pt-3 border-top border-light mt-auto">
                                        <small class="text-muted small" style="font-size: 0.65rem;">Updated {{ $device->last_seen ? $device->last_seen->diffForHumans() : 'Never' }}</small>
                                        <a href="{{ route('admin.devices.edit', $device) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1 fw-bold" style="font-size: 0.7rem;">
                                            COMMAND <i class="bi bi-terminal ms-1"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5">
                        <img src="https://cdni.iconscout.com/illustration/premium/thumb/empty-state-4811123-4008137.png" style="height: 150px; opacity: 0.6;">
                        <p class="text-muted mt-3">No dustbins registered in the system yet.</p>
                        <a href="{{ route('admin.devices.create') }}" class="btn btn-primary rounded-pill px-5 py-2 shadow-blue fw-bold">
                            <i class="bi bi-plus-lg me-1"></i>ADD FIRST BIN
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Management Sections -->
        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <div class="system-management-card card border-0 shadow-premium rounded-5 h-100 p-4 transition-all hover-lift overflow-hidden position-relative bg-white">
                    <div class="card-body position-relative z-1 p-0">
                        <div class="d-flex align-items-center mb-4">
                            <div class="management-icon-box me-3">
                                <i class="bi bi-stack"></i>
                            </div>
                            <div>
                                <h4 class="fw-bold mb-0 text-dark">System Management</h4>
                                <p class="text-muted small mb-0">Core organizational control & workflows</p>
                            </div>
                        </div>
                        <div class="row g-4 justify-content-center">
                            <div class="col-4">
                                <a href="{{ route('admin.users.index') }}" class="management-nav-item">
                                    <div class="nav-icon"><i class="bi bi-people"></i></div>
                                    <span class="nav-text">Users</span>
                                </a>
                            </div>
                            <div class="col-4">
                                <a href="{{ route('admin.devices.index') }}" class="management-nav-item">
                                    <div class="nav-icon"><i class="bi bi-cpu"></i></div>
                                    <span class="nav-text">Devices</span>
                                </a>
                            </div>
                            <div class="col-4">
                                <a href="{{ route('admin.tasks.index') }}" class="management-nav-item">
                                    <div class="nav-icon"><i class="bi bi-clipboard-check"></i></div>
                                    <span class="nav-text">Tasks</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card border-0 shadow-premium rounded-5 h-100 p-4 transition-all hover-lift overflow-hidden position-relative bg-white">
                    <div class="card-body position-relative z-1 p-0">
                        <div class="d-flex align-items-center mb-4">
                            <div class="management-icon-box bg-info-subtle text-info me-3">
                                <i class="bi bi-bar-chart-line"></i>
                            </div>
                            <div>
                                <h4 class="fw-bold mb-1 text-dark">Big Data & Insights</h4>
                                <p class="text-muted small mb-0">Analytics, trends and efficiency reports</p>
                            </div>
                        </div>
                        <a href="{{ route('admin.analytics.index') }}" class="btn btn-analytics mt-2 shadow-sm">
                            <div class="d-flex justify-content-between align-items-center w-100">
                                <span class="fw-bold">LAUNCH ANALYTICS SUITE</span>
                                <i class="bi bi-arrow-right-circle-fill fs-4"></i>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Premium Root & Typography */
    .shadow-premium { box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.08); }
    .urban-badge { letter-spacing: 1.5px; font-size: 0.65rem; font-weight: 800; }
    
    /* Hero Banner */
    .admin-hero {
        background: url('https://images.unsplash.com/photo-1449824913935-59a10b8d2000?q=80&w=2070&auto=format&fit=crop') center/cover no-repeat;
        min-height: 280px;
        position: relative;
        overflow: hidden;
    }
    .admin-hero .overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(15, 23, 42, 0.98) 0%, rgba(30, 41, 59, 0.8) 100%);
    }

    .glass-status {
        background: rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.12);
        padding: 20px !important;
    }

    /* Stats Cards */
    .stats-glass {
        padding: 25px;
        border-radius: 30px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        position: relative;
        overflow: hidden;
        transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        height: 100%;
    }
    .stats-glass:hover { transform: translateY(-10px); }
    .bg-primary-gradient { background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%); }
    .bg-success-gradient { background: linear-gradient(135deg, #10b981 0%, #064e3b 100%); }
    .bg-warning-gradient { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); }
    .bg-info-gradient { background: linear-gradient(135deg, #0ea5e9 0%, #0369a1 100%); }
    
    .glass-icon { font-size: 3.5rem; color: rgba(255, 255, 255, 0.15); position: absolute; right: 10px; bottom: -5px; }

    /* Device Card Grid */
    .device-card-premium { border: 1px solid #f1f5f9; background-color: #fff; transition: all 0.3s ease; display: flex; flex-direction: column; }
    .device-card-premium:hover { border-color: #3b82f6; box-shadow: 0 10px 20px -10px rgba(59, 130, 246, 0.2); }

    /* Compact Gauge */
    .gauge-compact {
        width: 80px; height: 80px;
        border-radius: 50%;
        background: conic-gradient(var(--color) calc(var(--percent) * 1%), #f1f5f9 0);
        display: flex;
        align-items: center; justify-content: center;
        position: relative;
    }
    .gauge-compact::before { content: ""; position: absolute; width: 64px; height: 64px; background: white; border-radius: 50%; }
    .gauge-inner { position: relative; z-index: 1; font-size: 1.1rem; }

    /* System Management Refined */
    .management-icon-box {
        width: 60px;
        height: 60px;
        background: #dbeafe;
        color: #2563eb;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
    }

    .management-nav-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 25px 15px;
        background: #f8fafc;
        border-radius: 28px;
        text-decoration: none;
        transition: all 0.3s ease;
        border: 1px solid rgba(0,0,0,0.03);
        height: 100%;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
    }
    
    .management-nav-item .nav-icon {
        font-size: 1.8rem;
        color: #1e293b;
        margin-bottom: 8px;
        transition: transform 0.3s ease;
    }
    
    .management-nav-item .nav-text {
        font-weight: 700;
        color: #1e293b;
        font-size: 0.9rem;
    }

    .management-nav-item:hover {
        background: #ffffff;
        transform: translateY(-5px);
        box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
        border-color: #3b82f6;
    }
    
    .management-nav-item:hover .nav-icon {
        color: #2563eb;
        transform: scale(1.1);
    }

    .btn-analytics {
        display: block;
        padding: 25px;
        background: linear-gradient(90deg, #0ea5e9, #2563eb);
        color: white;
        border-radius: 24px;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    .btn-analytics:hover { transform: scale(1.02); box-shadow: 0 10px 25px -5px rgba(59, 130, 246, 0.4); color: white; }

    /* Animations & Polish */
    .pulsating-dot {
        width: 10px; height: 10px;
        background: #10b981;
        border-radius: 50%;
        animation: pulse-dot 1.5s infinite;
    }
    @keyframes pulse-dot {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
        70% { transform: scale(1.1); box-shadow: 0 0 0 6px rgba(16, 185, 129, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
    }

    .pulse-green {
        width: 12px; height: 12px;
        background: #22c55e;
        border-radius: 50%;
        box-shadow: 0 0 15px #22c55e;
    }

    .corner-blob {
        position: absolute;
        width: 150px; height: 150px;
        bottom: -75px; right: -75px;
        border-radius: 50%;
        opacity: 0.05;
        z-index: 0;
    }

    .hover-lift:hover { transform: translateY(-5px); }
    .shadow-blue { box-shadow: 0 10px 15px -3px rgba(59, 130, 246, 0.4); }

    .transition-all { transition: all 0.25s ease; }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        function updateAdminGauges() {
            fetch('/api/sensor/devices/live')
                .then(res => res.json())
                .then(data => {
                    if (data.success && data.data) {
                        data.data.forEach(device => {
                            const cards = document.querySelectorAll('.device-card-premium');
                            cards.forEach(card => {
                                if (card.querySelector('h6').textContent.trim() === device.name) {
                                    const gauge = card.querySelector('.gauge-compact');
                                    const span = card.querySelector('.gauge-inner span');
                                    const percent = Math.round(device.capacity);
                                    const color = percent >= 80 ? '#ef4444' : (percent >= 50 ? '#f59e0b' : '#3b82f6');
                                    
                                    gauge.style.setProperty('--percent', percent);
                                    gauge.style.setProperty('--color', color);
                                    span.textContent = percent + '%';
                                    span.classList.toggle('text-danger', percent >= 80);
                                    span.classList.toggle('text-primary', percent < 80);
                                }
                            });
                        });
                    }
                });
        }
        setInterval(updateAdminGauges, 2000);
    });
</script>

<!-- Add Animate.css -->

@endsection