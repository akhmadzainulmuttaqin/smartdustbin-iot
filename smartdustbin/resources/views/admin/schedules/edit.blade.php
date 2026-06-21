@extends('layouts.admin')

@section('admin_content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="mb-4">
                <a href="{{ route('admin.schedules.index') }}" class="text-decoration-none text-muted small fw-bold">
                    <i class="bi bi-chevron-left"></i> BACK TO SCHEDULES
                </a>
            </div>

            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary-subtle p-3 rounded-3 me-3 text-primary">
                            <i class="bi bi-calendar-range fs-3"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold text-dark m-0">Edit Cleaning Schedule</h4>
                            <p class="text-muted small mb-0">Modify timing and staff assignment for Schedule #{{ $schedule->id }}</p>
                        </div>
                    </div>
                </div>

                <div class="card-body p-4">
                    @if($errors->any())
                        <div class="alert alert-danger border-0 rounded-3 small">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.schedules.update', $schedule) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="form-label fw-bold small text-uppercase text-muted">Target Device / Location</label>
                            <select name="device_id" class="form-select form-select-lg bg-light border-0 fs-6 shadow-none" required>
                                <option value="">Select Device</option>
                                @foreach($devices as $device)
                                    <option value="{{ $device->id }}" {{ $schedule->device_id === $device->id ? 'selected' : '' }}>
                                        {{ $device->name }} ({{ $device->location ?? 'No location' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-uppercase text-muted">Service Date</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="bi bi-calendar-event"></i></span>
                                    <input type="date" name="date" class="form-control form-control-lg bg-light border-0 fs-6 shadow-none" 
                                           value="{{ old('date', $schedule->date ? $schedule->date->format('Y-m-d') : '') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-uppercase text-muted">Service Time</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="bi bi-clock"></i></span>
                                    <input type="time" name="time" class="form-control form-control-lg bg-light border-0 fs-6 shadow-none" 
                                           value="{{ old('time', $schedule->time) }}">
                                </div>
                            </div>
                        </div>

                        <hr class="my-4 opacity-25">

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-uppercase text-muted">Assigned Staff</label>
                                <select name="assigned_to" class="form-select bg-light border-0 shadow-none">
                                    <option value="">Unassigned</option>
                                    @foreach($staff as $person)
                                        <option value="{{ $person->id }}" {{ $schedule->assigned_to === $person->id ? 'selected' : '' }}>
                                            {{ $person->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-uppercase text-muted">Priority Level</label>
                                <select name="priority" class="form-select bg-light border-0 shadow-none">
                                    <option value="Normal" {{ ($schedule->priority ?? 'Normal') === 'Normal' ? 'selected' : '' }}>🔵 Normal</option>
                                    <option value="Urgent" {{ ($schedule->priority ?? 'Normal') === 'Urgent' ? 'selected' : '' }}>🔴 Urgent</option>
                                </select>
                            </div>
                        </div>

                        <div class="row g-3 mb-4 align-items-center">
                            <div class="col-md-8">
                                <label class="form-label fw-bold small text-uppercase text-muted">Task Status</label>
                                <select name="status" class="form-select bg-light border-0 shadow-none py-2">
                                    <option value="Scheduled" {{ ($schedule->status ?? 'Scheduled') === 'Scheduled' ? 'selected' : '' }}>Scheduled</option>
                                    <option value="In Progress" {{ ($schedule->status ?? 'Scheduled') === 'In Progress' ? 'selected' : '' }}>In Progress</option>
                                    <option value="Completed" {{ ($schedule->status ?? 'Scheduled') === 'Completed' ? 'selected' : '' }}>Completed</option>
                                </select>
                            </div>
                            <div class="col-md-4 pt-4">
                                <div class="form-check form-switch p-0 d-flex align-items-center justify-content-end">
                                    <label class="form-check-label me-5 fw-bold small text-muted text-uppercase" for="active">Schedule Active</label>
                                    <input type="checkbox" name="active" class="form-check-input ms-0 shadow-none" style="width: 3em; height: 1.5em;" 
                                           value="1" id="active" {{ $schedule->active ? 'checked' : '' }}>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-5 pt-3 border-top">
                            <a href="{{ route('admin.schedules.index') }}" class="btn btn-light px-4 py-2 rounded-pill fw-bold text-muted">Cancel</a>
                            <button type="submit" class="btn btn-primary px-5 py-2 rounded-pill fw-bold shadow-sm">
                                <i class="bi bi-save2 me-2"></i> Update Schedule
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    body { background-color: #f8fafc; }
    .bg-primary-subtle { background-color: rgba(59, 130, 246, 0.1) !important; }
    
    /* Bigger Form Controls */
    .form-control-lg, .form-select-lg {
        border-radius: 12px;
        padding: 0.75rem 1rem;
    }

    .form-select, .form-control {
        border-radius: 8px;
    }

    /* Style the date/time icons */
    .input-group-text {
        border-radius: 12px 0 0 12px !important;
        color: #64748b;
    }

    /* Modern Toggle Button */
    .form-check-input:checked {
        background-color: #10b981;
        border-color: #10b981;
    }

    .btn-primary {
        background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
        border: none;
    }

    .btn-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
    }
</style>
@endsection