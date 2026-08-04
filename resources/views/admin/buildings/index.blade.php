@extends('layouts.admin')

@section('admin_content')
<div class="container-fluid p-0">
    <!-- Header Section -->
    <div class="row g-0 mb-4 px-4 pt-2">
        <div class="col-md-7">
            <span class="badge bg-primary text-white mb-2 px-3 py-2 rounded-pill fw-bold urban-badge shadow-sm animate__animated animate__fadeInDown">
                <i class="bi bi-building me-1"></i> BUILDING MANAGEMENT
            </span>
            <h2 class="fw-bold text-dark m-0 animate__animated animate__fadeInLeft">Mall Area Directory</h2>
            <p class="text-muted small mb-0 animate__animated animate__fadeInUp">Register and manage specific areas within the shopping mall (e.g., Food Court, Parking).</p>
        </div>
        <div class="col-md-5 text-md-end mt-3 mt-md-0 d-flex align-items-center justify-content-md-end">
            <a href="{{ route('admin.buildings.create') }}" class="btn btn-primary rounded-pill px-4 py-2 shadow-blue fw-bold animate__animated animate__fadeInRight">
                <i class="bi bi-plus-circle me-2"></i>REGISTER NEW AREA
            </a>
        </div>
    </div>

    <!-- Main Table Card -->
    <div class="px-4 pb-5">
        <div class="card border-0 shadow-premium rounded-5 overflow-hidden bg-white animate__animated animate__fadeIn">
            <div class="card-header bg-white border-0 p-4 pb-2">
                <h5 class="fw-bold m-0 d-flex align-items-center">
                    <i class="bi bi-list-nested text-primary me-2"></i>Building List
                    <span class="badge bg-light text-muted rounded-pill ms-3 small fw-normal">{{ $buildings->total() }} buildings</span>
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 custom-table">
                        <thead class="table-light-premium">
                            <tr>
                                <th class="ps-4">ID</th>
                                <th>AREA / SECTION NAME</th>
                                <th>FLOOR</th>
                                <th>DESCRIPTION</th>
                                <th>STATUS</th>
                                <th class="text-end pe-4">MANAGEMENT</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($buildings as $building)
                            <tr class="transition-all">
                                <td class="ps-4">
                                    <span class="badge bg-light text-primary border border-primary-subtle fw-bold rounded-3 py-1 px-2">#{{ $building->id }}</span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="building-avatar me-3">
                                            <i class="bi bi-building"></i>
                                        </div>
                                        <div class="fw-bold text-dark">{{ $building->name }}</div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border fw-bold">{{ $building->floor ?? 'N/A' }}</span>
                                </td>
                                <td>
                                    <small class="text-muted">{{ Str::limit($building->description, 50) }}</small>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @php
                                            $statusDot = $building->status === 'active' ? 'dot-success' : 'dot-secondary';
                                            $statusText = $building->status === 'active' ? 'ACTIVE' : 'INACTIVE';
                                        @endphp
                                        <span class="dot {{ $statusDot }} me-2"></span>
                                        <span class="small fw-bold text-muted urban-badge">{{ $statusText }}</span>
                                    </div>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="{{ route('admin.buildings.show', $building) }}" class="btn btn-action-square" title="View Details">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.buildings.edit', $building) }}" class="btn btn-action-square" title="Edit Building">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <form action="{{ route('admin.buildings.destroy', $building) }}" method="POST" onsubmit="return confirm('Delete this building?')" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-action-square text-danger" title="Remove Building">
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <p class="text-muted mt-3 fw-bold">No areas registered yet.</p>
                                    <a href="{{ route('admin.buildings.create') }}" class="btn btn-primary rounded-pill px-5 py-2 shadow-blue">
                                        <i class="bi bi-plus-lg me-1"></i>REGISTER FIRST AREA
                                    </a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            
            @if($buildings->hasPages())
            <div class="card-footer bg-white border-0 px-4 py-0 d-flex justify-content-center">
                {{ $buildings->links() }}
            </div>
            @endif
        </div>
    </div>
</div>

<style>
    .shadow-premium { box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.08); }
    .shadow-blue { box-shadow: 0 10px 15px -3px rgba(59, 130, 246, 0.4); }
    .urban-badge { letter-spacing: 1px; font-size: 0.65rem; }
    
    .custom-table thead.table-light-premium tr th {
        background-color: #f8fafc;
        border: none;
        padding: 18px 12px;
        color: #64748b;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.7rem;
        letter-spacing: 1px;
    }
    .custom-table tbody tr { border-bottom: 1px solid #f1f5f9; }
    .custom-table tbody tr:hover { background-color: #fcfdfe; }
    
    .building-avatar {
        width: 40px; height: 40px;
        background: #f1f5f9;
        color: #3b82f6;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.2rem;
    }

    .dot { width: 8px; height: 8px; border-radius: 50%; display: inline-block; }
    .dot-success { background: #10b981; box-shadow: 0 0 8px rgba(16, 185, 129, 0.6); }
    .dot-secondary { background: #94a3b8; }

    /* Action Buttons Redesign (Modern Square) */
    .btn-action-square {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #ffffff;
        border: 1.5px solid #edf2f7;
        border-radius: 12px;
        color: #64748b;
        font-size: 1.1rem;
        transition: all 0.25s ease;
        text-decoration: none;
    }
    .btn-action-square:hover {
        background: #f8fafc;
        border-color: #3b82f6;
        color: #3b82f6;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.1);
    }
    .btn-action-square.text-danger {
        color: #ef4444;
    }
    .btn-action-square.text-danger:hover {
        background: #fff5f5;
        border-color: #ef4444;
        color: #ef4444 !important;
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.1);
    }

    .transition-all { transition: all 0.2s ease; }
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
@endsection
