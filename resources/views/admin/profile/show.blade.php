@extends('layouts.admin')

@section('admin_content')
<div class="p-0">
    <!-- Profile Header -->
    <div class="workspace-page-heading d-flex justify-content-between align-items-center mb-5 animate__animated animate__fadeIn">
        <div>
            <span class="badge bg-primary-subtle text-primary mb-2 px-3 py-2 rounded-pill fw-bold urban-badge shadow-sm">
                <i class="bi bi-person-circle me-1"></i> ACCOUNT INFORMATION
            </span>
            <h2 class="fw-bold text-dark m-0">Admin Profile</h2>
            <p class="text-muted small mb-0">View your account details and change your password.</p>
        </div>
        <div class="text-end">
            <a href="{{ route('admin.profile.edit') }}" class="btn btn-primary rounded-pill px-4 py-2 fw-bold shadow-blue transition-all">
                <i class="bi bi-pencil-square me-2"></i>Edit Profile
            </a>
        </div>
    </div>

    <div class="row g-4">
        <!-- Profile Card -->
        <div class="col-lg-4 animate__animated animate__fadeInLeft">
            <div class="card border-0 shadow-premium rounded-5 overflow-hidden h-100 bg-white">
                <div class="card-body p-5 text-center">
                    <div class="profile-avatar-container mb-4">
                        <div class="avatar-circle shadow-lg mx-auto d-flex align-items-center justify-content-center text-white bg-primary-gradient">
                            <span class="display-4 fw-bold">{{ substr($user->name, 0, 1) }}</span>
                        </div>
                        <div class="status-indicator online shadow-sm"></div>
                    </div>
                    
                    <h4 class="fw-bold text-dark mb-1">{{ $user->name }}</h4>
                    <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1 fw-bold urban-badge mb-4">
                        SYSTEM ADMINISTRATOR
                    </span>

                    <div class="border-top pt-4 mt-2">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">Status</span>
                            <span class="text-success small fw-bold">Active</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">User ID</span>
                            <span class="text-dark small fw-bold">#{{ $user->id }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">Member Since</span>
                            <span class="text-dark small fw-bold">{{ $user->created_at->format('M Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Details & Security -->
        <div class="col-lg-8 animate__animated animate__fadeInRight">
            <div class="card border-0 shadow-premium rounded-5 overflow-hidden bg-white h-100">
                <div class="card-header bg-white border-0 p-4 pb-0">
                    <h5 class="fw-bold text-dark m-0">Detailed Information</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="info-item-glass p-3 rounded-4 border bg-light bg-opacity-50 h-100">
                                <label class="text-muted small fw-bold uppercase tracking-wider d-block mb-1">Full Name</label>
                                <span class="text-dark fw-bold">{{ $user->name }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item-glass p-3 rounded-4 border bg-light bg-opacity-50 h-100">
                                <label class="text-muted small fw-bold uppercase tracking-wider d-block mb-1">Company / Organization</label>
                                <span class="text-primary fw-bold">{{ $user->company->name ?? 'No Company Assigned' }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item-glass p-3 rounded-4 border bg-light bg-opacity-50 h-100">
                                <label class="text-muted small fw-bold uppercase tracking-wider d-block mb-1">Email Address</label>
                                <span class="text-dark fw-bold">{{ $user->email }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item-glass p-3 rounded-4 border bg-light bg-opacity-50">
                                <label class="text-muted small fw-bold uppercase tracking-wider d-block mb-1">Phone Number</label>
                                <span class="text-dark fw-bold">{{ $user->phone_number ?? 'Not provided' }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item-glass p-3 rounded-4 border bg-light bg-opacity-50">
                                <label class="text-muted small fw-bold uppercase tracking-wider d-block mb-1">Telegram Chat ID</label>
                                <span class="text-dark fw-bold">{{ $user->telegram_chat_id ?? 'Not linked' }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 pt-4 border-top">
                        <h5 class="fw-bold text-dark mb-3">Security & Access</h5>
                        <div class="d-flex align-items-center p-3 rounded-4 border bg-warning-subtle border-warning-subtle bg-opacity-10 mb-3">
                            <div class="fs-3 text-warning me-3">
                                <i class="bi bi-shield-lock"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0">Password Settings</h6>
                                <p class="text-muted small mb-0">Choose a strong password to protect your account.</p>
                            </div>
                            <a href="{{ route('admin.profile.edit') }}#password-section" class="btn btn-sm btn-outline-warning rounded-pill px-3 ms-auto fw-bold">Update</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .avatar-circle {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        border: 4px solid #fff;
    }
    .profile-avatar-container {
        position: relative;
        display: inline-block;
    }
    .status-indicator {
        position: absolute;
        bottom: 5px;
        right: 5px;
        width: 25px;
        height: 25px;
        border-radius: 50%;
        border: 3px solid #fff;
    }
    .status-indicator.online { background-color: #10b981; }
    .bg-primary-gradient { background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%); }
    .urban-badge { letter-spacing: 1.2px; font-size: 0.65rem; font-weight: 800; }
    .shadow-premium { box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.08); }
    .shadow-blue { box-shadow: 0 10px 15px -3px rgba(59, 130, 246, 0.4); }
    .uppercase { text-transform: uppercase; }
    .tracking-wider { letter-spacing: 0.1em; }
    .transition-all { transition: all 0.25s ease; }
</style>
@endsection
