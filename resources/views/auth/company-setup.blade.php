@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div style="height: 5px; background: linear-gradient(to right, #3b82f6, #1d4ed8);"></div>

                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <div class="bg-primary-subtle d-inline-block p-3 rounded-circle mb-3">
                            <i class="bi bi-building-fill-add display-6 text-primary"></i>
                        </div>
                        <h3 class="fw-bold text-dark">{{ __('Set Up Your Company') }}</h3>
                        <p class="text-muted small">Please fill in your company details to complete registration</p>
                    </div>

                    <form method="POST" action="{{ route('company-setup.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <!-- Company Name -->
                            <div class="col-md-12 mb-3">
                                <label for="company_name" class="form-label small fw-bold text-muted text-uppercase">{{ __('Company Name') }}</label>
                                <div class="input-group">
                                    <span class="input-group-text border-end-0 bg-light" style="border-radius: 8px 0 0 8px;"><i class="bi bi-building text-muted"></i></span>
                                    <input id="company_name" type="text" class="form-control form-control-lg border-start-0 @error('company_name') is-invalid @enderror" 
                                        name="company_name" value="{{ old('company_name') }}" required placeholder="Enter company name"
                                        style="border-radius: 0 8px 8px 0; font-size: 0.9rem; background-color: #f8f9fa;">
                                </div>
                                @error('company_name')
                                    <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <!-- Company Registration Number (SSM) -->
                            <div class="col-md-12 mb-3">
                                <label for="registration_number" class="form-label small fw-bold text-muted text-uppercase">{{ __('Company Registration Number (SSM)') }}</label>
                                <div class="input-group">
                                    <span class="input-group-text border-end-0 bg-light" style="border-radius: 8px 0 0 8px;"><i class="bi bi-card-text text-muted"></i></span>
                                    <input id="registration_number" type="text" class="form-control form-control-lg border-start-0 @error('registration_number') is-invalid @enderror" 
                                        name="registration_number" value="{{ old('registration_number') }}" required placeholder="e.g. 202601023456 or AS0123456-D"
                                        style="border-radius: 0 8px 8px 0; font-size: 0.9rem; background-color: #f8f9fa;">
                                </div>
                                @error('registration_number')
                                    <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <!-- Company Phone Number -->
                            <div class="col-md-12 mb-3">
                                <label for="company_phone" class="form-label small fw-bold text-muted text-uppercase">{{ __('Company Phone Number') }}</label>
                                <div class="input-group">
                                    <span class="input-group-text border-end-0 bg-light" style="border-radius: 8px 0 0 8px;"><i class="bi bi-telephone text-muted"></i></span>
                                    <input id="company_phone" type="text" class="form-control form-control-lg border-start-0 @error('company_phone') is-invalid @enderror" 
                                        name="company_phone" value="{{ old('company_phone') }}" required placeholder="e.g. +60123456789"
                                        style="border-radius: 0 8px 8px 0; font-size: 0.9rem; background-color: #f8f9fa;">
                                </div>
                                @error('company_phone')
                                    <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <!-- Company Email Address -->
                            <div class="col-md-12 mb-3">
                                <label for="company_email" class="form-label small fw-bold text-muted text-uppercase">{{ __('Company Email Address') }}</label>
                                <div class="input-group">
                                    <span class="input-group-text border-end-0 bg-light" style="border-radius: 8px 0 0 8px;"><i class="bi bi-envelope text-muted"></i></span>
                                    <input id="company_email" type="email" class="form-control form-control-lg border-start-0 @error('company_email') is-invalid @enderror" 
                                        name="company_email" value="{{ old('company_email') }}" required placeholder="e.g. contact@company.com"
                                        style="border-radius: 0 8px 8px 0; font-size: 0.9rem; background-color: #f8f9fa;">
                                </div>
                                @error('company_email')
                                    <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <!-- Company Address -->
                            <div class="col-md-12 mb-3">
                                <label for="company_address" class="form-label small fw-bold text-muted text-uppercase">{{ __('Company Address') }}</label>
                                <div class="input-group">
                                    <span class="input-group-text border-end-0 bg-light align-items-start pt-2" style="border-radius: 8px 0 0 8px;"><i class="bi bi-geo-alt text-muted"></i></span>
                                    <textarea id="company_address" class="form-control form-control-lg border-start-0 @error('company_address') is-invalid @enderror" 
                                        name="company_address" required placeholder="Enter company full address" rows="3"
                                        style="border-radius: 0 8px 8px 0; font-size: 0.9rem; background-color: #f8f9fa;">{{ old('company_address') }}</textarea>
                                </div>
                                @error('company_address')
                                    <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <!-- SSM Registration Certificate -->
                            <div class="col-md-12 mb-3">
                                <label for="ssm_certificate" class="form-label small fw-bold text-muted text-uppercase">{{ __('SSM Registration Certificate (PDF/Image)') }}</label>
                                <div class="input-group">
                                    <span class="input-group-text border-end-0 bg-light" style="border-radius: 8px 0 0 8px;"><i class="bi bi-file-earmark-arrow-up text-muted"></i></span>
                                    <input id="ssm_certificate" type="file" class="form-control form-control-lg border-start-0 @error('ssm_certificate') is-invalid @enderror" 
                                        name="ssm_certificate" required accept=".pdf,.jpg,.jpeg,.png"
                                        style="border-radius: 0 8px 8px 0; font-size: 0.9rem; background-color: #f8f9fa;">
                                </div>
                                <div class="form-text text-muted small mt-1">Required. Max file size: 5MB. PDF, JPG, JPEG, or PNG only.</div>
                                @error('ssm_certificate')
                                    <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <!-- Business License File -->
                            <div class="col-md-12 mb-3">
                                <label for="business_license" class="form-label small fw-bold text-muted text-uppercase">{{ __('Business License File (Optional)') }}</label>
                                <div class="input-group">
                                    <span class="input-group-text border-end-0 bg-light" style="border-radius: 8px 0 0 8px;"><i class="bi bi-file-earmark-check text-muted"></i></span>
                                    <input id="business_license" type="file" class="form-control form-control-lg border-start-0 @error('business_license') is-invalid @enderror" 
                                        name="business_license" accept=".pdf,.jpg,.jpeg,.png"
                                        style="border-radius: 0 8px 8px 0; font-size: 0.9rem; background-color: #f8f9fa;">
                                </div>
                                <div class="form-text text-muted small mt-1">Optional. Max file size: 5MB. PDF, JPG, JPEG, or PNG only.</div>
                                @error('business_license')
                                    <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <!-- Tax / Bank Document File -->
                            <div class="col-md-12 mb-4">
                                <label for="tax_document" class="form-label small fw-bold text-muted text-uppercase">{{ __('Tax or Bank Statement Document (Optional)') }}</label>
                                <div class="input-group">
                                    <span class="input-group-text border-end-0 bg-light" style="border-radius: 8px 0 0 8px;"><i class="bi bi-file-earmark-medical text-muted"></i></span>
                                    <input id="tax_document" type="file" class="form-control form-control-lg border-start-0 @error('tax_document') is-invalid @enderror" 
                                        name="tax_document" accept=".pdf,.jpg,.jpeg,.png"
                                        style="border-radius: 0 8px 8px 0; font-size: 0.9rem; background-color: #f8f9fa;">
                                </div>
                                <div class="form-text text-muted small mt-1">Optional. Max file size: 5MB. PDF, JPG, JPEG, or PNG only.</div>
                                @error('tax_document')
                                    <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <div class="d-grid mt-2">
                            <button type="submit" class="btn btn-primary btn-lg fw-bold shadow-sm py-2" style="border-radius: 8px; background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); border: none;">
                                {{ __('Complete Registration') }}
                            </button>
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
    .bg-primary-subtle {
        background-color: rgba(59, 130, 246, 0.1) !important;
    }
    .btn-primary:hover {
        background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%) !important;
        transform: translateY(-1px);
        transition: all 0.2s ease;
    }
</style>
@endsection
