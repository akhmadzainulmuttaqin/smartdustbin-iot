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
                    <a href="{{ route('staff.profile') }}" class="nav-link {{ request()->routeIs('staff.profile*') ? 'active' : '' }}">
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
                    <h2 class="fw-bold text-dark m-0">My Profile</h2>
                    <p class="text-muted small mb-0">Manage your personal information and account settings</p>
                </div>
                <a href="{{ route('staff.dashboard') }}" class="btn btn-light border rounded-pill px-4 py-2 fw-bold shadow-sm animate__animated animate__fadeInRight transition-all">
                    <i class="bi bi-arrow-left me-2"></i>Back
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

                <div class="row justify-content-center">
                    <div class="col-xl-9 col-xxl-8">
                        <!-- Profile Card -->
                        <div class="card border-0 shadow-premium rounded-5 overflow-hidden bg-white animate__animated animate__zoomIn">
                            <div class="bg-primary-gradient" style="height: 160px; position: relative;">
                                <div class="bg-pattern-overlay"></div>
                            </div>
                            
                            <div class="card-body pt-0 px-4 pb-5">
                                <div class="row px-md-4">
                                    <div class="col-md-auto text-center text-md-start" style="margin-top: -60px;">
                                        <div class="avatar-premium-wrapper shadow-lg border border-5 border-white animate__animated animate__bounceIn" style="animation-delay: 0.3s;">
                                            <span class="avatar-initial">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md text-md-end mt-3 mt-md-0 pt-3">
                                        <a href="{{ route('staff.profile.edit') }}" class="btn btn-primary rounded-pill px-4 py-2 fw-bold shadow-blue transition-all">
                                            <i class="bi bi-pencil-square me-2"></i>Edit Profile
                                        </a>
                                    </div>
                                </div>

                                <div class="px-md-4 mt-4">
                                    <div class="d-flex align-items-center mb-1">
                                        <h3 class="fw-bold text-dark mb-0">{{ $user->name }}</h3>
                                        <span class="ms-3 badge bg-success-subtle text-success rounded-pill px-3 py-1 urban-badge">
                                            <i class="bi bi-patch-check-fill me-1"></i> VERIFIED STAFF
                                        </span>
                                    </div>
                                    <p class="text-muted"><i class="bi bi-shield-check me-2 text-primary"></i>System Operations Executive</p>
                                    
                                    <div class="row g-4 mt-3">
                                        <div class="col-md-6 mb-3">
                                            <div class="info-item-glass p-3 rounded-4 border h-100 transition-all">
                                                <label class="text-uppercase small fw-bold text-muted mb-2 d-block tracking-wider">EMAIL ADDRESS</label>
                                                <div class="d-flex align-items-center">
                                                    <div class="icon-box-mini bg-primary-subtle text-primary me-3">
                                                        <i class="bi bi-envelope-fill"></i>
                                                    </div>
                                                    <span class="fw-bold text-dark">{{ $user->email }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <div class="info-item-glass p-3 rounded-4 border h-100 transition-all">
                                                <label class="text-uppercase small fw-bold text-muted mb-2 d-block tracking-wider">PHONE NUMBER</label>
                                                <div class="d-flex align-items-center">
                                                    <div class="icon-box-mini bg-info-subtle text-info me-3">
                                                        <i class="bi bi-phone-fill"></i>
                                                    </div>
                                                    <span class="fw-bold text-dark">{{ $user->phone_number ?? $user->phone ?? 'Not Registered' }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <div class="info-item-glass p-3 rounded-4 border h-100 transition-all">
                                                <label class="text-uppercase small fw-bold text-muted mb-2 d-block tracking-wider">ACCOUNT ROLE</label>
                                                <div class="d-flex align-items-center">
                                                    <div class="icon-box-mini bg-warning-subtle text-warning me-3">
                                                        <i class="bi bi-briefcase-fill"></i>
                                                    </div>
                                                    <span class="badge bg-warning text-white rounded-pill px-3 py-1 urban-badge fw-bold shadow-sm">
                                                        {{ strtoupper($user->role) }} MEMBER
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <div class="info-item-glass p-3 rounded-4 border h-100 transition-all">
                                                <label class="text-uppercase small fw-bold text-muted mb-2 d-block tracking-wider">TELEGRAM CHAT ID</label>
                                                <div class="d-flex align-items-center">
                                                    <div class="icon-box-mini bg-primary-subtle text-primary me-3">
                                                        <i class="bi bi-telegram"></i>
                                                    </div>
                                                    <span class="fw-bold text-dark">{{ $user->telegram_chat_id ?? 'Not Connected' }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <div class="info-item-glass p-3 rounded-4 border h-100 transition-all">
                                                <label class="text-uppercase small fw-bold text-muted mb-2 d-block tracking-wider">MEMBER SINCE</label>
                                                <div class="d-flex align-items-center">
                                                    <div class="icon-box-mini bg-success-subtle text-success me-3">
                                                        <i class="bi bi-calendar-check-fill"></i>
                                                    </div>
                                                    <span class="fw-bold text-dark">{{ $user->created_at->format('d F Y') }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 p-4 text-center animate__animated animate__fadeInUp" style="animation-delay: 0.5s;">
                            <div class="d-inline-flex align-items-center px-4 py-2 bg-white border rounded-pill shadow-sm">
                                <i class="bi bi-info-circle-fill text-muted me-2"></i>
                                <span class="text-muted small">To change security credentials, please contact the <strong>System Administrator</strong>.</span>
                            </div>
                        </div>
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
    
    .bg-primary-gradient { 
        background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%); 
    }
    .bg-pattern-overlay {
        position: absolute; inset: 0;
        background-image: radial-gradient(rgba(255,255,255,0.1) 1px, transparent 1px);
        background-size: 20px 20px;
    }

    /* Info Item Glass */
    .info-item-glass { background: #fff; }
    .info-item-glass:hover { transform: translateY(-3px); border-color: #3b82f6 !important; background: #fcfdfe; }
    
    .icon-box-mini {
        width: 38px; height: 38px;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.1rem;
    }

    /* Avatar Premium Wrapper */
    .avatar-premium-wrapper {
        width: 120px; height: 120px;
        background: white;
        border-radius: 35px;
        display: flex; align-items: center; justify-content: center;
        position: relative;
    }
    .avatar-initial {
        font-size: 3rem; font-weight: 800; color: #3b82f6;
    }

    /* Badges */
    .bg-success-subtle { background-color: rgba(16, 185, 129, 0.1) !important; }
    .bg-primary-subtle { background-color: rgba(59, 130, 246, 0.1) !important; }
    .bg-info-subtle { background-color: rgba(6, 182, 212, 0.1) !important; }
    .bg-warning-subtle { background-color: rgba(245, 158, 11, 0.1) !important; }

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
</style>

<!-- Add Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
@endsection