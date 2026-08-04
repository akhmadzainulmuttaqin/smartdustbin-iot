@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">
    <div class="row g-0">
        <div class="col-md-3 col-lg-2 sidebar shadow-lg">
            <div class="sidebar-header d-flex align-items-center">
                <div class="logo-box me-2 shadow-sm">
                    <i class="bi bi-recycle text-white"></i>
                </div>
                <h5 class="m-0 fw-bold text-white">Admin <span class="text-blue-accent">Panel</span></h5>
            </div>

            <nav class="nav flex-column custom-nav">
                <div class="nav-label">Main Menu</div>
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill"></i> Dashboard
                </a>
                <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
                    <i class="bi bi-people-fill"></i> Manage Users
                </a>
                <a href="{{ route('admin.devices.index') }}" class="nav-link {{ request()->routeIs('admin.devices*') ? 'active' : '' }}">
                    <i class="bi bi-cpu-fill"></i> Manage Devices
                </a>
                <a href="{{ route('admin.buildings.index') }}" class="nav-link {{ request()->routeIs('admin.buildings*') ? 'active' : '' }}">
                    <i class="bi bi-geo-alt-fill"></i> Register Mall Area
                </a>
                <a href="{{ route('admin.reports.index') }}" class="nav-link inbox-link {{ request()->routeIs('admin.reports*') ? 'active' : '' }}">
                    <i class="bi bi-envelope-fill"></i> Inbox Reports
                    @if($activeReportsCount > 0)
                        <span class="badge bg-danger rounded-pill badge-notification ms-auto">{{ $activeReportsCount }}</span>
                    @endif
                </a>

                <div class="nav-label mt-4">Operations</div>
                <a href="{{ route('admin.tasks.index') }}" class="nav-link {{ request()->routeIs('admin.tasks*') ? 'active' : '' }}">
                    <i class="bi bi-clipboard-check-fill"></i> Assign Tasks
                </a>
                <a href="{{ route('admin.analytics.index') }}" class="nav-link {{ request()->routeIs('admin.analytics*') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart-line-fill"></i> Analytics
                </a>
                <a href="{{ route('admin.history.index') }}" class="nav-link {{ request()->routeIs('admin.history*') ? 'active' : '' }}">
                    <i class="bi bi-clock-history"></i> History
                </a>
                <a href="{{ route('admin.profile') }}" class="nav-link {{ request()->routeIs('admin.profile*') ? 'active' : '' }}">
                    <i class="bi bi-person-badge-fill"></i> Profile Admin
                </a>

                <div class="sidebar-footer mt-auto">
                    <hr class="mx-3 border-secondary opacity-25">
                    <a href="{{ route('logout') }}" class="nav-link text-danger logout-btn" 
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </div>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </nav>
        </div>

        <div class="col-md-9 col-lg-10 content-area">
            <div class="d-flex justify-content-between align-items-center mb-4 px-4 pt-4 header-top-nav">
                <div class="company-brand-wrapper p-2 px-3 rounded-pill bg-white border shadow-sm animate__animated animate__fadeInLeft">
                    <div class="d-flex align-items-center">
                        <div class="brand-icon-circle me-3 shadow-sm">
                            <i class="bi bi-building-fill"></i>
                        </div>
                        <div class="brand-info">
                            <h4 class="fw-800 text-dark m-0 tracking-tightest">
                                <span class="text-primary">{{ explode(' ', auth()->user()->company->name ?? 'Admin')[0] }}</span> 
                                {{ implode(' ', array_slice(explode(' ', auth()->user()->company->name ?? 'Control Center'), 1)) }}
                            </h4>
                            <div class="d-flex align-items-center">
                                <span class="status-dot-mini me-1"></span>
                                <small class="text-muted fw-600 x-small-text text-uppercase tracking-wider">Enterprise Intelligence</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="header-right-actions d-flex align-items-center">
                    <div class="status-pill px-3 py-2 rounded-pill bg-white border shadow-sm d-flex align-items-center animate__animated animate__fadeInRight">
                        <span class="pulsating-dot-green me-2"></span>
                        <small class="fw-bold text-dark x-small-text">SYSTEM ONLINE</small>
                    </div>
                </div>
            </div>

            <div class="px-4 pb-5">
                @if(session('success'))
                    <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show rounded-4 mb-4" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger border-0 shadow-sm alert-dismissible fade show rounded-4 mb-4" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> <strong>Error!</strong> Please check your input.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="admin-card shadow-sm rounded-4 border-0">
                    @yield('admin_content')
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');
    
    :root {
        --sidebar-bg: #0f172a;
        --sidebar-active: #3b82f6; /* Matching Blue */
        --text-muted: #94a3b8;
        --nav-hover: rgba(255, 255, 255, 0.05);
        --blue-accent: #60a5fa;
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background-color: #f8fafc;
    }

    /* Sidebar Styling */
    .sidebar {
        background-color: var(--sidebar-bg);
        min-height: 100vh;
        position: sticky;
        top: 0;
        z-index: 1000;
    }

    .sidebar-header { padding: 30px 25px; }
    
    .logo-box {
        background: var(--sidebar-active);
        width: 35px; height: 35px;
        display: flex; align-items: center; justify-content: center;
        border-radius: 10px; font-size: 1.2rem;
    }

    .text-blue-accent { color: var(--blue-accent); }

    .nav-label {
        color: var(--text-muted); font-size: 0.7rem;
        text-transform: uppercase; letter-spacing: 1.5px;
        font-weight: 700; padding: 10px 25px;
    }

    .custom-nav .nav-link {
        color: var(--text-muted); padding: 12px 25px;
        display: flex; align-items: center;
        font-weight: 500; transition: all 0.3s ease;
        border-left: 4px solid transparent;
    }

    .custom-nav .nav-link i { margin-right: 15px; font-size: 1.1rem; }

    .custom-nav .nav-link:hover {
        background-color: var(--nav-hover);
        color: white;
        padding-left: 30px;
    }

    .custom-nav .nav-link.active {
        background: linear-gradient(90deg, rgba(59, 130, 246, 0.15) 0%, rgba(59, 130, 246, 0) 100%);
        color: var(--blue-accent);
        border-left-color: var(--sidebar-active);
        font-weight: 600;
    }

    .inbox-link:hover {
        background-color: rgba(96, 165, 250, 0.1) !important; /* Lighter blue background */
        color: #93c5fd !important; /* Lighter blue text */
    }

    .badge-notification {
        font-size: 0.7rem;
        padding: 0.35em 0.65em;
        box-shadow: 0 2px 4px rgba(239, 68, 68, 0.3);
    }

    /* Content Area */
    .content-area { background-color: #f8fafc; min-height: 100vh; }

    .admin-card {
        background: white;
        padding: 25px;
        border: 1px solid #e2e8f0;
    }

    .sidebar-footer { padding-bottom: 30px; }

    .logout-btn:hover {
        background: rgba(239, 68, 68, 0.1) !important;
        color: #ef4444 !important;
    }

    /* Branding Refined */
    .company-brand-wrapper {
        border-color: rgba(0,0,0,0.05) !important;
        transition: all 0.3s ease;
    }
    .company-brand-wrapper:hover {
        transform: translateX(5px);
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05) !important;
    }
    .brand-icon-circle {
        width: 38px;
        height: 38px;
        background: linear-gradient(135deg, #3b82f6, #1d4ed8);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
    }
    .x-small-text { font-size: 0.6rem; }
    .status-dot-mini {
        width: 6px;
        height: 6px;
        background: #10b981;
        border-radius: 50%;
    }
    .status-pill {
        border-color: rgba(0,0,0,0.05) !important;
    }
    .pulsating-dot-green {
        width: 8px;
        height: 8px;
        background: #10b981;
        border-radius: 50%;
        box-shadow: 0 0 0 rgba(16, 185, 129, 0.4);
        animation: pulse-green-mini 2s infinite;
    }
    @keyframes pulse-green-mini {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
        70% { transform: scale(1); box-shadow: 0 0 0 6px rgba(16, 185, 129, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
    }

    @media (max-width: 768px) {
        .sidebar { min-height: auto; }
    }
</style>
@endsection