@extends('layouts.admin')

@section('admin_content')
<div class="container-fluid p-0">
    <!-- Header Section -->
    <div class="row g-0 mb-4 px-4 pt-2">
        <div class="col-md-7">
            <span class="badge bg-warning text-dark mb-2 px-3 py-2 rounded-pill fw-bold urban-badge shadow-sm animate__animated animate__fadeInDown">
                <i class="bi bi-clipboard-check-fill me-1"></i> OPERATIONS FLEET
            </span>
            <h2 class="fw-bold text-dark m-0 animate__animated animate__fadeInLeft">Task Management</h2>
            <p class="text-muted small mb-0 animate__animated animate__fadeInUp">Manage and monitor all maintenance assignments and clearing schedules.</p>
        </div>
        <div class="col-md-5 text-md-end mt-3 mt-md-0 d-flex align-items-center justify-content-md-end">
            <a href="{{ route('admin.tasks.create') }}" class="btn btn-primary rounded-pill px-4 py-2 shadow-blue fw-bold animate__animated animate__fadeInRight">
                <i class="bi bi-plus-lg me-2"></i>ASSIGN NEW TASK
            </a>
        </div>
    </div>

    <!-- Quick Insights -->
    <div class="row g-4 mb-5 px-4">
        <div class="col-md-3">
            <div class="stats-glass bg-warning-gradient animate__animated animate__fadeInUp">
                <div class="d-flex align-items-center">
                    <div class="glass-icon-circle me-3">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <div>
                        <p class="text-white-50 small fw-bold mb-1 uppercase tracking-wider">PENDING</p>
                        <h4 class="fw-bold text-white mb-0">{{ $tasks->where('status', 'pending')->count() }} Actions</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-glass bg-info-gradient animate__animated animate__fadeInUp" style="animation-delay: 0.1s;">
                <div class="d-flex align-items-center">
                    <div class="glass-icon-circle me-3">
                        <i class="bi bi-gear-wide-connected"></i>
                    </div>
                    <div>
                        <p class="text-white-50 small fw-bold mb-1 uppercase tracking-wider">IN PROGRESS</p>
                        <h4 class="fw-bold text-white mb-0">{{ $tasks->where('status', 'in-progress')->count() }} Active</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-glass bg-success-gradient animate__animated animate__fadeInUp" style="animation-delay: 0.2s;">
                <div class="d-flex align-items-center">
                    <div class="glass-icon-circle me-3">
                        <i class="bi bi-check2-all"></i>
                    </div>
                    <div>
                        <p class="text-white-50 small fw-bold mb-1 uppercase tracking-wider">COMPLETED</p>
                        <h4 class="fw-bold text-white mb-0">{{ $tasks->where('status', 'completed')->count() }} Jobs</h4>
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
                    <i class="bi bi-kanban text-primary me-2"></i>Active Assignemnts
                    <span class="badge bg-light text-muted rounded-pill ms-3 small fw-normal">{{ $tasks->total() }} total</span>
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 custom-task-table">
                        <thead class="table-light-premium">
                            <tr>
                                <th class="ps-4">TASK ID</th>
                                <th>ASSIGNMENT INFO</th>
                                <th>DEVICE</th>
                                <th>ASSIGNED TO</th>
                                <th>SCHEDULED</th>
                                <th>STATUS</th>
                                <th>PROOF</th>
                                <th class="text-end pe-4">ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tasks as $task)
                            <tr class="transition-all">
                                <td class="ps-4">
                                    <span class="badge bg-light text-primary border border-primary-subtle fw-bold rounded-3 py-1 px-2">#{{ $tasks->total() - (($tasks->currentPage() - 1) * $tasks->perPage() + $loop->index) }}</span>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $task->title }}</div>
                                    @if($task->location)
                                        <div class="text-primary small mb-1" style="font-size: 0.7rem;"><i class="bi bi-geo-alt-fill me-1"></i>{{ $task->location }}</div>
                                    @endif
                                    <small class="text-muted small">Ref: <span class="text-uppercase">{{ substr(md5($task->id), 0, 5) }}</span></small>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="device-icon-mini me-2 text-primary">
                                            <i class="bi bi-cpu"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark small">{{ $task->device->name ?? 'N/A' }}</div>
                                            <div class="d-flex align-items-center gap-1.5 flex-wrap">
                                                <small class="text-muted" style="font-size: 0.65rem;">{{ $task->device->location ?? 'Global' }}</small>
                                                @if($task->device && $task->device->floor)
                                                    <span class="badge bg-light text-secondary border px-1.5 py-0.25 rounded-pill" style="font-size: 0.55rem; font-weight: 600;">{{ $task->device->floor }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="staff-avatar-mini me-2 bg-gradient-staff text-white shadow-sm">
                                            {{ strtoupper(substr($task->assignee->name ?? 'U', 0, 1)) }}
                                        </div>
                                        <span class="fw-bold text-dark small">{{ $task->assignee->name ?? 'Unassigned' }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <small class="text-dark fw-bold" style="font-size: 0.75rem;">
                                            <i class="bi bi-calendar3 me-1 text-primary"></i>
                                            {{ $task->scheduled_at ? $task->scheduled_at->format('d M Y') : 'N/A' }}
                                        </small>
                                        <small class="text-muted" style="font-size: 0.65rem;"><i class="bi bi-clock me-1"></i>{{ $task->scheduled_at ? $task->scheduled_at->format('H:i') : 'No Time' }}</small>
                                    </div>
                                </td>
                                <td>
                                    @php
                                        $statusClass = match($task->status) {
                                            'completed' => 'bg-success text-white',
                                            'pending' => 'bg-warning text-dark',
                                            'in-progress' => 'bg-info text-white',
                                            default => 'bg-secondary text-white'
                                        };
                                        $pulsatingClass = ($task->status === 'pending' || $task->status === 'in-progress') ? 'animate__animated animate__pulse animate__infinite' : '';
                                    @endphp
                                    <span class="badge {{ $statusClass }} rounded-pill px-3 py-1 urban-badge shadow-sm {{ $pulsatingClass }}">
                                        {{ strtoupper(str_replace('-', ' ', $task->status)) }}
                                    </span>
                                </td>
                                <td>
                                    @if($task->proof_image)
                                        <button class="btn btn-sm btn-outline-success rounded-pill px-3 fw-bold urban-badge" data-bs-toggle="modal" data-bs-target="#proofModal{{ $task->id }}">
                                            <i class="bi bi-camera me-1"></i> VIEW
                                        </button>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="{{ route('admin.tasks.show', $task) }}" class="btn btn-action-square" title="View Progress">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.tasks.edit', $task) }}" class="btn btn-action-square" title="Modify Task">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <form action="{{ route('admin.tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('Abort and delete this maintenance assignment?')" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-action-square text-danger" title="Delete Task">
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="bi bi-clipboard-x display-1 text-light opacity-50"></i>
                                    <p class="text-muted mt-3 fw-bold">No tasks found in the network system.</p>
                                    <a href="{{ route('admin.tasks.create') }}" class="btn btn-primary rounded-pill px-5 py-2 shadow-blue">
                                        <i class="bi bi-plus-lg me-1"></i>ASSIGN FIRST TASK
                                    </a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            
            @if($tasks->hasPages())
            <div class="card-footer bg-white border-0 px-4 py-0 d-flex justify-content-center">
                {{ $tasks->links('vendor.pagination.premium-admin') }}
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Modals Section (Outside of overflowing containers) -->
@foreach($tasks as $task)
    @if($task->proof_image)
        <!-- Proof Analysis Modal -->
        <div class="modal fade" id="proofModal{{ $task->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content border-0 shadow-premium rounded-5 overflow-hidden animate__animated animate__zoomIn animate__faster">
                    <div class="modal-header border-0 bg-success-gradient p-4 text-white">
                        <div class="d-flex align-items-center">
                            <div class="bg-white bg-opacity-20 rounded-circle p-2 me-3">
                                <i class="bi bi-check-circle-fill fs-4"></i>
                            </div>
                            <div>
                                <h5 class="modal-title fw-bold">Job Verification #{{ $tasks->total() - (($tasks->currentPage() - 1) * $tasks->perPage() + $loop->index) }}</h5>
                                <small class="text-white-50 text-uppercase fw-bold urban-badge">{{ $task->status }} assignment</small>
                            </div>
                        </div>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="row g-4">
                            <div class="col-md-7">
                                <label class="small fw-bold text-muted mb-3 uppercase tracking-wider">VISUAL PROOF</label>
                                <div class="proof-wrapper rounded-4 overflow-hidden border shadow-sm" style="cursor: zoom-in;" data-bs-toggle="modal" data-bs-target="#fullscreenProofModal{{ $task->id }}">
                                    <img src="{{ asset('storage/' . $task->proof_image) }}" class="img-fluid" alt="Job Proof">
                                    <div class="proof-overlay">
                                        <span class="badge bg-white text-dark rounded-pill px-3 py-2 fw-bold urban-badge">CLICK TO EXPAND</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="job-info-card p-4 rounded-5 bg-light border-0 h-100">
                                    <div class="mb-4">
                                        <label class="small fw-bold text-muted mb-1 d-block uppercase tracking-wider">TITLE</label>
                                        <h6 class="fw-bold text-dark mb-0">{{ $task->title }}</h6>
                                        @if($task->location)
                                            <small class="text-primary fw-bold"><i class="bi bi-geo-alt-fill me-1"></i>{{ $task->location }}</small>
                                        @endif
                                    </div>

                                    <div class="mb-4">
                                        <label class="small fw-bold text-muted mb-1 d-block uppercase tracking-wider">DEVICE SOURCE</label>
                                        <div class="d-flex align-items-center p-2 bg-white rounded-3 shadow-sm border">
                                            <i class="bi bi-cpu text-primary me-2"></i>
                                            <span class="fw-bold text-dark small">{{ $task->device->name ?? 'Hardware' }}</span>
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <label class="small fw-bold text-muted mb-1 d-block uppercase tracking-wider">OPERATOR</label>
                                        <div class="d-flex align-items-center">
                                            <div class="staff-avatar-mini me-2 bg-gradient-staff text-white shadow-sm" style="width: 25px; height: 25px; font-size: 0.6rem;">
                                                {{ strtoupper(substr($task->assignee->name ?? 'U', 0, 1)) }}
                                            </div>
                                            <span class="fw-bold text-dark small">{{ $task->assignee->name ?? 'System' }}</span>
                                        </div>
                                    </div>

                                    <div class="mt-auto">
                                        <div class="p-3 rounded-4 bg-success bg-opacity-10 border border-success border-opacity-20">
                                            <p class="small text-success fw-bold mb-0">
                                                <i class="bi bi-clock-fill me-1"></i> Job Closed: {{ $task->updated_at->format('M d, H:i') }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Fullscreen Proof Viewer -->
        <div class="modal fade" id="fullscreenProofModal{{ $task->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-fullscreen">
                <div class="modal-content bg-dark border-0">
                    <div class="modal-header border-0 p-4">
                        <h5 class="modal-title text-white fw-bold"><i class="bi bi-zoom-in me-2"></i>Full Proof View</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body d-flex align-items-center justify-content-center p-0">
                        <img src="{{ asset('storage/' . $task->proof_image) }}" class="img-fluid rounded-4 shadow-lg animate__animated animate__zoomIn" style="max-height: 90vh;">
                    </div>
                </div>
            </div>
        </div>
    @endif
@endforeach

<style>
    /* Premium UI Tokens */
    .shadow-premium { box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.08); }
    .shadow-blue { box-shadow: 0 10px 15px -3px rgba(59, 130, 246, 0.4); }
    .urban-badge { letter-spacing: 1.2px; font-size: 0.65rem; font-weight: 800; }
    
    /* Stats Glass */
    .stats-glass {
        padding: 20px 25px;
        border-radius: 24px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        transition: transform 0.3s ease;
    }
    .stats-glass:hover { transform: translateY(-5px); }
    .bg-primary-gradient { background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%); }
    .bg-success-gradient { background: linear-gradient(135deg, #10b981 0%, #064e3b 100%); }
    .bg-info-gradient { background: linear-gradient(135deg, #0ea5e9 0%, #0369a1 100%); }
    .bg-warning-gradient { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); }
    
    .glass-icon-circle {
        width: 45px; height: 45px;
        background: rgba(255, 255, 255, 0.15);
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        color: white; font-size: 1.4rem;
    }

    /* Table Customization */
    .custom-task-table thead.table-light-premium tr th {
        background-color: #f8fafc;
        border: none;
        padding: 18px 12px;
        color: #64748b;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.7rem;
        letter-spacing: 1px;
    }
    .custom-task-table tbody tr { border-bottom: 1px solid #f1f5f9; }
    .custom-task-table tbody tr:hover { background-color: #fcfdfe; }

    /* Icons and Avatars */
    .device-icon-mini {
        width: 32px; height: 32px;
        background: #f1f5f9;
        border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1rem;
    }

    .staff-avatar-mini {
        width: 30px; height: 30px;
        border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        font-weight: 800; font-size: 0.75rem;
    }
    .bg-gradient-staff { background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%); }

    /* Action Buttons Redesign (Modern Square) */
    .btn-action-square {
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #ffffff;
        border: 1.5px solid #edf2f7;
        border-radius: 10px;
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

    /* Modal Decor */
    .proof-wrapper { position: relative; }
    .proof-overlay {
        position: absolute; inset: 0;
        background: rgba(0,0,0,0.3);
        display: flex; align-items: center; justify-content: center;
        opacity: 0; transition: opacity 0.3s ease;
    }
    .proof-wrapper:hover .proof-overlay { opacity: 1; }

    .transition-all { transition: all 0.25s ease; }
    .uppercase { text-transform: uppercase; }
    .tracking-wider { letter-spacing: 0.05em; }
</style>

<!-- Add Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
@endsection