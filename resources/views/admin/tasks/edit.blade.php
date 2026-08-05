@extends('layouts.admin')

@section('admin_content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1">Edit Task Assignment</h2>
            <p class="text-muted small">Update the details and status for Task #{{ $task->id }}</p>
        </div>
        <a href="{{ route('admin.tasks.index') }}" class="btn btn-light border shadow-sm rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i> Back to List
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
            <ul class="mb-0 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.tasks.update', $task) }}">
        @csrf
        @method('PUT')

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                    <h5 class="fw-bold mb-4 text-primary">General Information</h5>
                    
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-muted">Task Title</label>
                        <input type="text" name="title" class="form-control bg-light border-0 py-2 @error('title') is-invalid @enderror" 
                               value="{{ old('title', $task->title) }}" placeholder="e.g. Empty Bin at Level 1" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold text-muted">Location (Registered Buildings)</label>
                        <div class="input-group bg-light rounded-3 overflow-hidden px-2">
                            <span class="input-group-text bg-transparent border-0 text-primary"><i class="bi bi-geo-alt"></i></span>
                            <select name="location" class="form-select bg-transparent border-0 shadow-none py-2">
                                <option value="">Select Registered Location</option>
                                @foreach($buildings as $building)
                                    @php
                                        $locationValue = $building->name . ($building->floor ? ' - ' . $building->floor : '');
                                        $displayValue = $building->name . ($building->floor ? ' (Floor ' . $building->floor . ')' : '') . ($building->description ? ' - ' . $building->description : '');
                                    @endphp
                                    <option value="{{ $locationValue }}" {{ old('location', $task->location) == $locationValue ? 'selected' : '' }}>
                                        {{ $displayValue }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-0">
                        <label class="form-label small fw-bold text-muted">Detailed Description</label>
                        <textarea name="description" class="form-control bg-light border-0 @error('description') is-invalid @enderror" 
                                  rows="6" placeholder="Provide extra instructions for the staff...">{{ old('description', $task->description) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                    <h5 class="fw-bold mb-4 text-primary">Assignment Details</h5>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Device / Bin</label>
                        <div class="input-group bg-light rounded-3 overflow-hidden">
                            <span class="input-group-text bg-transparent border-0"><i class="bi bi-trash3 text-primary"></i></span>
                            <select name="device_id" class="form-select bg-transparent border-0 shadow-none">
                                <option value="">Select Device</option>
                                @foreach($devices as $device)
                                    <option value="{{ $device->id }}" {{ $task->device_id === $device->id ? 'selected' : '' }}>{{ $device->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Assign To (Staff)</label>
                        <div class="input-group bg-light rounded-3 overflow-hidden">
                            <span class="input-group-text bg-transparent border-0"><i class="bi bi-person-badge text-primary"></i></span>
                            <select name="assigned_to" class="form-select bg-transparent border-0 shadow-none">
                                <option value="">Unassigned</option>
                                @foreach($staff as $person)
                                    <option value="{{ $person->id }}" {{ $task->assigned_to === $person->id ? 'selected' : '' }}>{{ $person->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Schedule Date & Time</label>
                        <div class="input-group bg-light rounded-3 overflow-hidden">
                            <span class="input-group-text bg-transparent border-0"><i class="bi bi-calendar-event text-primary"></i></span>
                            <input type="datetime-local" name="scheduled_at" class="form-control bg-transparent border-0 shadow-none" 
                                   value="{{ old('scheduled_at', $task->scheduled_at ? $task->scheduled_at->format('Y-m-d\TH:i') : '') }}">
                        </div>
                    </div>

                    <div class="mb-0">
                        <label class="form-label small fw-bold text-muted">Current Status</label>
                        <select name="status" class="form-select border-2 {{ $task->status === 'completed' ? 'border-success' : 'border-warning' }} rounded-3 shadow-none">
                            <option value="pending" {{ $task->status === 'pending' ? 'selected' : '' }}>🕒 Pending</option>
                            <option value="in-progress" {{ $task->status === 'in-progress' ? 'selected' : '' }}>⚡ In Progress</option>
                            <option value="completed" {{ $task->status === 'completed' ? 'selected' : '' }}>✅ Completed</option>
                            <option value="cancelled" {{ $task->status === 'cancelled' ? 'selected' : '' }}>❌ Cancelled</option>
                        </select>
                    </div>
                </div>

                <div class="card border-0 bg-primary-subtle rounded-4 p-4">
                    <button type="submit" class="btn btn-primary w-100 rounded-pill mb-2 py-2 fw-bold shadow-sm">
                        <i class="bi bi-check2-circle me-2"></i> Update Task
                    </button>
                    <a href="{{ route('admin.tasks.index') }}" class="btn btn-link text-muted w-100 text-decoration-none small">Discard Changes</a>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
    .bg-primary-subtle { background-color: rgba(59, 130, 246, 0.1) !important; }
    .form-control:focus, .form-select:focus {
        background-color: #fff !important;
        border-color: #3b82f6 !important;
        box-shadow: 0 0 0 0.25rem rgba(59, 130, 246, 0.1);
    }
    .input-group-text {
        font-size: 1.1rem;
    }
    .btn-primary {
        background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
        border: none;
    }
    textarea.form-control {
        border-radius: 12px;
    }
</style>
@endsection