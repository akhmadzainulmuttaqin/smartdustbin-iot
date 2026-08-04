@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center text-center">
        <div class="col-md-8 col-lg-6">
            <div class="card border-0 shadow-lg rounded-4 p-5">
                <div class="mb-4">
                    <div class="bg-warning-subtle d-inline-block p-4 rounded-circle mb-3">
                        <i class="bi bi-hourglass-split display-4 text-warning"></i>
                    </div>
                </div>
                
                <h2 class="fw-bold text-dark mb-3">Registration Successful!</h2>
                <p class="text-muted fs-5 mb-4">
                    Thank you for registering your company, <strong>{{ session('company_name') }}</strong>.
                </p>
                
                <div class="alert alert-info border-0 rounded-3 py-3 mb-4">
                    <i class="bi bi-info-circle-fill me-2"></i>
                    Your account is currently <strong>Pending Approval</strong> by the System Administrator.
                </div>
                
                <p class="text-muted small mb-5">
                    We will review your application shortly. Once approved, you will be able to access the Admin Dashboard and start managing your smart dustbins.
                </p>
                
                <div class="d-grid">
                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg rounded-pill fw-bold py-3 shadow-sm">
                        Back to Login
                    </a>
                </div>
            </div>
            
            <div class="mt-4">
                <p class="text-muted small">
                    Have questions? Contact support at <a href="mailto:support@smartdustbin.com" class="text-decoration-none">support@smartdustbin.com</a>
                </p>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-warning-subtle { background-color: rgba(255, 193, 7, 0.1) !important; }
    .btn-primary {
        background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
        border: none;
    }
</style>
@endsection
