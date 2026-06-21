@extends('layouts.admin')

@section('admin_content')
<div class="container py-4">
    <!-- Back Button & Page Title -->
    <div class="mb-4 d-flex align-items-center justify-content-between">
        <div>
            <a href="{{ route('admin.users.index') }}" class="text-decoration-none text-muted small fw-bold">
                <i class="bi bi-arrow-left me-1"></i> BACK TO DIRECTORY
            </a>
            <h2 class="fw-bold text-dark mt-2">Member Profile</h2>
            <p class="text-muted small mb-0">Detailed information and performance metrics for system staff.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-primary rounded-pill px-4">
                <i class="bi bi-pencil-square me-2"></i>Edit Profile
            </a>
        </div>
    </div>

    <div class="row g-4">
        <!-- Sidebar Info -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-premium rounded-5 p-4 text-center bg-white mb-4">
                <div class="mb-3">
                    <div class="bg-primary-gradient text-white rounded-circle d-flex align-items-center justify-content-center mx-auto shadow-lg" style="width: 100px; height: 100px; font-size: 2.5rem; font-weight: bold;">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                </div>
                <h4 class="fw-bold mb-1 text-dark">{{ $user->name }}</h4>
                <span class="badge bg-info-subtle text-info rounded-pill px-3 py-2 mb-3 urban-badge">
                    <i class="bi bi-person-gear me-1"></i> {{ strtoupper($user->role) }}
                </span>
                <hr class="my-3 opacity-25">
                <div class="text-start">
                    <div class="d-flex align-items-center mb-3">
                        <div class="icon-box-sm bg-light text-primary me-3">
                            <i class="bi bi-calendar-check"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Member Since</small>
                            <span class="fw-bold small">{{ $user->created_at->format('d M Y') }}</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <div class="icon-box-sm bg-light text-success me-3">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Account Status</small>
                            <span class="badge bg-success-subtle text-success rounded-pill px-2 py-1">Active</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Performance Card -->
            <div class="card border-0 shadow-premium rounded-5 p-4 bg-dark text-white">
                <h6 class="fw-bold mb-4 opacity-75 uppercase tracking-wider">Performance Metrics</h6>
                <div class="row text-center g-3">
                    <div class="col-6">
                        <div class="p-3 rounded-4 bg-white bg-opacity-10">
                            <h3 class="fw-bold mb-0">{{ $user->assignedTasks()->where('status', 'completed')->count() }}</h3>
                            <small class="opacity-50 extra-small uppercase">Completed</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded-4 bg-white bg-opacity-10">
                            <h3 class="fw-bold mb-0">{{ $user->assignedTasks()->where('status', 'pending')->count() }}</h3>
                            <small class="opacity-50 extra-small uppercase">Pending</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-premium rounded-5 p-4 bg-white mb-4">
                <h5 class="fw-bold mb-4 text-dark border-bottom pb-2">Contact Information</h5>
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center">
                            <div class="icon-box bg-light text-secondary me-3">
                                <i class="bi bi-envelope-at"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">Email Address</small>
                                <span class="fw-bold">{{ $user->email }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center">
                            <div class="icon-box bg-light text-secondary me-3">
                                <i class="bi bi-telephone"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">Phone Number</small>
                                <span class="fw-bold">{{ $user->phone_number ?? 'Not Available' }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center">
                            <div class="icon-box bg-light text-info me-3">
                                <i class="bi bi-telegram"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">Telegram Chat ID</small>
                                <span class="fw-bold">{{ $user->telegram_chat_id ?? 'Not Linked' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Processing Tasks -->
            <div class="card border-0 shadow-premium rounded-5 overflow-hidden bg-white">
                <div class="card-header bg-white border-0 p-4 pb-0 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold m-0">Recent Assigned Tasks</h5>
                    <span class="badge bg-light text-muted fw-normal rounded-pill px-3">Latest 5 tasks</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 small fw-bold text-muted">TASK</th>
                                    <th class="small fw-bold text-muted text-center">STATUS</th>
                                    <th class="pe-4 small fw-bold text-muted text-end">DATE</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($tasks as $task)
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold text-dark small">{{ $task->title }}</div>
                                        <div class="text-muted extra-small"><i class="bi bi-geo-alt me-1"></i>{{ $task->location }}</div>
                                    </td>
                                    <td class="text-center">
                                        @php
                                            $statusColors = [
                                                'completed' => 'bg-success',
                                                'pending' => 'bg-warning',
                                                'in_progress' => 'bg-info',
                                                'cancelled' => 'bg-danger'
                                            ];
                                            $color = $statusColors[$task->status] ?? 'bg-secondary';
                                        @endphp
                                        <span class="badge {{ $color }} rounded-pill" style="font-size: 0.6rem;">{{ strtoupper($task->status) }}</span>
                                    </td>
                                    <td class="pe-4 text-end">
                                        <span class="text-muted small">{{ $task->created_at->diffForHumans() }}</span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted small">No tasks assigned to this user.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .shadow-premium { box-shadow: 0 15px 35px -5px rgba(0, 0, 0, 0.05); }
    .bg-primary-gradient { background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%); }
    .urban-badge { letter-spacing: 0.5px; font-size: 0.7rem; }
    .extra-small { font-size: 0.65rem; }
    
    .icon-box-sm {
        width: 32px; height: 32px;
        border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1rem;
    }
    
    .icon-box {
        width: 42px; height: 42px;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.2rem;
    }
    
    .bg-info-subtle { background-color: rgba(6, 182, 212, 0.1) !important; }
    .bg-success-subtle { background-color: rgba(34, 197, 94, 0.1) !important; }
    
    .uppercase { text-transform: uppercase; }
    .tracking-wider { letter-spacing: 0.1em; }
</style>
@endsection
