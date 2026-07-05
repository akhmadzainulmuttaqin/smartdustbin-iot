@extends('layouts.admin')

@section('admin_content')
<div class="container-fluid p-0">
    <!-- Header Section -->
    <div class="row g-0 mb-4 px-4 pt-2">
        <div class="col-md-7">
            <span class="badge bg-primary text-white mb-2 px-3 py-2 rounded-pill fw-bold urban-badge shadow-sm animate__animated animate__fadeInDown">
                <i class="bi bi-people-fill me-1"></i> ACCESS CONTROL
            </span>
            <h2 class="fw-bold text-dark m-0 animate__animated animate__fadeInLeft">User Management</h2>
            <p class="text-muted small mb-0 animate__animated animate__fadeInUp">Manage system access, roles, and contact information for all users.</p>
        </div>
        <div class="col-md-5 text-md-end mt-3 mt-md-0 d-flex align-items-center justify-content-md-end">
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary rounded-pill px-4 py-2 shadow-blue fw-bold animate__animated animate__fadeInRight">
                <i class="bi bi-person-plus-fill me-2"></i>ADD NEW USER
            </a>
        </div>
    </div>

    <!-- Quick Insights -->
    <div class="row g-4 mb-5 px-4">
        <div class="col-md-3">
            <div class="stats-glass bg-primary-gradient animate__animated animate__fadeInUp">
                <div class="d-flex align-items-center">
                    <div class="glass-icon-circle me-3">
                        <i class="bi bi-people"></i>
                    </div>
                    <div>
                        <p class="text-white-50 small fw-bold mb-1 uppercase tracking-wider">TOTAL USERS</p>
                        <h4 class="fw-bold text-white mb-0">{{ $users->total() }} Members</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-glass bg-dark-glass animate__animated animate__fadeInUp" style="animation-delay: 0.1s;">
                <div class="d-flex align-items-center">
                    <div class="glass-icon-circle bg-danger-subtle text-danger me-3">
                        <i class="bi bi-shield-lock"></i>
                    </div>
                    <div>
                        <p class="text-muted small fw-bold mb-1 uppercase tracking-wider">ADMINISTRATORS</p>
                        <h4 class="fw-bold text-dark mb-0">{{ \App\Models\User::where('role', 'admin')->count() }} Active</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Table Card -->
    <div class="px-4 pb-5">
        <div class="card border-0 shadow-premium rounded-5 overflow-hidden bg-white animate__animated animate__fadeIn">
            <div class="card-header bg-white border-0 p-4 pb-2">
                <h5 class="fw-bold m-0 d-flex align-items-center">
                    <i class="bi bi-person-badge text-primary me-2"></i>Member Directory
                    <span class="badge bg-light text-muted rounded-pill ms-3 small fw-normal">{{ $users->total() }} records</span>
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 custom-user-table">
                        <thead class="table-light-premium">
                            <tr>
                                <th class="ps-4">NO</th>
                                <th>USER IDENTITY</th>
                                <th>ACCESS LEVEL</th>
                                <th>CONTACT INTEL</th>
                                <th class="text-end pe-4">MANAGEMENT</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $user)
                            <tr class="transition-all">
                                <td class="ps-4">
                                    <span class="text-muted fw-bold small">#{{ $users->firstItem() ? $users->firstItem() + $loop->index : $loop->iteration }}</span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="user-avatar me-3 bg-primary-gradient text-white">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark">{{ $user->name }}</div>
                                            <div class="text-muted small d-flex align-items-center">
                                                <i class="bi bi-envelope-at me-1" style="font-size: 0.7rem;"></i>{{ $user->email }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @php
                                        $roleClass = $user->role === 'admin' ? 'bg-danger-subtle text-danger' : 'bg-info-subtle text-info';
                                        $roleIcon = $user->role === 'admin' ? 'bi-shield-shaded' : 'bi-person-gear';
                                    @endphp
                                    <span class="badge {{ $roleClass }} rounded-pill border-0 px-3 py-2 urban-badge uppercase">
                                        <i class="bi {{ $roleIcon }} me-1"></i> {{ $user->role }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <div class="text-dark fw-bold small d-flex align-items-center">
                                            <i class="bi bi-phone me-1 text-primary"></i> {{ $user->phone_number ?? 'NOT SET' }}
                                        </div>
                                        <small class="text-muted" style="font-size: 0.6rem;">PRIMARY PHONE</small>
                                    </div>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="{{ route('admin.users.show', $user) }}" class="btn btn-action-square" title="View Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-action-square" title="Configure Account">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Revoke access and delete this user?')" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-action-square text-danger" title="Purge Account">
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <i class="bi bi-people display-1 text-light opacity-50"></i>
                                    <p class="text-muted mt-3 fw-bold">No registered users in the system.</p>
                                    <a href="{{ route('admin.users.create') }}" class="btn btn-primary rounded-pill px-5 py-2 shadow-blue">
                                        <i class="bi bi-person-plus me-1"></i>ADD SYSTEM MEMBER
                                    </a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            
            @if($users->hasPages())
            <div class="card-footer bg-white border-0 px-4 py-0 d-flex justify-content-center">
                {{ $users->links('vendor.pagination.premium-admin') }}
            </div>
            @endif
        </div>
    </div>
</div>

<style>
    /* Premium UI Components */
    .shadow-premium { box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.08); }
    .shadow-blue { box-shadow: 0 10px 15px -3px rgba(59, 130, 246, 0.4); }
    .urban-badge { letter-spacing: 1px; font-size: 0.65rem; }
    
    /* Stats Glass */
    .stats-glass {
        padding: 20px 25px;
        border-radius: 24px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        transition: transform 0.3s ease;
    }
    .stats-glass:hover { transform: translateY(-5px); }
    .bg-primary-gradient { background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%); }
    .bg-dark-glass { background: #fff; border: 1px solid #f1f5f9; }
    
    .glass-icon-circle {
        width: 45px; height: 45px;
        background: rgba(255, 255, 255, 0.15);
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        color: white; font-size: 1.4rem;
    }

    /* Table Customization */
    .custom-user-table thead.table-light-premium tr th {
        background-color: #f8fafc;
        border: none;
        padding: 18px 12px;
        color: #64748b;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.7rem;
        letter-spacing: 1px;
    }
    .custom-user-table tbody tr { border-bottom: 1px solid #f1f5f9; }
    .custom-user-table tbody tr:hover { background-color: #fcfdfe; }
    
    .user-avatar {
        width: 40px; height: 40px;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.1rem;
        font-weight: 800;
        box-shadow: 0 4px 10px rgba(59, 130, 246, 0.2);
    }

    /* Badges */
    .bg-danger-subtle { background-color: rgba(239, 68, 68, 0.1) !important; }
    .bg-info-subtle { background-color: rgba(6, 182, 212, 0.1) !important; }

    /* Action Buttons Redesign (Modern Square) */
    .btn-action-square {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #ffffff;
        border: 1.5px solid #edf2f7;
        border-radius: 12px;
        color: #64748b;
        font-size: 1.15rem;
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
    .uppercase { text-transform: uppercase; }
    .tracking-wider { letter-spacing: 0.05em; }
</style>

<!-- Add Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
@endsection