@extends('layouts.app')

@section('content')
<div class="container d-flex align-items-center justify-content-center" style="min-height: 80vh;">
    <div class="text-center animate__animated animate__fadeIn">
        <div class="spinner-border text-primary mb-4" role="status" style="width: 3rem; height: 3rem;">
            <span class="visually-hidden">Loading...</span>
        </div>
        <h4 class="fw-bold text-dark">Redirecting to your dashboard...</h4>
        <p class="text-muted">Preparing your workspace with real-time sensor data.</p>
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
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
@endsection
