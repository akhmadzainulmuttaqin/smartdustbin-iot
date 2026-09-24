@extends('layouts.super-admin')

@section('system_content')
<div class="workspace-page-heading mb-4">
    <a href="{{ route('super-admin.admins.index') }}" class="text-decoration-none small fw-bold">
        <i class="bi bi-arrow-left me-1"></i> Back to List
    </a>
    <h5 class="fw-bold mt-2">Add Administrator</h5>
    <p class="text-muted small">Create an account for an administrator.</p>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="row g-0">
        <div class="col-lg-5 bg-purple p-5 d-flex flex-column justify-content-center text-white">
            <h4 class="fw-bold mb-3">Admin Access</h4>
            <p class="opacity-75">Administrators manage devices, assign tasks and oversee staff.</p>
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
                    <span>Password Protection</span>
                </div>
            </div>
        </div>
        <div class="col-lg-7 p-5">
            <form action="{{ route('super-admin.admins.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="company_id" class="form-label">Company</label>
                    <select id="company_id" name="company_id" class="form-select">
                        <option value="">Create a new company</option>
                        @foreach($companies as $company)
                            <option value="{{ $company->id }}" @selected(old('company_id') == $company->id)>{{ $company->name }}</option>
                        @endforeach
                    </select>
                    @error('company_id')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label for="company_name" class="form-label">New company name</label>
                    <input id="company_name" name="company_name" value="{{ old('company_name') }}" class="form-control" maxlength="255">
                    <div class="form-text">Enter a name if you are creating a new company. Locations, devices and staff will belong to this company.</div>
                    @error('company_name')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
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
