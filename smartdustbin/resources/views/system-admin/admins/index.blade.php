@extends('layouts.system-admin')

@section('system_content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold m-0">Administrator Management</h5>
        <p class="text-muted small mb-0">Approve, reject, or manage system administrators</p>
    </div>
    <a href="{{ route('system-admin.admins.create') }}" class="btn btn-primary rounded-pill px-4">
        <i class="bi bi-plus-lg me-1"></i> Add New Admin
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4 border-0 text-muted small text-uppercase">Admin Details</th>
                    <th class="border-0 text-muted small text-uppercase">Role</th>
                    <th class="border-0 text-muted small text-uppercase">Company</th>
                    <th class="border-0 text-muted small text-uppercase">Status</th>
                    <th class="border-0 text-muted small text-uppercase text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($admins as $admin)
                <tr>
                    <td class="ps-4">
                        <div class="d-flex align-items-center">
                            <div class="avatar-circle bg-primary-soft text-primary me-3">
                                {{ strtoupper(substr($admin->name, 0, 1)) }}
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold">{{ $admin->name }}</h6>
                                <small class="text-muted">{{ $admin->email }}</small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="badge bg-secondary-soft text-secondary rounded-pill px-3">
                            {{ ucfirst($admin->role) }}
                        </span>
                    </td>
                    <td>
                        @if($admin->company)
                            <div>
                                <span class="fw-bold text-dark small d-block mb-1">{{ $admin->company->name }}</span>
                                <div class="mb-2 d-flex gap-2 align-items-center">
                                    <span class="text-muted small" style="font-size: 0.75rem;" title="Admins"><i class="bi bi-person-badge-fill text-primary"></i> {{ $admin->company->users()->where('role', 'admin')->count() }}</span>
                                    <span class="text-muted small" style="font-size: 0.75rem;" title="Staff"><i class="bi bi-people-fill text-success"></i> {{ $admin->company->users()->where('role', 'staff')->count() }}</span>
                                    <span class="text-muted small" style="font-size: 0.75rem;" title="Devices"><i class="bi bi-cpu-fill text-info"></i> {{ $admin->company->devices()->count() }}</span>
                                </div>
                                <button type="button" class="btn btn-link text-primary p-0 small fw-bold" style="font-size: 0.8rem; text-decoration: none;" 
                                    data-bs-toggle="modal" data-bs-target="#companyModal{{ $admin->id }}">
                                    <i class="bi bi-eye-fill"></i> View Details
                                </button>
                            </div>
                        @else
                            <span class="text-muted small">N/A</span>
                        @endif
                    </td>
                    <td>
                        @if($admin->status === 'approved')
                            <span class="badge bg-success-soft text-success rounded-pill px-3">
                                <i class="bi bi-check-circle-fill me-1"></i> Approved
                            </span>
                        @elseif($admin->status === 'pending')
                            <span class="badge bg-warning-soft text-warning rounded-pill px-3">
                                <i class="bi bi-clock-history me-1"></i> Pending
                            </span>
                        @elseif($admin->status === 'rejected')
                            <span class="badge bg-danger-soft text-danger rounded-pill px-3">
                                <i class="bi bi-x-circle-fill me-1"></i> Rejected
                            </span>
                        @endif
                    </td>
                    <td class="text-end pe-4">
                        <div class="d-flex justify-content-end gap-2">
                            @if($admin->status !== 'approved')
                            <form action="{{ route('system-admin.admins.approve', $admin) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn-action-icon text-success bg-success-soft" title="Approve Admin">
                                    <i class="bi bi-check-lg"></i>
                                </button>
                            </form>
                            @endif
                            
                            @if($admin->status !== 'rejected')
                            <form action="{{ route('system-admin.admins.reject', $admin) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn-action-icon text-warning bg-warning-soft" title="Reject Admin">
                                    <i class="bi bi-x-circle"></i>
                                </button>
                            </form>
                            @endif

                            <form action="{{ route('system-admin.admins.delete', $admin) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this admin?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-action-icon text-danger bg-danger-soft" title="Delete Admin">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </form>
                        </div>

                        <!-- Company Details Modal -->
                        @if($admin->company)
                        <div class="modal fade text-start" id="companyModal{{ $admin->id }}" tabindex="-1" aria-labelledby="companyModalLabel{{ $admin->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <div class="modal-content border-0 shadow-lg rounded-4">
                                    <div class="modal-header border-0 bg-light py-3 px-4" style="border-radius: 16px 16px 0 0;">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-circle bg-primary-soft text-primary me-3">
                                                <i class="bi bi-building"></i>
                                            </div>
                                            <div>
                                                <h5 class="modal-title fw-bold text-dark m-0" id="companyModalLabel{{ $admin->id }}">Company & Admin Details</h5>
                                                <span class="text-muted small">Submitted by {{ $admin->name }}</span>
                                            </div>
                                        </div>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body p-4">
                                        <div class="row g-4">
                                            <!-- Left side: Admin details & contact -->
                                            <div class="col-md-5 border-end border-light">
                                                <h6 class="fw-bold text-uppercase text-muted small mb-3">Admin Account Details</h6>
                                                <div class="mb-3">
                                                    <label class="text-muted small d-block mb-1">Full Name</label>
                                                    <span class="fw-bold text-dark">{{ $admin->name }}</span>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="text-muted small d-block mb-1">Email Address</label>
                                                    <span class="fw-bold text-dark">{{ $admin->email }}</span>
                                                </div>
                                                <div class="mb-4">
                                                    <label class="text-muted small d-block mb-1">Phone Number</label>
                                                    <span class="fw-bold text-dark">{{ $admin->phone_number ?? $admin->phone ?? 'N/A' }}</span>
                                                </div>

                                                <h6 class="fw-bold text-uppercase text-muted small mb-3">Company Details</h6>
                                                <div class="mb-2">
                                                    <label class="text-muted small d-block mb-1">SSM Registration No.</label>
                                                    <span class="fw-bold text-dark"><i class="bi bi-card-text me-1 text-primary"></i> {{ $admin->company->registration_number ?? 'N/A' }}</span>
                                                </div>
                                                <div class="mb-2">
                                                    <label class="text-muted small d-block mb-1">Company Phone</label>
                                                    <span class="fw-bold text-dark"><i class="bi bi-telephone me-1 text-primary"></i> {{ $admin->company->phone ?? 'N/A' }}</span>
                                                </div>
                                                <div class="mb-2">
                                                    <label class="text-muted small d-block mb-1">Company Email</label>
                                                    <span class="fw-bold text-dark"><i class="bi bi-envelope me-1 text-primary"></i> {{ $admin->company->email ?? 'N/A' }}</span>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="text-muted small d-block mb-1">Company Address</label>
                                                    <span class="fw-bold text-dark" style="font-size: 0.85rem;"><i class="bi bi-geo-alt me-1 text-primary"></i> {{ $admin->company->address ?? 'N/A' }}</span>
                                                </div>

                                                <h6 class="fw-bold text-uppercase text-muted small mt-4 mb-3">Company Resources</h6>
                                                <div class="d-flex gap-2 flex-wrap">
                                                    <div class="badge bg-primary-soft text-primary rounded-pill px-3 py-2 border-0 fw-bold">
                                                        <i class="bi bi-person-badge-fill me-1"></i>
                                                        {{ $admin->company->users()->where('role', 'admin')->count() }} Admins
                                                    </div>
                                                    <div class="badge bg-success-soft text-success rounded-pill px-3 py-2 border-0 fw-bold">
                                                        <i class="bi bi-people-fill me-1"></i>
                                                        {{ $admin->company->users()->where('role', 'staff')->count() }} Staff
                                                    </div>
                                                    <div class="badge bg-info-soft text-info rounded-pill px-3 py-2 border-0 fw-bold">
                                                        <i class="bi bi-cpu-fill me-1"></i>
                                                        {{ $admin->company->devices()->count() }} Devices
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Right side: Verification Documents -->
                                            <div class="col-md-7">

                                                <h6 class="fw-bold text-uppercase text-muted small mb-3">Verification Documents</h6>
                                                
                                                <div class="row g-2 mb-4">
                                                    <div class="col-12 mb-2">
                                                        <label class="text-muted small d-block mb-1">SSM Registration Certificate</label>
                                                        @if($admin->company->ssm_certificate_path)
                                                            <a href="{{ asset('storage/' . $admin->company->ssm_certificate_path) }}" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                                                                <i class="bi bi-file-earmark-pdf-fill me-1"></i> View SSM Certificate
                                                            </a>
                                                        @else
                                                            <span class="text-danger small"><i class="bi bi-x-circle me-1"></i> Not provided</span>
                                                        @endif
                                                    </div>

                                                    <div class="col-6">
                                                        <label class="text-muted small d-block mb-1">Business License</label>
                                                        @if($admin->company->business_license_path)
                                                            <a href="{{ asset('storage/' . $admin->company->business_license_path) }}" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                                                                <i class="bi bi-file-earmark-check-fill me-1"></i> View License
                                                            </a>
                                                        @else
                                                            <span class="text-muted small text-secondary"><i class="bi bi-info-circle me-1"></i> Not uploaded</span>
                                                        @endif
                                                    </div>

                                                    <div class="col-6">
                                                        <label class="text-muted small d-block mb-1">Tax / Bank Document</label>
                                                        @if($admin->company->tax_document_path)
                                                            <a href="{{ asset('storage/' . $admin->company->tax_document_path) }}" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                                                                <i class="bi bi-file-earmark-medical-fill me-1"></i> View Document
                                                            </a>
                                                        @else
                                                            <span class="text-muted small text-secondary"><i class="bi bi-info-circle me-1"></i> Not uploaded</span>
                                                        @endif
                                                    </div>
                                                </div>

                                                <div>
                                                    <label class="text-muted small d-block mb-2">Current Approval Status</label>
                                                    @if($admin->status === 'approved')
                                                        <span class="badge bg-success text-white px-3 py-2 rounded-pill"><i class="bi bi-check-circle-fill me-1"></i> Approved</span>
                                                    @elseif($admin->status === 'pending')
                                                        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill"><i class="bi bi-clock-history me-1"></i> Pending Approval</span>
                                                    @else
                                                        <span class="badge bg-danger text-white px-3 py-2 rounded-pill"><i class="bi bi-x-circle-fill me-1"></i> Rejected</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-0 bg-light py-3 px-4 d-flex justify-content-between" style="border-radius: 0 0 16px 16px;">
                                        <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Close</button>
                                        @if($admin->status === 'pending')
                                            <div class="d-flex gap-2">
                                                <form action="{{ route('system-admin.admins.reject', $admin) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="btn btn-danger rounded-pill px-4" onclick="return confirm('Reject this admin application?')">
                                                        <i class="bi bi-x-circle me-1"></i> Reject
                                                    </button>
                                                </form>
                                                <form action="{{ route('system-admin.admins.approve', $admin) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="btn btn-success rounded-pill px-4">
                                                        <i class="bi bi-check-circle me-1"></i> Approve Admin
                                                    </button>
                                                </form>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-5">
                        <div class="text-muted">
                            <i class="bi bi-people-fill display-4 mb-3"></i>
                            <p>No administrators found.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white border-0 py-3">
        {{ $admins->links() }}
    </div>
</div>

<style>
    .bg-primary-soft { background-color: rgba(13, 110, 253, 0.1); }
    .bg-success-soft { background-color: rgba(25, 135, 84, 0.1); }
    .bg-info-soft { background-color: rgba(13, 202, 240, 0.1); }
    .bg-warning-soft { background-color: rgba(255, 193, 7, 0.1); }
    .bg-danger-soft { background-color: rgba(220, 53, 69, 0.1); }
    .bg-secondary-soft { background-color: rgba(108, 117, 125, 0.1); }
    
    .avatar-circle {
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-weight: bold;
        font-size: 1.1rem;
    }

    .icon-box-sm {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        font-size: 1rem;
    }
    

    .btn-action-icon {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        border: none;
        transition: all 0.2s ease;
        font-size: 1.1rem;
    }
    
    .btn-action-icon:hover {
        transform: translateY(-2px);
        filter: brightness(0.95);
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
    }

    .shadow-premium { box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04); }
    .fw-800 { font-weight: 800; }
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
@endsection
