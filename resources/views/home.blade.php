@extends('layouts.app')

@section('content')
<div class="container d-flex align-items-center justify-content-center" style="min-height: 80vh;">
    <div class="text-center animate__animated animate__fadeIn">
        <div class="spinner-border text-primary mb-4" role="status" style="width: 3rem; height: 3rem;">
            <span class="visually-hidden">Loading...</span>
        </div>
        <h4 class="fw-bold text-dark">Redirecting to your dashboard...</h4>
        <p class="text-muted">Opening your workspace.</p>
    </div>
</div>

<script>
    window.location.href = "{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('staff.dashboard') }}";
</script>

<style>
    body {
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    }
</style>

<!-- Add Animate.css -->
@endsection
