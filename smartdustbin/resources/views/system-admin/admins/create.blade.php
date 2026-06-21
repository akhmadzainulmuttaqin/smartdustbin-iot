@extends('layouts.system-admin')

@section('system_content')
<div class="mb-4">
    <a href="{{ route('system-admin.admins.index') }}" class="text-decoration-none small fw-bold">
        <i class="bi bi-arrow-left me-1"></i> Back to List
    </a>
    <h5 class="fw-bold mt-2">Register New Administrator</h5>
    <p class="text-muted small">Create a new administrative account for system management</p>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="row g-0">
        <div class="col-lg-5 bg-purple p-5 d-flex flex-column justify-content-center text-white">
            <h4 class="fw-bold mb-3">Privileged Access</h4>
            <p class="opacity-75">New administrators will have full control over device management, task assignment, and staff oversight once approved.</p>
            <div class="mt-4">
                <div class="d-flex align-items-center mb-3">
                    <i class="bi bi-shield-check fs-4 me-3"></i>
                    <span>Automatic Approval</span>
                </div>
                <div class="d-flex align-items-center mb-3">
                    <i class="bi bi-envelope-check fs-4 me-3"></i>
                    <span>Email Notifications</span>
                </div>
                <div class="d-flex align-items-center">
                    <i class="bi bi-lock-fill fs-4 me-3"></i>
                    <span>Secure Credentials</span>
                </div>
            </div>
        </div>
        <div class="col-lg-7 p-5">
            <form action="{{ route('system-admin.admins.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold text-muted small">FULL NAME</label>
                    <input type="text" name="name" class="form-control rounded-3 @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="John Doe" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold text-muted small">EMAIL ADDRESS</label>
                    <input type="email" name="email" class="form-control rounded-3 @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="john@example.com" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-muted small">PASSWORD</label>
                            <input type="password" name="password" class="form-control rounded-3 @error('password') is-invalid @enderror" required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-muted small">CONFIRM PASSWORD</label>
                            <input type="password" name="password_confirmation" class="form-control rounded-3" required>
                        </div>
                    </div>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-lg rounded-3 fw-bold">
                        <i class="bi bi-person-plus-fill me-2"></i> Create Administrator Account
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .bg-purple {
        background: linear-gradient(135deg, #1e1b4b 0%, #4338ca 100%);
    }
</style>
@endsection
