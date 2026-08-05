@extends('layouts.admin')

@section('admin_content')
<div class="container py-4">
    <div class="mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small">
                <li class="breadcrumb-item"><a href="{{ route('admin.devices.index') }}" class="text-decoration-none text-muted">Devices</a></li>
                <li class="breadcrumb-item active fw-bold text-primary">Configuration</li>
            </ol>
        </nav>
        <h2 class="fw-bold text-dark">Hardware Configuration</h2>
        <p class="text-muted small">Update system parameters and physical placement for <strong>{{ $device->name }}</strong></p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
            <ul class="mb-0 small fw-bold">
                @foreach($errors->all() as $error)
                    <li><i class="bi bi-x-circle me-2"></i> {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.devices.update', $device) }}">
        @csrf
        @method('PUT')

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <h5 class="fw-bold mb-0 text-primary"><i class="bi bi-cpu me-2"></i>Device Identity</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-4 text-center p-3 bg-light rounded-4 border border-dashed">
                            <i class="bi bi-trash3 text-muted display-4"></i>
                            <div class="mt-2 small text-muted">ID: <span class="fw-bold">#{{ $device->id }}</span></div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted text-uppercase">Friendly Name</label>
                            <input type="text" name="name" class="form-control bg-light border-0 py-2 shadow-none" 
                                   value="{{ old('name', $device->name) }}" placeholder="e.g. Smart Bin Block A" required>
                        </div>

                        <div class="mb-0">
                            <label class="form-label small fw-bold text-muted text-uppercase">Serial Number (UID)</label>
                            <div class="input-group bg-light rounded-3 overflow-hidden">
                                <span class="input-group-text bg-transparent border-0"><i class="bi bi-qr-code-scan"></i></span>
                                <input type="text" name="serial_number" class="form-control bg-transparent border-0 py-2 shadow-none" 
                                       value="{{ old('serial_number', $device->serial_number) }}" placeholder="e.g. SBN-2024-XXXX">
                            </div>
                            <small class="text-muted extra-small mt-1 d-block">This is the unique hardware identifier for the sensor.</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                    <h5 class="fw-bold mb-4 text-primary"><i class="bi bi-geo-alt me-2"></i>Deployment</h5>
                    
                    @if($buildings->isEmpty())
                        <div class="mb-4 p-4 rounded-4 bg-warning-subtle border border-warning text-center animate__animated animate__pulse">
                            <i class="bi bi-exclamation-triangle-fill text-warning fs-2 mb-2 d-block"></i>
                            <h6 class="fw-bold text-dark">No Registered Areas Found</h6>
                            <p class="text-muted small mb-3">You must register at least one mall area to configure deployment.</p>
                            <a href="{{ route('admin.buildings.create') }}" class="btn btn-warning btn-sm rounded-pill px-4 fw-bold shadow-sm">
                                <i class="bi bi-plus-circle me-1"></i>Register Area
                            </a>
                        </div>
                    @else
                        @php
                            $matched = false;
                            foreach ($buildings as $building) {
                                if ($building->name === $device->location && $building->floor === $device->floor) {
                                    $matched = true;
                                    break;
                                }
                            }
                        @endphp
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted text-uppercase">Deployment Area & Floor</label>
                            <div class="input-group bg-light rounded-3 px-2">
                                <span class="input-group-text bg-transparent border-0 text-primary"><i class="bi bi-geo-alt-fill"></i></span>
                                <select id="building_select" class="form-select bg-transparent border-0 py-2 shadow-none fw-bold" required>
                                    <option value="" disabled {{ !$matched && empty($device->location) ? 'selected' : '' }}>-- Select Registered Mall Area --</option>
                                    @if(!$matched && !empty($device->location))
                                        <option value="legacy" 
                                                data-name="{{ $device->location }}" 
                                                data-floor="{{ $device->floor }}" 
                                                data-description=""
                                                selected>
                                            ⚠️ {{ $device->location }} (Floor: {{ $device->floor }}) [Unregistered]
                                        </option>
                                    @endif
                                    @foreach($buildings as $building)
                                        <option value="{{ $building->id }}" 
                                                data-name="{{ $building->name }}" 
                                                data-floor="{{ $building->floor }}"
                                                data-description="{{ $building->description ?? '' }}"
                                                {{ (old('location', $device->location) == $building->name && old('floor', $device->floor) == $building->floor) ? 'selected' : '' }}>
                                            {{ $building->name }} (Floor: {{ $building->floor }}{{ $building->description ? ' - ' . $building->description : '' }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <input type="hidden" name="location" id="hidden_location" value="{{ old('location', $device->location) }}">
                            <input type="hidden" name="floor" id="hidden_floor" value="{{ old('floor', $device->floor) }}">

                            <!-- Selection Preview Card -->
                            <div id="selection_preview" class="card border-0 bg-primary-subtle rounded-4 p-3 mt-3 d-none animate__animated animate__fadeIn">
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary text-white rounded-circle p-2 me-3 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                                        <i class="bi bi-pin-map-fill"></i>
                                    </div>
                                    <div>
                                        <div class="small text-muted text-uppercase fw-bold" style="font-size: 0.7rem; letter-spacing: 0.5px;">Selected Placement</div>
                                        <div class="fw-bold text-dark fs-6" id="preview_details">Food Court &bull; Level 2</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="mb-0">
                        <label class="form-label small fw-bold text-muted text-uppercase">Operational Status</label>
                        <select name="status" class="form-select border-2 {{ $device->status === 'active' ? 'border-success' : 'border-secondary' }} rounded-3 shadow-none py-2 fw-bold text-dark">
                            <option value="active" {{ $device->status === 'active' ? 'selected' : '' }}>🟢 Active / Online</option>
                            <option value="inactive" {{ $device->status === 'inactive' ? 'selected' : '' }}>⚪ Inactive / Offline</option>
                            <option value="maintenance" {{ $device->status === 'maintenance' ? 'selected' : '' }}>🟠 Maintenance Required</option>
                        </select>
                    </div>
                </div>

                <div class="card border-0 bg-primary shadow-sm rounded-4 p-4">
                    <button type="submit" class="btn btn-white w-100 rounded-pill py-2 fw-bold shadow-sm mb-2">
                        Update Configuration
                    </button>
                    <a href="{{ route('admin.devices.index') }}" class="btn btn-link text-white text-decoration-none w-100 small opacity-75">Discard Changes</a>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
    .bg-light { background-color: #f8fafc !important; }
    .extra-small { font-size: 0.75rem; }
    .btn-white { background-color: white; color: var(--bs-primary); border: none; }
    .btn-white:hover { background-color: #f1f5f9; color: #1e40af; }
    
    .form-control:focus, .form-select:focus {
        background-color: #ffffff !important;
        box-shadow: 0 0 0 0.25rem rgba(59, 130, 246, 0.1) !important;
        border: 1px solid #3b82f6 !important;
    }

    .card-header { border-bottom: 1px solid #f1f5f9; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const buildingSelect = document.getElementById('building_select');
    const hiddenLocation = document.getElementById('hidden_location');
    const hiddenFloor = document.getElementById('hidden_floor');
    const selectionPreview = document.getElementById('selection_preview');
    const previewDetails = document.getElementById('preview_details');

    function updatePreview() {
        if (!buildingSelect) return;
        const selectedOption = buildingSelect.options[buildingSelect.selectedIndex];
        if (selectedOption && !selectedOption.disabled && selectedOption.value !== "") {
            const name = selectedOption.getAttribute('data-name');
            const floor = selectedOption.getAttribute('data-floor');
            const description = selectedOption.getAttribute('data-description');
            
            hiddenLocation.value = name;
            hiddenFloor.value = floor;
            
            let descHtml = description ? ` <span class="text-muted mx-2">&bull;</span> <span class="text-muted small">${description}</span>` : '';
            previewDetails.innerHTML = `<span class="fw-bold text-primary">${name}</span> <span class="text-muted mx-2">&bull;</span> <span class="badge bg-primary text-white px-3 py-1 rounded-pill small fw-bold">${floor}</span>${descHtml}`;
            selectionPreview.classList.remove('d-none');
        } else {
            selectionPreview.classList.add('d-none');
        }
    }

    if (buildingSelect) {
        buildingSelect.addEventListener('change', updatePreview);
        // Initial call to show already selected location/floor
        updatePreview();
    }
});
</script>
@endsection