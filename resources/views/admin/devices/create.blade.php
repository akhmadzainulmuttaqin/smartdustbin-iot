@extends('layouts.admin')

@section('admin_content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="text-center mb-4">
                <div class="bg-primary-subtle d-inline-block p-3 rounded-circle mb-3">
                    <i class="bi bi-plus-lg fs-3 text-primary"></i>
                </div>
                <h2 class="fw-bold text-dark">Register New Bin</h2>
                <p class="text-muted">Fill in the technical details to connect a new smart dustbin to the cloud.</p>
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
                    <form method="POST" action="{{ route('admin.devices.store') }}">
                        @csrf

                        <div class="mb-4">
                            <label class="form-label small fw-bold text-muted text-uppercase">Device Display Name</label>
                            <div class="input-group bg-light rounded-3 px-2">
                                <span class="input-group-text bg-transparent border-0 text-primary"><i class="bi bi-tag"></i></span>
                                <input type="text" name="name" class="form-control bg-transparent border-0 py-2 shadow-none" 
                                       value="{{ old('name') }}" placeholder="e.g. Bin-Lobby-Main" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold text-muted text-uppercase">Serial Number / Mac Address</label>
                            <div class="input-group bg-light rounded-3 px-2">
                                <span class="input-group-text bg-transparent border-0 text-primary"><i class="bi bi-hash"></i></span>
                                <input type="text" name="serial_number" class="form-control bg-transparent border-0 py-2 shadow-none" 
                                       value="{{ old('serial_number') }}" placeholder="e.g. SBN-1002-X">
                            </div>
                        </div>

                        @if($buildings->isEmpty())
                            <div class="mb-4 p-4 rounded-4 bg-warning-subtle border border-warning text-center animate__animated animate__pulse">
                                <i class="bi bi-exclamation-triangle-fill text-warning fs-1 mb-2 d-block"></i>
                                <h6 class="fw-bold text-dark">No Registered Areas Found</h6>
                                <p class="text-muted small mb-3">You must register at least one mall area before you can add a new device.</p>
                                <a href="{{ route('admin.buildings.create') }}" class="btn btn-warning btn-sm rounded-pill px-4 fw-bold shadow-sm">
                                    <i class="bi bi-plus-circle me-1"></i>Register First Area
                                </a>
                            </div>
                        @else
                            <div class="mb-4">
                                <label class="form-label small fw-bold text-muted text-uppercase">Deployment Area & Floor</label>
                                <div class="input-group bg-light rounded-3 px-2">
                                    <span class="input-group-text bg-transparent border-0 text-primary"><i class="bi bi-geo-alt-fill"></i></span>
                                    <select id="building_select" class="form-select bg-transparent border-0 py-2 shadow-none fw-bold" required>
                                        <option value="" disabled selected>-- Select Registered Mall Area --</option>
                                        @foreach($buildings as $building)
                                            <option value="{{ $building->id }}" 
                                                    data-name="{{ $building->name }}" 
                                                    data-floor="{{ $building->floor }}"
                                                    data-description="{{ $building->description ?? '' }}"
                                                    {{ old('location') == $building->name && old('floor') == $building->floor ? 'selected' : '' }}>
                                                {{ $building->name }} (Floor: {{ $building->floor }}{{ $building->description ? ' - ' . $building->description : '' }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <input type="hidden" name="location" id="hidden_location" value="{{ old('location') }}">
                                <input type="hidden" name="floor" id="hidden_floor" value="{{ old('floor') }}">

                                <!-- Selection Preview Card -->
                                <div id="selection_preview" class="card border-0 bg-primary-subtle rounded-4 p-3 mt-3 d-none animate__animated animate__fadeIn">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary text-white rounded-circle p-2 me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                            <i class="bi bi-pin-map-fill"></i>
                                        </div>
                                        <div>
                                            <div class="small text-muted text-uppercase fw-bold" style="font-size: 0.72rem; letter-spacing: 0.5px;">Selected Deployment Placement</div>
                                            <div class="fw-bold text-dark fs-6" id="preview_details">Food Court &bull; Level 2</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="mb-5">
                            <label class="form-label small fw-bold text-muted text-uppercase">Initial Operational Status</label>
                            <select name="status" class="form-select bg-light border-0 py-3 shadow-none fw-bold">
                                <option value="active" class="text-success">🟢 Active / Connected</option>
                                <option value="inactive" class="text-secondary">⚪ Inactive / Standby</option>
                                <option value="maintenance" class="text-warning">🟠 Maintenance Mode</option>
                            </select>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary py-3 rounded-pill fw-bold shadow-sm">
                                <i class="bi bi-cloud-upload-fill me-2"></i>Register Device
                            </button>
                            <a href="{{ route('admin.devices.index') }}" class="btn btn-link text-muted text-decoration-none small">
                                Cancel & Return to Inventory
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="mt-4 p-3 bg-white-50 border border-white rounded-4 text-center">
                <p class="small text-muted mb-0">
                    <i class="bi bi-info-circle me-1"></i> 
                    After registration, the device will appear in the <strong>Dashboard</strong> for real-time monitoring.
                </p>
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
        // Initial call in case old input exists
        updatePreview();
    }
});
</script>
@endsection