@extends('layouts.app')
@section('title', 'Log in | SmartDustbin')
@section('content')
<div class="auth-layout page-width">
    <aside class="auth-story"><span class="eyebrow">SMARTDUSTBIN WORKSPACE</span><h1>Welcome back.<br>Keep your spaces<br>clean together.</h1><p>Check bin status, manage tasks and keep your spaces clean.</p><div class="auth-story-art"><i class="bi bi-recycle" aria-hidden="true"></i></div><span class="auth-story-footer">BETTER ORGANIZED. CLEANER SPACES.</span></aside>
    <section class="auth-form-panel"><span class="eyebrow">YOUR WORKSPACE</span><h2>Log in</h2><p class="text-muted mb-4">Enter your account details to continue.</p>
        @if(session('status'))<div class="alert alert-success" role="status">{{ session('status') }}</div>@endif
        @if(session('error'))<div class="alert alert-danger" role="alert">{{ session('error') }}</div>@endif
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-4"><label for="email" class="form-label">Email address</label><input id="email" type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="name@company.com" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>@error('email')<div id="email-error" class="invalid-feedback" role="alert">{{ $message }}</div>@enderror</div>
            <div class="mb-3"><div class="d-flex justify-content-between gap-3"><label for="password" class="form-label">Password</label><a class="small" href="{{ route('password.request') }}">Forgot password?</a></div><div class="password-field"><input id="password" type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" @error('password') aria-invalid="true" aria-describedby="password-error" @enderror><button type="button" class="password-toggle" data-password-toggle="password" aria-controls="password" aria-label="Show password" aria-pressed="false"><i class="bi bi-eye" aria-hidden="true"></i></button>@error('password')<div id="password-error" class="invalid-feedback" role="alert">{{ $message }}</div>@enderror</div></div>
            <div class="form-check my-4"><input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}><label class="form-check-label" for="remember">Remember me</label></div>
            <button type="submit" class="action-primary w-100 justify-content-center">Log in <i class="bi bi-arrow-right" aria-hidden="true"></i></button>
            <p class="auth-register-note">Don’t have an account? <a href="{{ route('register') }}">Create account</a></p>
        </form>
        <div class="auth-security"><i class="bi bi-shield-check" aria-hidden="true"></i> Your role determines which pages you can access.</div>
    </section>
</div>
@endsection
