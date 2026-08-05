@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">
    <div class="row g-0">
        <!-- Sidebar remains similar for consistency -->
        <div class="col-md-3 col-lg-2 sidebar shadow-lg">
            <div class="sidebar-header d-flex align-items-center">
                <div class="logo-box me-2 shadow-sm">
                    <i class="bi bi-recycle text-white"></i>
                </div>
                <h5 class="m-0 fw-bold text-white">Staff <span class="text-blue-accent">Panel</span></h5>
            </div>

            <nav class="nav flex-column custom-nav">
                <div class="nav-label">Main Menu</div>
                <a href="{{ route('staff.dashboard') }}" class="nav-link">
                    <i class="bi bi-grid-1x2-fill"></i> Dashboard
                </a>

                <div class="nav-label mt-4">Tasks & Operations</div>
                <a href="{{ route('staff.dashboard') }}#assigned-tasks" class="nav-link">
                    <i class="bi bi-clipboard-check-fill"></i> Assigned Tasks
                </a>

                <a href="{{ route('staff.report') }}" class="nav-link active">
                    <i class="bi bi-exclamation-triangle-fill"></i> Report Problem
                </a>

                <a href="{{ route('staff.history') }}" class="nav-link">
                    <i class="bi bi-clock-history"></i> History
                </a>

                <div class="sidebar-footer mt-auto">
                    <hr class="mx-3 border-secondary opacity-25">
                    <a href="{{ route('staff.profile') }}" class="nav-link">
                        <i class="bi bi-person-circle"></i> My Profile
                    </a>
                    <a href="{{ route('logout') }}" class="nav-link text-danger logout-btn" 
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                </div>
            </nav>
        </div>

        <div class="col-md-9 col-lg-10 content-area">
            <div class="header-banner">
                <div class="overlay p-5">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="badge bg-warning text-dark mb-2 px-3 py-2 rounded-pill fw-bold urban-badge shadow-sm">
                                <i class="bi bi-megaphone-fill me-1"></i> MAINTENANCE SYSTEM
                            </span>
                            <h2 class="display-5 fw-bold text-white mb-2">Report Device Problem</h2>
                            <p class="text-white-50 fs-5 mb-0">Help us keep the smart network running by reporting issues instantly.</p>
                        </div>
                        <a href="{{ route('staff.dashboard') }}" class="btn btn-blur rounded-pill px-4 py-2 fw-bold text-white shadow-sm border-0">
                            <i class="bi bi-arrow-left me-2"></i>Dashboard
                        </a>
                    </div>
                </div>
            </div>

            <div class="container py-5 px-4 mb-5" style="margin-top: -60px;">
                <div class="row justify-content-center">
                    <div class="col-xl-9">
                        @if(session('success'))
                            <div class="alert alert-success border-0 shadow-lg rounded-4 mb-4 p-4 animate__animated animate__fadeIn">
                                <div class="d-flex align-items-center">
                                    <div class="bg-success text-white rounded-circle p-2 me-3">
                                        <i class="bi bi-check-lg fs-4"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-0">Success!</h6>
                                        <p class="mb-0 small opacity-75">{{ session('success') }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="alert alert-danger border-0 shadow-lg rounded-4 mb-4 p-4 animate__animated animate__shakeX">
                                <div class="d-flex align-items-center">
                                    <div class="bg-danger text-white rounded-circle p-2 me-3">
                                        <i class="bi bi-x-lg fs-4"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-0">Validation Errors</h6>
                                        <ul class="mb-0 small opacity-75">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="card border-0 shadow-premium rounded-5 overflow-hidden">
                            <div class="card-body p-0">
                                <div class="row g-0">
                                    <!-- Left side: Form -->
                                    <div class="col-lg-7 p-5">
                                        <div class="mb-5">
                                            <h4 class="fw-bold text-dark mb-2">Issue Details</h4>
                                            <p class="text-muted small">Please fill in the information below carefully.</p>
                                            <div class="accent-line"></div>
                                        </div>

                                        <form action="{{ route('staff.report.store') }}" method="POST" enctype="multipart/form-data" id="reportForm">
                                            @csrf

                                            <div class="form-floating mb-4">
                                                <select name="device_id" id="device_id" class="form-select modern-control" required>
                                                    <option value="" disabled selected>Choose a device...</option>
                                                    @foreach($devices as $device)
                                                        @php
                                                            $building = \App\Models\Building::where('name', $device->location)->where('floor', $device->floor)->first();
                                                            $locDesc = [];
                                                            if ($device->location) $locDesc[] = $device->location;
                                                            if ($device->floor) $locDesc[] = 'Floor: ' . $device->floor;
                                                            if ($building && $building->description) $locDesc[] = $building->description;
                                                            $locationStr = implode(' - ', $locDesc) ?: 'Global';
                                                        @endphp
                                                        <option value="{{ $device->id }}">{{ $device->name }} ({{ $device->serial_number }}) - {{ $locationStr }}</option>
                                                    @endforeach
                                                </select>
                                                <label for="device_id" class="text-muted"><i class="bi bi-cpu me-2"></i>Device ID</label>
                                            </div>

                                            <div class="form-floating mb-4">
                                                <select name="problem_category" id="problem_category" class="form-select modern-control" required>
                                                    <option value="" disabled selected>Select category...</option>
                                                    <option value="Sensor">Sensor Issue</option>
                                                    <option value="Battery">Battery Issue</option>
                                                    <option value="Physical">Physical Damage</option>
                                                    <option value="Offline">Device Offline</option>
                                                </select>
                                                <label for="problem_category" class="text-muted"><i class="bi bi-tag me-2"></i>Problem Category</label>
                                            </div>

                                            <div class="mb-4">
                                                <label class="form-label fw-bold text-dark small mb-3">
                                                    <i class="bi bi-camera-fill me-2 text-primary"></i>EVIDENCE IMAGE
                                                </label>
                                                <div class="file-drop-zone rounded-4 text-center p-4 border-dashed" id="dropZone">
                                                    <i class="bi bi-cloud-arrow-up display-5 text-primary mb-2 d-block"></i>
                                                    <p class="mb-2 fw-medium">Drag and drop or click to upload</p>
                                                    <p class="text-muted small mb-3">PNG, JPG or JPEG (Max. 5MB)</p>
                                                    <button type="button" class="btn btn-outline-primary rounded-pill px-4 btn-sm" onclick="document.getElementById('evidence_image').click()">
                                                        Browse Files
                                                    </button>
                                                    <input type="file" name="evidence_image" id="evidence_image" class="d-none" accept="image/*" required onchange="previewImage(this)">
                                                    
                                                    <div id="imagePreviewContainer" class="mt-3 d-none">
                                                        <div class="position-relative d-inline-block">
                                                            <img id="imagePreview" src="#" class="rounded-4 shadow-sm" style="max-height: 150px;">
                                                            <button type="button" class="btn btn-danger btn-sm rounded-circle position-absolute top-0 start-100 translate-middle" onclick="removeImage()">
                                                                <i class="bi bi-x"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-floating mb-5">
                                                <textarea name="staff_review" id="staff_review" class="form-control modern-control" style="height: 150px" placeholder="Describe the problem..." required></textarea>
                                                <label for="staff_review" class="text-muted"><i class="bi bi-chat-left-text me-2"></i>Staff Review / Description</label>
                                            </div>

                                            <div class="d-grid mb-3">
                                                <button type="submit" class="btn btn-primary btn-lg rounded-pill fw-bold shadow-blue py-3">
                                                    <span class="me-2">SUBMIT REPORT</span>
                                                    <i class="bi bi-arrow-right"></i>
                                                </button>
                                            </div>
                                            <p class="text-center text-muted small mb-0">
                                                <i class="bi bi-shield-check me-1 text-success"></i> Your report will be sent directly to admin for review.
                                            </p>
                                        </form>
                                    </div>

                                    <!-- Right side: Info/Aesthetic -->
                                    <div class="col-lg-5 bg-gradient-staff p-5 text-white d-flex flex-column justify-content-center">
                                        <div class="mb-4 animate__animated animate__fadeInRight">
                                            <div class="icon-circle mb-4">
                                                <i class="bi bi-tools"></i>
                                            </div>
                                            <h3 class="fw-bold mb-3">Why Report?</h3>
                                            <p class="opacity-75 lead fs-6">Timely reporting ensures that our waste management network remains efficient and avoids overflow issues.</p>
                                        </div>

                                        <div class="mt-4 pt-4 border-top border-white border-opacity-25 animate__animated animate__fadeInRight" style="animation-delay: 0.2s">
                                            <div class="d-flex mb-4">
                                                <div class="me-3 fs-3 text-warning"><i class="bi bi-lightning-charge"></i></div>
                                                <div>
                                                    <h6 class="fw-bold mb-1">Instant Response</h6>
                                                    <p class="small opacity-75 mb-0">Admins are notified immediately after your submission.</p>
                                                </div>
                                            </div>
                                            <div class="d-flex mb-4">
                                                <div class="me-3 fs-3 text-info"><i class="bi bi-geo-alt"></i></div>
                                                <div>
                                                    <h6 class="fw-bold mb-1">Accurate Location</h6>
                                                    <p class="small opacity-75 mb-0">Make sure to select the correct device for the tech team.</p>
                                                </div>
                                            </div>
                                            <div class="d-flex">
                                                <div class="me-3 fs-3 text-success"><i class="bi bi-clipboard-data"></i></div>
                                                <div>
                                                    <h6 class="fw-bold mb-1">Work Tracking</h6>
                                                    <p class="small opacity-75 mb-0">Your reports are logged in your performance history.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* SIDEBAR (Standard) */
    .sidebar { background-color: #0f172a; min-height: 100vh; position: sticky; top: 0; z-index: 1000; }
    .sidebar-header { padding: 30px 25px; }
    .logo-box { background: #3b82f6; width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; border-radius: 10px; font-size: 1.2rem; }
    .text-blue-accent { color: #60a5fa; }
    .nav-label { color: #64748b; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 1.5px; font-weight: 700; padding: 10px 25px; }
    .custom-nav .nav-link { color: #94a3b8; padding: 12px 25px; display: flex; align-items: center; font-weight: 500; transition: all 0.3s ease; border-left: 4px solid transparent; text-decoration: none; }
    .custom-nav .nav-link i { margin-right: 15px; font-size: 1.1rem; }
    .custom-nav .nav-link:hover { background-color: rgba(255, 255, 255, 0.05); color: #ffffff; padding-left: 30px; }
    .custom-nav .nav-link.active { background: linear-gradient(90deg, rgba(59, 130, 246, 0.15) 0%, rgba(59, 130, 246, 0) 100%); color: #60a5fa; border-left-color: #3b82f6; font-weight: 600; }

    /* REDESIGN STYLES */
    .content-area { background-color: #f1f5f9; min-height: 100vh; }
    
    .header-banner { 
        background-image: url('https://images.unsplash.com/photo-1532996122724-e3c354a0b15b?q=80&w=2070&auto=format&fit=crop'); 
        background-size: cover;
        background-position: center;
        height: 280px;
        position: relative;
    }
    
    .header-banner .overlay {
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: linear-gradient(135deg, rgba(15, 23, 42, 0.9) 0%, rgba(30, 41, 59, 0.7) 100%);
    }

    .btn-blur {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(10px);
        transition: all 0.3s ease;
    }
    .btn-blur:hover { background: rgba(255, 255, 255, 0.25); transform: translateY(-2px); }

    .shadow-premium { box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15); }

    .accent-line {
        width: 50px;
        height: 4px;
        background: #3b82f6;
        border-radius: 2px;
    }

    .modern-control {
        border: 1px solid #e2e8f0;
        border-radius: 12px !important;
        padding-top: 1.625rem !important;
        padding-bottom: 0.625rem !important;
        background-color: #f8fafc;
        transition: all 0.3s ease;
    }
    .modern-control:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        background-color: #fff;
    }

    .file-drop-zone {
        border: 2px dashed #cbd5e1;
        background-color: #f8fafc;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    .file-drop-zone:hover {
        border-color: #3b82f6;
        background-color: rgba(59, 130, 246, 0.05);
    }

    .shadow-blue { box-shadow: 0 10px 15px -3px rgba(59, 130, 246, 0.4); transition: all 0.3s ease; }
    .shadow-blue:hover { transform: translateY(-2px); box-shadow: 0 20px 25px -5px rgba(59, 130, 246, 0.4); }

    .bg-gradient-staff {
        background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
        position: relative;
        overflow: hidden;
    }
    .bg-gradient-staff::after {
        content: '';
        position: absolute;
        top: -50%; right: -50%;
        width: 200%; height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
    }

    .icon-circle {
        width: 70px; height: 70px;
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(5px);
        border-radius: 20px;
        display: flex;
        align-items: center; justify-content: center;
        font-size: 2rem;
    }

    .urban-badge {
        letter-spacing: 1px;
        font-size: 0.75rem;
    }
</style>

<script>
    function previewImage(input) {
        const container = document.getElementById('imagePreviewContainer');
        const preview = document.getElementById('imagePreview');
        const dropZone = document.getElementById('dropZone');

        if (input.files && input.files[0]) {
            const reader = new FileReader();

            reader.onload = function(e) {
                preview.src = e.target.result;
                container.classList.remove('d-none');
                // hide placeholder bits
                dropZone.querySelectorAll('i, p, button').forEach(el => {
                    if (el.id !== 'imagePreviewContainer') el.classList.add('d-none');
                });
            }

            reader.readAsDataURL(input.files[0]);
        }
    }

    function removeImage() {
        const input = document.getElementById('evidence_image');
        const container = document.getElementById('imagePreviewContainer');
        const dropZone = document.getElementById('dropZone');
        
        input.value = '';
        container.classList.add('d-none');
        
        // show placeholder bits again
        dropZone.querySelectorAll('i, p, button').forEach(el => {
            el.classList.remove('d-none');
        });
    }

    // Drag and drop logic
    const dropZone = document.getElementById('dropZone');
    
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, preventDefaults, false);
    });

    function preventDefaults (e) {
        e.preventDefault();
        e.stopPropagation();
    }

    ['dragenter', 'dragover'].forEach(eventName => {
        dropZone.addEventListener(eventName, () => dropZone.classList.add('border-primary'), false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, () => dropZone.classList.remove('border-primary'), false);
    });

    dropZone.addEventListener('drop', handleDrop, false);

    function handleDrop(e) {
        let dt = e.dataTransfer;
        let files = dt.files;
        document.getElementById('evidence_image').files = files;
        previewImage(document.getElementById('evidence_image'));
    }
</script>

<!-- Add Animate.css for extra polish -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
@endsection
