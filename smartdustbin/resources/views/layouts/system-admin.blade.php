@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">
    <div class="row g-0">
        <div class="col-md-3 col-lg-2 sidebar shadow-lg">
            <div class="sidebar-header d-flex align-items-center">
                <div class="logo-box me-2 shadow-sm">
                    <i class="bi bi-shield-check text-white"></i>
                </div>
                <h5 class="m-0 fw-bold text-white">System <span class="text-purple-accent">Admin</span></h5>
            </div>

            <nav class="nav flex-column custom-nav">
                <div class="nav-label">Main Menu</div>
                <a href="{{ route('system-admin.dashboard') }}" class="nav-link {{ request()->routeIs('system-admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a href="{{ route('system-admin.admins.index') }}" class="nav-link {{ request()->routeIs('system-admin.admins.*') ? 'active' : '' }}">
                    <i class="bi bi-person-badge-fill"></i> Manage Admins
                </a>

                <div class="nav-label mt-4">System</div>
                <a href="#" class="nav-link">
                    <i class="bi bi-gear-fill"></i> Global Settings
                </a>
                <a href="#" class="nav-link">
                    <i class="bi bi-activity"></i> System Logs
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
            <div class="d-flex justify-content-between align-items-center mb-4 px-4 pt-4">
                <div>
                    <h4 class="fw-bold text-dark m-0">System Authority Console</h4>
                    <small class="text-muted">Master Control & Admin Oversight</small>
                </div>
                <div class="badge bg-white shadow-sm text-dark p-2 border rounded-3">
                    <span class="text-purple-accent me-1">●</span> <small class="fw-semibold">System Online</small>
                </div>
            </div>

            <div class="px-4 pb-5">
                @if(session('success'))
                    <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show rounded-4 mb-4" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger border-0 shadow-sm alert-dismissible fade show rounded-4 mb-4" role="alert">
                        <i class="bi bi-exclamation-octagon-fill me-2"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="system-card shadow-sm rounded-4 border-0">
                    @yield('system_content')
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');
    
    :root {
        --sidebar-bg: #1e1b4b; /* Deep Indigo */
        --sidebar-active: #8b5cf6; /* Vibrant Purple */
        --text-muted: #94a3b8;
        --nav-hover: rgba(255, 255, 255, 0.05);
        --purple-accent: #a78bfa;
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background-color: #f1f5f9;
    }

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

    .text-purple-accent { color: var(--purple-accent); }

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
        background: linear-gradient(90deg, rgba(139, 92, 246, 0.15) 0%, rgba(139, 92, 246, 0) 100%);
        color: var(--purple-accent);
        border-left-color: var(--sidebar-active);
        font-weight: 600;
    }

    .content-area { background-color: #f1f5f9; min-height: 100vh; }

    .system-card {
        background: white;
        padding: 25px;
        border: 1px solid #e2e8f0;
    }

    .sidebar-footer { padding-bottom: 30px; }

    .logout-btn:hover {
        background: rgba(239, 68, 68, 0.1) !important;
        color: #ef4444 !important;
    }

    @media (max-width: 768px) {
        .sidebar { min-height: auto; }
    }
</style>
@endsection
