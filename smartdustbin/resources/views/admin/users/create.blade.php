@extends('layouts.admin')

@section('admin_content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="mb-4">
                <a href="{{ route('admin.users.index') }}" class="text-decoration-none text-muted small fw-bold">
                    <i class="bi bi-arrow-left me-1"></i> BACK TO DIRECTORY
                </a>
            </div>

            <div class="mb-4 text-center">
                <div class="bg-primary-subtle d-inline-block p-3 rounded-circle mb-3">
                    <i class="bi bi-person-plus fs-3 text-primary"></i>
                </div>
                <h2 class="fw-bold text-dark">Register New User</h2>
                <p class="text-muted">Create a new account for staff or administrators to access the Smart Dustbin system.</p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-exclamation-triangle-fill fs-4 me-3"></i>
                        <ul class="mb-0 small fw-medium">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-body p-4 p-md-5">
                    <form method="POST" action="{{ route('admin.users.store') }}">
                        @csrf

                        <div class="row g-4 mb-4">
                            <div class="col-12">
                                <label class="form-label small fw-bold text-uppercase text-muted">Full Name</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0 text-secondary"><i class="bi bi-person-vcard"></i></span>
                                    <input type="text" name="name" class="form-control bg-light border-0 py-2 shadow-none rounded-end" 
                                           value="{{ old('name') }}" placeholder="e.g. John Doe" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-uppercase text-muted">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0 text-secondary"><i class="bi bi-envelope-at"></i></span>
                                    <input type="email" name="email" class="form-control bg-light border-0 py-2 shadow-none rounded-end" 
                                           value="{{ old('email') }}" placeholder="john@example.com" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-uppercase text-muted">Phone Number</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0 text-secondary"><i class="bi bi-phone"></i></span>
                                    <input type="text" name="phone_number" class="form-control bg-light border-0 py-2 shadow-none rounded-end" 
                                           value="{{ old('phone_number') }}" placeholder="+6012-XXXXXXX">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-uppercase text-muted">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0 text-secondary"><i class="bi bi-shield-lock"></i></span>
                                    <input type="password" name="password" id="password" class="form-control bg-light border-0 py-2 shadow-none" 
                                           placeholder="••••••••" required>
                                    <button class="btn btn-light border-0 text-secondary" type="button" onclick="togglePassword('password', this)">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-uppercase text-muted">Confirm Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0 text-secondary"><i class="bi bi-shield-check"></i></span>
                                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control bg-light border-0 py-2 shadow-none" 
                                           placeholder="••••••••" required>
                                    <button class="btn btn-light border-0 text-secondary" type="button" onclick="togglePassword('password_confirmation', this)">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4 opacity-25">

                        <div class="mb-5">
                            <label class="form-label small fw-bold text-uppercase text-muted mb-3 d-block">System Role</label>
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <input type="radio" class="btn-check" name="role" id="role_staff" value="staff" checked autocomplete="off">
                                    <label class="btn btn-outline-primary w-100 py-3 rounded-4 d-flex align-items-center justify-content-center h-100" for="role_staff">
                                        <i class="bi bi-people fs-4 me-2"></i>
                                        <div class="text-start">
                                            <div class="fw-bold">Staff</div>
                                            <div class="extra-small opacity-75">Standard monitoring access</div>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary py-3 rounded-pill fw-bold shadow">
                                <i class="bi bi-person-plus-fill me-2"></i> Create User Account
                            </button>
                            <a href="{{ route('admin.users.index') }}" class="btn btn-link text-muted text-decoration-none small mt-2">
                                Cancel Registration
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="mt-4 text-center">
                <p class="small text-muted">
                    <i class="bi bi-info-circle me-1"></i> 
                    Ensure the password is kept secure and shared only with the intended user.
                </p>
            </div>
        </div>
    </div>
</div>

<style>
    body { background-color: #f8fafc; }
    .bg-primary-subtle { background-color: rgba(59, 130, 246, 0.1) !important; }
    
    .input-group-text { font-size: 1.1rem; }

    .form-control:focus {
        background-color: #fff !important;
        border: 1px solid #3b82f6 !important;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1) !important;
    }

    /* Role Selector Styling */
    .btn-check:checked + .btn-outline-primary {
        background-color: rgba(59, 130, 246, 0.1);
        color: #1e40af;
        border-width: 2px;
    }

    .btn-check:checked + .btn-outline-danger {
        background-color: rgba(239, 68, 68, 0.1);
        color: #991b1b;
        border-width: 2px;
    }

    .extra-small { font-size: 0.7rem; }

    .btn-primary {
        background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
        border: none;
        transition: transform 0.2s;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
    }

    .input-group button:focus {
        box-shadow: none !important;
    }
</style>

<script>
function togglePassword(inputId, button) {
    const input = document.getElementById(inputId);
    const icon = button.querySelector('i');
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
    }
}
</script>
@endsection