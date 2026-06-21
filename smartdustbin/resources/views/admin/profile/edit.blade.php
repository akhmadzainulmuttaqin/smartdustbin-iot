@extends('layouts.admin')

@section('admin_content')
<div class="p-0">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-5 animate__animated animate__fadeIn">
        <div>
            <span class="badge bg-primary-subtle text-primary mb-2 px-3 py-2 rounded-pill fw-bold urban-badge shadow-sm">
                <i class="bi bi-pencil-square me-1"></i> UPDATE SETTINGS
            </span>
            <h2 class="fw-bold text-dark m-0">Edit Account</h2>
            <p class="text-muted small mb-0">Customize your profile data and security preferences.</p>
        </div>
        <div class="text-end">
            <a href="{{ route('admin.profile') }}" class="btn btn-light rounded-pill px-4 py-2 fw-bold border shadow-sm">
                <i class="bi bi-arrow-left me-2"></i>Back to Profile
            </a>
        </div>
    </div>

    <div class="row g-4">
        <!-- Main Info Form -->
        <div class="col-lg-7 animate__animated animate__fadeInLeft">
            <div class="card border-0 shadow-premium rounded-5 overflow-hidden bg-white h-100">
                <div class="card-header bg-white border-0 p-4 pb-0">
                    <h5 class="fw-bold text-dark m-0">Personal Details</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.profile.update') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label small fw-bold text-muted uppercase tracking-wider mb-2">COMPANY / ORGANIZATION (READ-ONLY)</label>
                                <div class="input-group premium-input-group opacity-75">
                                    <span class="input-group-text bg-light border-0"><i class="bi bi-building text-secondary"></i></span>
                                    <input type="text" class="form-control" value="{{ $user->company->name ?? 'Global Fleet' }}" readonly disabled>
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold text-muted uppercase tracking-wider mb-2">FULL NAME</label>
                                <div class="input-group premium-input-group">
                                    <span class="input-group-text bg-light border-0"><i class="bi bi-person text-primary"></i></span>
                                    <input type="text" class="form-control" name="name" value="{{ old('name', $user->name) }}" required>
                                </div>
                            </div>
                            <div class="col-md-12 text-muted small mb-1">EMAIL SETTINGS</div>
                            <div class="col-12 mt-0">
                                <div class="input-group premium-input-group">
                                    <span class="input-group-text bg-light border-0"><i class="bi bi-envelope text-primary"></i></span>
                                    <input type="email" class="form-control" name="email" value="{{ old('email', $user->email) }}" required>
                                </div>
                                <small class="text-muted mt-1 d-block">Used for login and system notifications.</small>
                            </div>
                            <div class="col-md-6 mt-4">
                                <label class="form-label small fw-bold text-muted uppercase tracking-wider mb-2">PHONE NUMBER</label>
                                <div class="input-group premium-input-group">
                                    <span class="input-group-text bg-light border-0"><i class="bi bi-telephone text-primary"></i></span>
                                    <input type="text" class="form-control" name="phone_number" value="{{ old('phone_number', $user->phone_number) }}">
                                </div>
                            </div>
                            <div class="col-md-6 mt-4">
                                <label class="form-label small fw-bold text-muted uppercase tracking-wider mb-2">TELEGRAM CHAT ID</label>
                                <div class="input-group premium-input-group">
                                    <span class="input-group-text bg-light border-0"><i class="bi bi-send text-primary"></i></span>
                                    <input type="text" class="form-control" name="telegram_chat_id" value="{{ old('telegram_chat_id', $user->telegram_chat_id) }}">
                                </div>
                                <small class="text-muted mt-1 d-block">For real-time Telegram alerts.</small>
                            </div>
                        </div>
                        <div class="mt-4 pt-3 text-end">
                            <button type="submit" class="btn btn-primary rounded-pill px-5 py-2 fw-bold shadow-blue">
                                Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Security Section -->
        <div id="password-section" class="col-lg-5 animate__animated animate__fadeInRight">
            <div class="card border-0 shadow-premium rounded-5 overflow-hidden bg-white h-100">
                <div class="card-header bg-white border-0 p-4 pb-0">
                    <h5 class="fw-bold text-dark m-0">Security Gate</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.profile.password') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-muted uppercase tracking-wider mb-2">CURRENT PASSWORD</label>
                            <input type="password" class="form-control bg-light border-0 p-3 rounded-4" name="current_password" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-muted uppercase tracking-wider mb-2">NEW PASSWORD</label>
                            <input type="password" class="form-control bg-light border-0 p-3 rounded-4" name="password" required>
                            <small class="text-muted mt-1 d-block font-inter">Must be at least 8 characters.</small>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-muted uppercase tracking-wider mb-2">CONFIRM NEW PASSWORD</label>
                            <input type="password" class="form-control bg-light border-0 p-3 rounded-4" name="password_confirmation" required>
                        </div>
                        <button type="submit" class="btn btn-warning rounded-pill w-100 py-3 fw-bold shadow-sm">
                            <i class="bi bi-shield-check me-2"></i>Update Password
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .shadow-premium { box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.08); }
    .shadow-blue { box-shadow: 0 10px 15px -3px rgba(59, 130, 246, 0.4); }
    .urban-badge { letter-spacing: 1.2px; font-size: 0.65rem; font-weight: 800; }
    .uppercase { text-transform: uppercase; }
    .tracking-wider { letter-spacing: 0.1em; }
    .premium-input-group .form-control {
        border-radius: 0 12px 12px 0; border: none; padding: 12px 15px; font-weight: 600; background-color: #f8fafc;
    }
    .premium-input-group .input-group-text {
        border-radius: 12px 0 0 12px; border: none; padding-left: 20px;
    }
    .font-inter { font-family: 'Plus Jakarta Sans', sans-serif; }
</style>
@endsection
