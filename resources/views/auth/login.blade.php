@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                
                <div style="height: 5px; background: linear-gradient(to right, #3b82f6, #3b82f6);"></div>

<div class="card-body p-5">
    <div class="text-center mb-5">
        <div class="d-inline-block p-3 rounded-circle mb-3" style="background-color: rgba(59, 130, 246, 0.1);">
            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="#3b82f6" class="bi bi-trash3-fill" viewBox="0 0 16 16">
                <path d="M11 1.5v1h3.5a.5.5 0 0 1 0 1h-.538l-.853 10.66A2 2 0 0 1 11.115 16h-6.23a2 2 0 0 1-1.994-1.84L2.038 3.5H1.5a.5.5 0 0 1 0-1H5v-1A1.5 1.5 0 0 1 6.5 0h3A1.5 1.5 0 0 1 11 1.5m-5 0v1h4v-1a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5M4.5 5.029l.5 8.5a.5.5 0 1 0 .998-.06l-.5-8.5a.5.5 0 1 0-.998.06m6.53-.528a.5.5 0 0 0-.528.47l-.5 8.5a.5.5 0 0 0 .998.058l.5-8.5a.5.5 0 0 0-.47-.528M8 4.5a.5.5 0 0 0-.5.5v8.5a.5.5 0 0 0 1 0V5a.5.5 0 0 0-.5-.5"/>
            </svg>
        </div>
        
        <h3 class="fw-bold">Smart <span style="color: #3b82f6;">Dustbin</span></h3>
        <p class="text-muted small">Enter your credentials to manage waste</p>
    </div>

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-4">
                            <label for="email" class="form-label small fw-bold text-uppercase text-muted">{{ __('Email Address') }}</label>
                            <input id="email" type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" 
                                name="email" value="{{ old('email') }}" required autocomplete="email" autofocus 
                                style="border-radius: 8px; font-size: 0.9rem; background-color: #f8f9fa;">
                            
                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <div class="d-flex justify-content-between">
                                <label for="password" class="form-label small fw-bold text-uppercase text-muted">{{ __('Password') }}</label>
                                @if (Route::has('password.request'))
                                    <a class="text-decoration-none small fw-bold" href="{{ route('password.request') }}" style="color: #3b82f6;">
                                        Forgot?
                                    </a>
                                @endif
                            </div>
                            <input id="password" type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" 
                                name="password" required autocomplete="current-password"
                                style="border-radius: 8px; font-size: 0.9rem; background-color: #f8f9fa;">

                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <div class="form-check custom-checkbox">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label small text-muted" for="remember">
                                    {{ __('Keep me logged in') }}
                                </label>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-success btn-lg fw-bold shadow-sm" style="border-radius: 8px; background-color: #3b82f6; border: none;">
                                {{ __('Login') }}
                            </button>
                        </div>

                        <div class="text-center mt-4">
                            <span class="text-muted small">Don't have an account?</span> 
                            <a href="{{ route('register') }}" class="text-decoration-none small fw-bold" style="color: #3b82f6;">Register</a>
                        </div>
                    </form>
                </div>
            </div>
            
            <p class="text-center text-muted mt-4 small">&copy; {{ date('Y') }} Smart Dustbin IoT Solutions</p>
        </div>
    </div>
</div>

<style>
    /* Subtle hover effect for the button */
    .btn-success:hover {
        background-color: #3b82f6 !important;
        transform: translateY(-1px);
        transition: all 0.2s ease;
    }
    body {
        background-color: #f4f7f6; /* Light gray background to make the card pop */
    }
</style>
@endsection