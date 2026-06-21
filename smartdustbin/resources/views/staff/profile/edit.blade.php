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
                    <h2 class="fw-bold text-dark m-0">Edit Profile</h2>
                    <p class="text-muted small mb-0">Update your account credentials and personal information</p>
                </div>
                <a href="{{ route('staff.profile') }}" class="btn btn-light border rounded-pill px-4 py-2 fw-bold shadow-sm animate__animated animate__fadeInRight transition-all">
                    <i class="bi bi-arrow-left me-2"></i>Back to Profile
                </a>
            </div>

            <div class="px-4 pb-5">
                <div class="row justify-content-center">
                    <div class="col-xl-10">
                        @if($errors->any())
                            <div class="alert alert-danger border-0 shadow-premium rounded-4 mb-4 animate__animated animate__shakeX">
                                <div class="fw-bold"><i class="bi bi-exclamation-triangle-fill me-2"></i>Please fix the following:</div>
                                <ul class="mb-0 mt-1 small">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if(session('success'))
                            <div class="alert alert-success border-0 shadow-premium rounded-4 mb-4 animate__animated animate__fadeInDown">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                                    <div>{{ session('success') }}</div>
                                </div>
                            </div>
                        @endif

                        <div class="row g-4">
                            <!-- Personal Info Form -->
                            <div class="col-lg-7">
                                <div class="card border-0 shadow-premium rounded-5 overflow-hidden animate__animated animate__fadeInUp">
                                    <div class="card-header bg-white border-0 p-4 pb-0">
                                        <h5 class="fw-bold text-dark mb-0">
                                            <i class="bi bi-person-badge-fill text-primary me-2"></i>Identity Details
                                        </h5>
                                    </div>
                                    <div class="card-body p-4">
                                        <form method="POST" action="{{ route('staff.profile.update') }}">
                                            @csrf
                                            <div class="mb-4">
                                                <label class="form-label small fw-bold text-muted uppercase tracking-wider">FULL NAME</label>
                                                <div class="input-group-premium">
                                                    <i class="bi bi-person input-icon"></i>
                                                    <input type="text" name="name" class="form-control-premium" value="{{ old('name', $user->name) }}" required>
                                                </div>
                                            </div>

                                            <div class="mb-4">
                                                <label class="form-label small fw-bold text-muted uppercase tracking-wider">EMAIL ADDRESS</label>
                                                <div class="input-group-premium">
                                                    <i class="bi bi-envelope input-icon"></i>
                                                    <input type="email" name="email" class="form-control-premium" value="{{ old('email', $user->email) }}" required>
                                                </div>
                                            </div>

                                            <div class="mb-4">
                                                <label class="form-label small fw-bold text-muted uppercase tracking-wider">PHONE NUMBER</label>
                                                <div class="input-group-premium">
                                                    <i class="bi bi-telephone input-icon"></i>
                                                    <input type="text" name="phone_number" class="form-control-premium" value="{{ old('phone_number', $user->phone_number ?? $user->phone) }}" placeholder="+60 12-345 6789">
                                                </div>
                                            </div>

                                            <div class="mb-4">
                                                <label class="form-label small fw-bold text-muted uppercase tracking-wider">TELEGRAM CHAT ID</label>
                                                <div class="input-group-premium">
                                                    <i class="bi bi-telegram input-icon"></i>
                                                    <input type="text" name="telegram_chat_id" class="form-control-premium" value="{{ old('telegram_chat_id', $user->telegram_chat_id) }}" placeholder="e.g. 123456789">
                                                </div>
                                                <small class="text-muted mt-1 d-block"><i class="bi bi-info-circle me-1"></i> Get your Chat ID by messaging <strong>@userinfobot</strong> or our bot.</small>
                                            </div>

                                            <button type="submit" class="btn btn-primary rounded-pill px-5 py-2 fw-bold shadow-blue mt-2 transition-all w-100">
                                                <i class="bi bi-cloud-upload me-2"></i>Update Personal Info
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Password Update Form -->
                            <div class="col-lg-5">
                                <div class="card border-0 shadow-premium rounded-5 overflow-hidden animate__animated animate__fadeInUp" style="animation-delay: 0.1s;">
                                    <div class="card-header bg-white border-0 p-4 pb-0">
                                        <h5 class="fw-bold text-dark mb-0">
                                            <i class="bi bi-shield-lock-fill text-warning me-2"></i>Access Security
                                        </h5>
                                    </div>
                                    <div class="card-body p-4">
                                        <form method="POST" action="{{ route('staff.profile.password') }}">
                                            @csrf
                                            <div class="mb-4">
                                                <label class="form-label small fw-bold text-muted uppercase tracking-wider">CURRENT PASSWORD</label>
                                                <div class="input-group-premium">
                                                    <i class="bi bi-lock input-icon"></i>
                                                    <input type="password" name="current_password" class="form-control-premium text-warning" required placeholder="Verify current access">
                                                </div>
                                            </div>

                                            <div class="mb-4">
                                                <label class="form-label small fw-bold text-muted uppercase tracking-wider">NEW PASSWORD</label>
                                                <div class="input-group-premium">
                                                    <i class="bi bi-key-fill input-icon"></i>
                                                    <input type="password" name="password" class="form-control-premium" required placeholder="Minimum 8 characters">
                                                </div>
                                            </div>

                                            <div class="mb-4">
                                                <label class="form-label small fw-bold text-muted uppercase tracking-wider">CONFIRM NEW PASSWORD</label>
                                                <div class="input-group-premium">
                                                    <i class="bi bi-shield-check input-icon"></i>
                                                    <input type="password" name="password_confirmation" class="form-control-premium" required placeholder="Repeat new password">
                                                </div>
                                            </div>

                                            <button type="submit" class="btn btn-warning text-white rounded-pill px-4 py-2 fw-bold shadow-sm mt-2 transition-all w-100">
                                                <i class="bi bi-shield-shaded me-2"></i>Rotate Password
                                            </button>
                                        </form>
                                    </div>
                                </div>
                                <div class="alert bg-light border rounded-4 mt-3 p-3">
                                    <small class="text-muted"><i class="bi bi-info-circle me-1"></i> Ensure your password contains letters, numbers, and symbols for high security.</small>
                                </div>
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
    
    /* Premium Inputs */
    .input-group-premium {
        position: relative;
        display: flex;
        align-items: center;
    }
    .input-icon {
        position: absolute;
        left: 15px;
        color: #94a3b8;
        font-size: 1.1rem;
        z-index: 5;
    }
    .form-control-premium {
        width: 100%;
        padding: 12px 15px 12px 45px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        background-color: #f8fafc;
        font-weight: 600;
        color: #1e293b;
        transition: all 0.3s;
    }
    .form-control-premium:focus {
        outline: none;
        background-color: #fff;
        border-color: #3b82f6;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
    }
    .form-control-premium::placeholder { color: #cbd5e1; font-weight: 400; }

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
    .uppercase { text-transform: uppercase; }
    .tracking-wider { letter-spacing: 0.1em; }

    .btn-warning { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); border: none; }
</style>

<!-- Add Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
@endsection