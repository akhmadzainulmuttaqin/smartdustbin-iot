@extends('layouts.admin')

@section('admin_content')
<div class="container py-4">
    <div class="row mb-4">
        <div class="col">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb small">
                    <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}" class="text-decoration-none">Users</a></li>
                    <li class="breadcrumb-item active">Edit Profile</li>
                </ol>
            </nav>
            <h2 class="fw-bold text-dark m-0">Modify User Access</h2>
            <p class="text-muted">Update account credentials and system privileges for <strong>{{ $user->name }}</strong>.</p>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
            <div class="d-flex">
                <i class="bi bi-shield-exclamation fs-4 me-3"></i>
                <ul class="mb-0 small">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.users.update', $user) }}">
        @csrf
        @method('PUT')

        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 text-center bg-white">
                    <div class="mb-3">
                        <div class="avatar-container d-inline-block position-relative">
                            <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 100px; height: 100px; font-size: 2.5rem; font-weight: bold;">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <span class="position-absolute bottom-0 end-0 bg-success border border-white border-3 rounded-circle p-2" title="Online Status"></span>
                        </div>
                    </div>
                    <h5 class="fw-bold mb-1 text-dark">{{ $user->name }}</h5>
                    <span class="badge {{ $user->role === 'admin' ? 'bg-danger-subtle text-danger' : 'bg-info-subtle text-info' }} rounded-pill px-3 py-2 mb-3">
                        <i class="bi bi-shield-lock me-1"></i> System {{ ucfirst($user->role) }}
                    </span>
                    <hr class="my-3 opacity-25">
                    <div class="text-start small">
                        <p class="text-muted mb-1"><i class="bi bi-calendar-event me-2"></i>Joined: {{ $user->created_at->format('M Y') }}</p>
                        <p class="text-muted mb-0"><i class="bi bi-clock-history me-2"></i>Last Update: {{ $user->updated_at->diffForHumans() }}</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                    <h5 class="fw-bold mb-4 text-dark border-bottom pb-2">Account Information</h5>
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Full Name</label>
                            <input type="text" name="name" class="form-control bg-light border-0 py-2 shadow-none rounded-3" 
                                   value="{{ old('name', $user->name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Email Address</label>
                            <input type="email" name="email" class="form-control bg-light border-0 py-2 shadow-none rounded-3" 
                                   value="{{ old('email', $user->email) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Contact Number</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0"><i class="bi bi-telephone text-muted"></i></span>
                                <input type="text" name="phone_number" class="form-control bg-light border-0 py-2 shadow-none rounded-3" 
                                       value="{{ old('phone_number', $user->phone_number) }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">System Role</label>
                            <input type="text" class="form-control bg-light border-0 py-2 shadow-none rounded-3 fw-bold" value="Staff" readonly>
                            <input type="hidden" name="role" value="staff">
                        </div>
                    </div>

                    <div class="mt-5 pt-3 d-flex justify-content-between align-items-center">
                        <div class="small text-muted">
                            <i class="bi bi-info-circle me-1"></i> Ensure user details are verified before saving.
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.users.index') }}" class="btn btn-light px-4 rounded-pill fw-bold">Cancel</a>
                            <button type="submit" class="btn btn-primary px-4 rounded-pill fw-bold shadow-sm">
                                <i class="bi bi-check2-circle me-2"></i> Save Changes
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
    .bg-primary-subtle { background-color: rgba(59, 130, 246, 0.1) !important; }
    .bg-danger-subtle { background-color: rgba(239, 68, 68, 0.1) !important; }
    .bg-info-subtle { background-color: rgba(6, 182, 212, 0.1) !important; }

    .form-control:focus, .form-select:focus {
        background-color: #fff !important;
        border: 1px solid #3b82f6 !important;
        box-shadow: 0 0 0 0.25rem rgba(59, 130, 246, 0.1) !important;
    }

    .btn-primary {
        background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
        border: none;
        transition: transform 0.2s;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
    }
</style>
@endsection