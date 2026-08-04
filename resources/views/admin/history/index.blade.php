@extends('layouts.admin')

@section('admin_content')
<div class="p-0">
    <!-- Premium Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-5 animate__animated animate__fadeIn">
        <div>
            <span class="badge bg-warning-subtle text-warning-emphasis mb-2 px-3 py-2 rounded-pill fw-bold urban-badge shadow-sm border border-warning-subtle">
                <i class="bi bi-clock-history me-1"></i> OPERATIONAL ARCHIVE
            </span>
            <h2 class="fw-bold text-dark m-0">History</h2>
            <p class="text-muted small mb-0">System audit trail: detailed logs of device health, collection cycles, and administrative changes.</p>
        </div>
        <div class="text-end">
            <div class="live-status-indicator bg-white border rounded-pill px-3 py-1 shadow-sm d-inline-flex align-items-center">
                <span class="pulsating-dot bg-warning me-2"></span>
                <span class="small fw-bold text-muted uppercase" style="letter-spacing: 1px;">Live Auditing</span>
            </div>
        </div>
    </div>

    <!-- Archival Overview Stats -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="stats-glass bg-primary-gradient animate__animated animate__fadeInUp">
                <div class="d-flex align-items-center">
                    <div class="glass-icon-circle me-3">
                        <i class="bi bi-cpu"></i>
                    </div>
                    <div>
                        <p class="text-white-50 small fw-bold mb-1 uppercase tracking-wider">HARDWARE UNITS</p>
                        <h4 class="fw-bold text-white mb-0">{{ $totalDevices }} Devices</h4>
                    </div>
                </div>
                <div class="overlay-icon"><i class="bi bi-wifi"></i></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-glass bg-success-gradient animate__animated animate__fadeInUp" style="animation-delay: 0.1s;">
                <div class="d-flex align-items-center">
                    <div class="glass-icon-circle me-3">
                        <i class="bi bi-activity"></i>
                    </div>
                    <div>
                        <p class="text-white-50 small fw-bold mb-1 uppercase tracking-wider">NETWORK STATUS</p>
                        <h4 class="fw-bold text-white mb-0">{{ $activeDevices }} Online</h4>
                    </div>
                </div>
                <div class="overlay-icon text-success-light"><i class="bi bi-broadcast"></i></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-glass bg-warning-gradient animate__animated animate__fadeInUp" style="animation-delay: 0.2s;">
                <div class="d-flex align-items-center">
                    <div class="glass-icon-circle me-3">
                        <i class="bi bi-recycle"></i>
                    </div>
                    <div>
                        <p class="text-white-50 small fw-bold mb-1 uppercase tracking-wider">JOB COMPLETIONS</p>
                        <h4 class="fw-bold text-white mb-0">{{ $completedTasksCount }} Clearances</h4>
                    </div>
                </div>
                <div class="overlay-icon overflow-visible"><i class="bi bi-trash-fill"></i></div>
            </div>
        </div>
    </div>

    <!-- Navigation Hub -->
    <div class="row g-4">
        <!-- Collection Records Card -->
        <div class="col-md-6 animate__animated animate__fadeInLeft">
            <div class="archival-nav-card group h-100 shadow-premium bg-white rounded-5 p-4 transition-all">
                <div class="icon-portal bg-success-subtle mb-4">
                    <i class="bi bi-clipboard-data-fill text-success fs-1"></i>
                </div>
                <h4 class="fw-bold text-dark mb-2">Collection Records</h4>
                <p class="text-muted small mb-4" style="line-height: 1.6;">
                    Comprehensive history of bin clearance events. Monitor sensor-triggered emptying cycles and staff performance metrics across all zones.
                </p>
                <div class="d-flex align-items-center justify-content-between mt-auto">
                    <div class="small fw-bold text-muted uppercase tracking-wider urban-badge">
                        <i class="bi bi-dot text-success fs-4 align-middle"></i> Operational Logs
                    </div>
                    <a href="{{ route('admin.history.collection-records') }}" class="btn btn-action-pill bg-success text-white border-0 px-4 py-2 fw-bold shadow-sm transition-all">
                        Access Feed <i class="bi bi-box-arrow-in-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Admin Activities Card -->
        <div class="col-md-6 animate__animated animate__fadeInRight">
            <div class="archival-nav-card group h-100 shadow-premium bg-white rounded-5 p-4 transition-all">
                <div class="icon-portal bg-warning-subtle mb-4">
                    <i class="bi bi-shield-lock-fill text-warning fs-1"></i>
                </div>
                <h4 class="fw-bold text-dark mb-2">Admin Activities</h4>
                <p class="text-muted small mb-4" style="line-height: 1.6;">
                    Strategic audit trail of all administrative operations. Track hardware registration, user modifications, and system-level configuration changes.
                </p>
                <div class="d-flex align-items-center justify-content-between mt-auto">
                    <div class="small fw-bold text-muted uppercase tracking-wider urban-badge">
                        <i class="bi bi-dot text-warning fs-4 align-middle"></i> Security Audit
                    </div>
                    <a href="{{ route('admin.history.admin-activities') }}" class="btn btn-action-pill bg-warning text-white border-0 px-4 py-2 fw-bold shadow-sm transition-all">
                        Enter Vault <i class="bi bi-shield-shaded ms-2"></i>
                    </a>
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
        padding: 25px;
        border-radius: 24px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
    }
    .stats-glass:hover { transform: translateY(-8px); box-shadow: 0 25px 50px -12px rgba(0,0,0,0.15); }
    
    .bg-primary-gradient { background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%); }
    .bg-success-gradient { background: linear-gradient(135deg, #10b981 0%, #064e3b 100%); }
    .bg-warning-gradient { background: linear-gradient(135deg, #f59e0b 0%, #92400e 100%); }

    .glass-icon-circle {
        width: 48px; height: 48px;
        background: rgba(255, 255, 255, 0.15);
        border-radius: 15px;
        display: flex; align-items: center; justify-content: center;
        color: white; font-size: 1.5rem;
    }
    .overlay-icon {
        position: absolute; right: -15px; bottom: -15px;
        font-size: 5.5rem; opacity: 0.1; color: white;
    }

    /* Interactive Hub Cards */
    .archival-nav-card {
        border: 1px solid transparent;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .archival-nav-card:hover { 
        transform: scale(1.02); 
        border-color: rgba(59, 130, 246, 0.1);
        background: #fdfefe !important;
    }
    
    .icon-portal {
        width: 80px; height: 80px;
        border-radius: 30px;
        display: flex; align-items: center; justify-content: center;
        transition: all 0.5s ease;
    }
    .archival-nav-card:hover .icon-portal { transform: rotate(5deg) scale(1.1); }
    
    .bg-success-subtle { background-color: rgba(16, 185, 129, 0.1) !important; }
    .bg-warning-subtle { background-color: rgba(245, 158, 11, 0.1) !important; }

    .btn-action-pill:hover { 
        transform: translateX(5px); 
        box-shadow: 0 10px 20px -5px rgba(0, 0, 0, 0.2) !important; 
    }

    /* Live Status Animation */
    .pulsating-dot {
        width: 8px; height: 8px; border-radius: 50%;
        animation: pulse-warn 2s infinite;
    }
    @keyframes pulse-warn {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.7); }
        70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(245, 158, 11, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(245, 158, 11, 0); }
    }

    .transition-all { transition: all 0.25s ease; }
    .uppercase { text-transform: uppercase; }
    .tracking-wider { letter-spacing: 0.1em; }
</style>

<!-- Add Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
@endsection
