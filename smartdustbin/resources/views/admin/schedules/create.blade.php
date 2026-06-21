@extends('layouts.admin')

@section('admin_content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-7">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold text-dark m-0">Create New Schedule</h2>
                    <p class="text-muted small">Plan a new cleaning routine for the smart bin system.</p>
                </div>
                <a href="{{ route('admin.schedules.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                    <i class="bi bi-x-lg"></i>
                </a>
            </div>

            @if($errors->any())
                <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-exclamation-octagon-fill me-3 fs-4"></i>
                        <ul class="mb-0 small fw-medium">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <div class="card border-0 shadow-lg rounded-4 overflow-hidden bg-white">
                <div class="card-body p-4 p-md-5">
                    <form method="POST" action="{{ route('admin.schedules.store') }}">
                        @csrf

                        <div class="row g-4 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-muted small text-uppercase mb-2">Target Device</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0 text-primary"><i class="bi bi-trash3"></i></span>
                                    <select name="device_id" class="form-select border-0 bg-light py-2 shadow-none" required>
                                        <option value="">Select Bin Unit</option>
                                        @foreach($devices as $device)
                                            <option value="{{ $device->id }}" {{ old('device_id') == $device->id ? 'selected' : '' }}>
                                                {{ $device->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-muted small text-uppercase mb-2">Assign To Staff</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0 text-primary"><i class="bi bi-person-badge"></i></span>
                                    <select name="assigned_to" class="form-select border-0 bg-light py-2 shadow-none">
                                        <option value="">Unassigned</option>
                                        @foreach($staff as $person)
                                            <option value="{{ $person->id }}" {{ old('assigned_to') == $person->id ? 'selected' : '' }}>
                                                {{ $person->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row g-4 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-muted small text-uppercase mb-2">Schedule Date</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0 text-primary"><i class="bi bi-calendar-check"></i></span>
                                    <input type="date" name="date" class="form-control border-0 bg-light py-2 shadow-none" value="{{ old('date') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-muted small text-uppercase mb-2">Schedule Time</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0 text-primary"><i class="bi bi-clock"></i></span>
                                    <input type="time" name="time" class="form-control border-0 bg-light py-2 shadow-none" value="{{ old('time') }}">
                                </div>
                            </div>
                        </div>

                        <hr class="my-4 opacity-25">

                        <div class="row g-4 mb-5">
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-muted small text-uppercase mb-2">Priority Level</label>
                                <div class="d-flex gap-3">
                                    <div class="form-check custom-radio">
                                        <input class="form-check-input d-none" type="radio" name="priority" id="p_normal" value="Normal" checked>
                                        <label class="btn btn-outline-light text-dark border-0 bg-light py-2 px-3 rounded-3 w-100" for="p_normal">
                                            🔵 Normal
                                        </label>
                                    </div>
                                    <div class="form-check custom-radio flex-grow-1">
                                        <input class="form-check-input d-none" type="radio" name="priority" id="p_urgent" value="Urgent">
                                        <label class="btn btn-outline-light text-dark border-0 bg-light py-2 px-3 rounded-3 w-100" for="p_urgent">
                                            🔴 Urgent
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-muted small text-uppercase mb-2">Active Status</label>
                                <div class="form-check form-switch bg-light rounded-3 py-2 px-3 d-flex align-items-center">
                                    <input class="form-check-input ms-0 me-3 shadow-none" type="checkbox" name="active" value="1" id="active" checked style="width: 2.5rem; height: 1.25rem;">
                                    <label class="form-check-label fw-semibold text-dark m-0" for="active">Enable Schedule</label>
                                </div>
                            </div>
                        </div>

                        <div class="row pt-4 border-top">
                            <div class="col-6">
                                <a href="{{ route('admin.schedules.index') }}" class="btn btn-link text-muted text-decoration-none fw-bold w-100 py-3">Cancel</a>
                            </div>
                            <div class="col-6">
                                <button type="submit" class="btn btn-primary w-100 py-3 rounded-4 fw-bold shadow-lg">
                                    <i class="bi bi-plus-circle-fill me-2"></i>Create Schedule
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    body { background-color: #f1f5f9; }
    
    .input-group-text {
        font-size: 1.2rem;
    }

    .form-select, .form-control {
        font-weight: 500;
        color: #334155;
    }

    /* Custom Radio styling */
    .custom-radio input:checked + label {
        background-color: #3b82f6 !important;
        color: white !important;
        font-weight: bold;
    }

    /* Modern Toggle */
    .form-check-input:checked {
        background-color: #10b981;
        border-color: #10b981;
    }

    .btn-primary {
        background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
        border: none;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(59, 130, 246, 0.4) !important;
    }

    .card {
        border: 1px solid rgba(255,255,255,0.2);
    }
</style>
@endsection