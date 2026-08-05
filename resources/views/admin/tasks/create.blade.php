@extends('layouts.admin')

@section('admin_content')
<div class="container py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-2">
                    <li class="breadcrumb-item"><a href="{{ route('admin.tasks.index') }}" class="text-decoration-none">Tasks</a></li>
                    <li class="breadcrumb-item active">New Assignment</li>
                </ol>
            </nav>
            <h2 class="fw-bold text-dark m-0">Assign New Task</h2>
            <p class="text-muted">Create a new maintenance task for the on-ground staff.</p>
        </div>
        <div class="col-md-4 text-md-end d-flex align-items-center justify-content-md-end">
            <a href="{{ route('admin.tasks.index') }}" class="btn btn-light border rounded-pill px-4 shadow-sm">
                Cancel
            </a>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
            <div class="d-flex">
                <i class="bi bi-exclamation-triangle-fill me-3 fs-4"></i>
                <ul class="mb-0 small">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.tasks.store') }}">
        @csrf

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                    <div class="d-flex align-items-center mb-4 text-primary">
                        <i class="bi bi-pencil-square fs-4 me-2"></i>
                        <h5 class="fw-bold m-0">Task Information</h5>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-muted">Title</label>
                        <input type="text" name="title" class="form-control bg-light border-0 py-3 shadow-none rounded-3" 
                               value="{{ old('title') }}" placeholder="Enter task title (e.g. Emptying Bin #A2)" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold text-muted">Location (Registered Buildings)</label>
                        <div class="input-group bg-light rounded-3 px-2">
                            <span class="input-group-text bg-transparent border-0 text-primary"><i class="bi bi-geo-alt"></i></span>
                            <select name="location" class="form-select bg-transparent border-0 shadow-none py-3">
                                <option value="">Select Registered Location</option>
                                @foreach($buildings as $building)
                                    @php
                                        $locationValue = $building->name . ($building->floor ? ' - ' . $building->floor : '');
                                        $displayValue = $building->name . ($building->floor ? ' (Floor ' . $building->floor . ')' : '') . ($building->description ? ' - ' . $building->description : '');
                                    @endphp
                                    <option value="{{ $locationValue }}" {{ old('location') == $locationValue ? 'selected' : '' }}>
                                        {{ $displayValue }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-0">
                        <label class="form-label small fw-bold text-muted">Description (Optional)</label>
                        <textarea name="description" class="form-control bg-light border-0 shadow-none rounded-3" 
                                  rows="8" placeholder="Provide specific instructions for the staff...">{{ old('description') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                    <div class="d-flex align-items-center mb-4 text-primary">
                        <i class="bi bi-gear-fill fs-4 me-2"></i>
                        <h5 class="fw-bold m-0">Configuration</h5>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Target Device</label>
                        <div class="input-group bg-light rounded-3 px-2">
                            <span class="input-group-text bg-transparent border-0 text-primary"><i class="bi bi-trash3"></i></span>
                            <select name="device_id" class="form-select bg-transparent border-0 shadow-none py-2">
                                <option value="">Select Device</option>
                                @foreach($devices as $device)
                                    <option value="{{ $device->id }}" {{ old('device_id') == $device->id ? 'selected' : '' }}>{{ $device->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Assign Staff</label>
                        <div class="input-group bg-light rounded-3 px-2">
                            <span class="input-group-text bg-transparent border-0 text-primary"><i class="bi bi-person-check"></i></span>
                            <select name="assigned_to" class="form-select bg-transparent border-0 shadow-none py-2">
                                <option value="">Unassigned</option>
                                @foreach($staff as $person)
                                    <option value="{{ $person->id }}" {{ old('assigned_to') == $person->id ? 'selected' : '' }}>{{ $person->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Schedule At</label>
                        <div class="input-group bg-light rounded-3 px-2">
                            <span class="input-group-text bg-transparent border-0 text-primary"><i class="bi bi-clock"></i></span>
                            <input type="datetime-local" name="scheduled_at" class="form-control bg-transparent border-0 shadow-none py-2" 
                                   value="{{ old('scheduled_at') }}">
                        </div>
                    </div>

                    <div class="mb-0">
                        <label class="form-label small fw-bold text-muted">Initial Status</label>
                        <div class="input-group bg-light rounded-3 px-2">
                            <span class="input-group-text bg-transparent border-0 text-primary"><i class="bi bi-flag"></i></span>
                            <select name="status" class="form-select bg-transparent border-0 shadow-none py-2">
                                <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="in-progress" {{ old('status') == 'in-progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="card border-0 bg-dark rounded-4 p-4 text-center shadow-lg">
                    <p class="text-white-50 small mb-3">Make sure all details are correct before assigning the task.</p>
                    <button type="submit" class="btn btn-primary w-100 rounded-pill py-3 fw-bold">
                        <i class="bi bi-plus-circle-fill me-2"></i> Assign Task Now
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
    .form-control:focus, .form-select:focus {
        background-color: #ffffff !important;
        box-shadow: 0 0 0 0.25rem rgba(59, 130, 246, 0.15);
        border: 1px solid #3b82f6 !important;
    }
    .input-group:focus-within {
        background-color: #ffffff !important;
        border: 1px solid #3b82f6 !important;
        box-shadow: 0 0 0 0.25rem rgba(59, 130, 246, 0.15);
    }
    .btn-primary {
        background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
        border: none;
        transition: transform 0.2s ease;
    }
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(59, 130, 246, 0.4);
    }
    .card {
        border: 1px solid #f1f5f9;
    }
</style>
@endsection