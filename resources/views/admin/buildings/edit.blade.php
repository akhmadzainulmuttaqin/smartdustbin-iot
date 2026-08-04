@extends('layouts.admin')

@section('admin_content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="text-center mb-4">
                <div class="bg-primary-subtle d-inline-block p-3 rounded-circle mb-3">
                    <i class="bi bi-pencil-square fs-3 text-primary"></i>
                </div>
                <h2 class="fw-bold text-dark">Edit Area Details</h2>
                <p class="text-muted">Update the details for <strong>{{ $building->name }}</strong>.</p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
                    <ul class="mb-0 small fw-bold">
                        @foreach($errors->all() as $error)
                            <li><i class="bi bi-exclamation-circle me-2"></i> {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-body p-4 p-md-5">
                    <form method="POST" action="{{ route('admin.buildings.update', $building) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="form-label small fw-bold text-muted text-uppercase">Area / Section Name</label>
                            <div class="input-group bg-light rounded-3 px-2">
                                <span class="input-group-text bg-transparent border-0 text-primary"><i class="bi bi-geo-alt"></i></span>
                                <input type="text" name="name" class="form-control bg-transparent border-0 py-2 shadow-none" 
                                       value="{{ old('name', $building->name) }}" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold text-muted text-uppercase">Floor Level</label>
                            <div class="input-group bg-light rounded-3 px-2">
                                <span class="input-group-text bg-transparent border-0 text-primary"><i class="bi bi-layers"></i></span>
                                <input type="text" name="floor" class="form-control bg-transparent border-0 py-2 shadow-none" 
                                       value="{{ old('floor', $building->floor) }}" placeholder="e.g. Ground Floor, Level 2" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold text-muted text-uppercase">Description</label>
                            <div class="input-group bg-light rounded-3 px-2">
                                <span class="input-group-text bg-transparent border-0 text-primary"><i class="bi bi-info-circle"></i></span>
                                <textarea name="description" class="form-control bg-transparent border-0 py-2 shadow-none" 
                                          rows="3">{{ old('description', $building->description) }}</textarea>
                            </div>
                        </div>

                        <div class="mb-5">
                            <label class="form-label small fw-bold text-muted text-uppercase">Operational Status</label>
                            <select name="status" class="form-select bg-light border-0 py-3 shadow-none fw-bold">
                                <option value="active" {{ $building->status == 'active' ? 'selected' : '' }} class="text-success">🟢 Active</option>
                                <option value="inactive" {{ $building->status == 'inactive' ? 'selected' : '' }} class="text-secondary">⚪ Inactive</option>
                            </select>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary py-3 rounded-pill fw-bold shadow-sm">
                                <i class="bi bi-save-fill me-2"></i>Update Area Details
                            </button>
                            <a href="{{ route('admin.buildings.index') }}" class="btn btn-link text-muted text-decoration-none small">
                                Cancel & Return to Directory
                            </a>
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
    
    .input-group:focus-within {
        background-color: #ffffff !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        border: 1px solid #3b82f6 !important;
    }

    .form-select:focus, .form-control:focus {
        background-color: #ffffff !important;
        border-color: #3b82f6 !important;
    }

    .btn-primary {
        background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
        border: none;
        transition: transform 0.2s ease;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
    }
</style>
@endsection
