@extends('layouts.admin')

@section('admin_content')
<div class="container-fluid p-0">
<div class="overview-heading"><div><span class="eyebrow">OVERVIEW</span><h1>Admin Dashboard<span>.</span></h1><p>Welcome back, {{ auth()->user()->name }}. Manage your bins, staff and tasks.</p></div><span class="workspace-date"><i class="bi bi-calendar3" aria-hidden="true"></i> {{ now()->format('d M Y') }}</span></div>
<section class="overview-banner compact-banner"><div><span class="banner-kicker">{{ auth()->user()->company->name ?? 'YOUR ORGANIZATION' }}</span><h2>Manage your work.<br>Keep spaces clean.</h2><p>{{ $activeDevices }} of {{ $totalDevices }} devices marked active. @if($fullBins > 0) {{ $fullBins }} bins need attention. @else No full bins need attention. @endif</p></div><div class="banner-art" aria-hidden="true"><div class="orbit orbit-one"></div><div class="orbit orbit-two"></div><div class="orbit-center"><i class="bi bi-recycle"></i></div><span class="orbit-node node-one"><i class="bi bi-trash3"></i></span><span class="orbit-node node-two"><i class="bi bi-broadcast"></i></span></div></section>
    <div class="px-4 pb-5">
        <div class="workspace-quick-actions mb-4">
            <div><span class="eyebrow">DAILY OPERATIONS</span><strong>Keep your spaces running smoothly.</strong></div>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-outline-primary" href="{{ route('admin.devices.create') }}"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Add device</a>
                <a class="btn btn-primary" href="{{ route('admin.tasks.create') }}"><i class="bi bi-clipboard-plus me-1" aria-hidden="true"></i> Assign task</a>
            </div>
        </div>
        <!-- Stats Row -->
        <div class="row g-4 mb-5 statistics-grid statistics-grid--4">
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
                        <span class="badge bg-white bg-opacity-20 rounded-pill small">Registered bins</span>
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
                        <i class="bi bi-arrow-up-circle-fill me-1 text-white"></i> {{ $totalDevices > 0 ? number_format(($activeDevices / $totalDevices) * 100, 1) : 0 }}% active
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

        @include('partials.device-monitor')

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
                                <p class="text-muted small mb-0">Manage your team, devices and tasks.</p>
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
                                <h4 class="fw-bold mb-1 text-dark">Reports & Analytics</h4>
                                <p class="text-muted small mb-0">View bin fill levels and waste trends.</p>
                            </div>
                        </div>
                        <a href="{{ route('admin.analytics.index') }}" class="btn btn-analytics mt-2 shadow-sm">
                            <div class="d-flex justify-content-between align-items-center w-100">
                                <span class="fw-bold">VIEW ANALYTICS</span>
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



<!-- Add Animate.css -->

@endsection
