@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                
                <div style="height: 5px; background: linear-gradient(to right, #3b82f6, #3b82f6);"></div>

                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <h3 class="fw-bold text-dark">{{ __('Create Account') }}</h3>
                        <p class="text-muted small">Join the Smart Dustbin management system</p>
                    </div>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="role" class="form-label small fw-bold text-muted text-uppercase">{{ __('Account Type') }}</label>
                                <select id="role" name="role" class="form-select form-select-lg" style="border-radius: 8px; font-size: 0.9rem; background-color: #f8f9fa;" onchange="toggleCompanyField()">
                                    <option value="staff" {{ old('role') == 'staff' ? 'selected' : '' }}>Staff</option>
                                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Company Admin (Registration)</option>
                                </select>
                            </div>

                            <div class="col-md-12 mb-3" id="staff_company_field" style="display: {{ old('role') == 'staff' || !old('role') ? 'block' : 'none' }};">
                                <label for="company_id" class="form-label small fw-bold text-muted text-uppercase">{{ __('Select Company') }}</label>
                                <select id="company_id" name="company_id" class="form-select form-select-lg @error('company_id') is-invalid @enderror" 
                                    style="border-radius: 8px; font-size: 0.9rem; background-color: #f8f9fa;">
                                    <option value="" disabled selected>-- Choose your company --</option>
                                    @foreach($companies as $company)
                                        <option value="{{ $company->id }}" {{ old('company_id') == $company->id ? 'selected' : '' }}>{{ $company->name }}</option>
                                    @endforeach
                                </select>
                                @error('company_id')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <div class="col-md-12 mb-3">
                                <label for="name" class="form-label small fw-bold text-muted text-uppercase">{{ __('Full Name') }}</label>
                                <input id="name" type="text" class="form-control form-control-lg @error('name') is-invalid @enderror" 
                                    name="name" value="{{ old('name') }}" required autocomplete="name"
                                    style="border-radius: 8px; font-size: 0.9rem; background-color: #f8f9fa;">
                                @error('name')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <div class="col-md-12 mb-3">
                                <label for="email" class="form-label small fw-bold text-muted text-uppercase">{{ __('Email Address') }}</label>
                                <input id="email" type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" 
                                    name="email" value="{{ old('email') }}" required autocomplete="email"
                                    style="border-radius: 8px; font-size: 0.9rem; background-color: #f8f9fa;">
                                @error('email')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <div class="col-md-12 mb-3">
                                <label for="phone_number" class="form-label small fw-bold text-muted text-uppercase">{{ __('Phone Number') }}</label>
                                <input id="phone_number" type="text" class="form-control form-control-lg @error('phone_number') is-invalid @enderror" 
                                    name="phone_number" value="{{ old('phone_number') }}" required
                                    style="border-radius: 8px; font-size: 0.9rem; background-color: #f8f9fa;">
                                @error('phone_number')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label small fw-bold text-muted text-uppercase">{{ __('Password') }}</label>
                                <input id="password" type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" 
                                    name="password" required autocomplete="new-password"
                                    style="border-radius: 8px; font-size: 0.9rem; background-color: #f8f9fa;">
                                @error('password')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="password-confirm" class="form-label small fw-bold text-muted text-uppercase">{{ __('Confirm') }}</label>
                                <input id="password-confirm" type="password" class="form-control form-control-lg" 
                                    name="password_confirmation" required autocomplete="new-password"
                                    style="border-radius: 8px; font-size: 0.9rem; background-color: #f8f9fa;">
                            </div>
                        </div>

                        <script>
                            function toggleCompanyField() {
                                var role = document.getElementById('role').value;
                                var staffField = document.getElementById('staff_company_field');
                                
                                if (role === 'admin') {
                                    staffField.style.display = 'none';
                                } else {
                                    staffField.style.display = 'block';
                                }
                            }
                        </script>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-success btn-lg fw-bold shadow-sm" style="border-radius: 8px; background-color: #3b82f6; border: none;">
                                {{ __('Register Now') }}
                            </button>
                        </div>

                        <div class="text-center mt-4">
                            <span class="text-muted small">Already have an account?</span> 
                            <a href="{{ route('login') }}" class="text-decoration-none small fw-bold" style="color: #3b82f6;">Login here</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    body {
        background-color: #f4f7f6;
    }
    .btn-success:hover {
        background-color: #3b82f6 !important;
        transform: translateY(-1px);
        transition: all 0.2s ease;
    }
</style>
@endsection