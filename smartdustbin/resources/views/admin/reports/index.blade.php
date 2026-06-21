@extends('layouts.admin')

@section('admin_content')
<div class="container-fluid p-0">
    <!-- Reports Hero Banner -->
    <div class="reports-hero mb-4 px-4 pt-4">
        <div class="d-flex justify-content-between align-items-center">
            <div class="animate__animated animate__fadeInLeft">
                <span class="badge bg-danger text-white mb-2 px-3 py-2 rounded-pill fw-bold urban-badge shadow-sm">
                    <i class="bi bi-shield-exclamation me-1"></i> INCIDENT LOGS
                </span>
                <h2 class="fw-bold text-dark m-0">Inbox Reports</h2>
                <p class="text-muted small mb-0">Maintenance requests and hardware failures submitted by operational staff.</p>
            </div>
            <div class="animate__animated animate__fadeInRight d-none d-md-block">
                <div class="glass-counter p-3 rounded-4 border bg-white shadow-sm d-flex align-items-center">
                    <div class="bg-danger-subtle text-danger rounded-circle p-2 me-3 fs-4">
                        <i class="bi bi-inbox-fill"></i>
                    </div>
                    <div>
                        <h4 class="fw-bold mb-0">{{ $activeReportsCount ?? 0 }}</h4>
                        <small class="text-muted fw-bold small">UNREAD MESSAGES</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="px-4 pb-5">
        @if($reports->count() > 0)
            <div class="card border-0 shadow-premium rounded-5 overflow-hidden bg-white animate__animated animate__fadeIn">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 custom-report-table">
                            <thead class="table-light-premium">
                                <tr>
                                    <th class="ps-4">INCIDENT DATE</th>
                                    <th>DEVICE STATUS</th>
                                    <th>ISSUE CATEGORY</th>
                                    <th>SUBMITTED BY</th>
                                    <th>VIEW STATUS</th>
                                    <th class="text-end pe-4">ACTIONS</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($reports as $report)
                                    <tr class="transition-all">
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center">
                                                <div class="date-icon me-3">
                                                    <span class="d-block fw-bold text-primary">{{ $report->created_at->format('d') }}</span>
                                                    <small class="text-muted uppercase fw-bold" style="font-size: 0.6rem;">{{ $report->created_at->format('M') }}</small>
                                                </div>
                                                <div>
                                                    <div class="fw-bold text-dark small">{{ $report->created_at->format('Y') }}</div>
                                                    <small class="text-muted" style="font-size: 0.65rem;"><i class="bi bi-clock me-1"></i>{{ $report->created_at->format('H:i') }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="fw-bold text-primary mb-0">{{ $report->device->name ?? 'System Unit' }}</div>
                                            <small class="text-muted d-block" style="font-size: 0.75rem;"><i class="bi bi-geo-alt me-1"></i>{{ $report->device->location ?? 'Global' }}</small>
                                        </td>
                                        <td>
                                            @php
                                                $categoryClass = match($report->problem_category) {
                                                    'Sensor' => 'bg-info-subtle text-info',
                                                    'Battery' => 'bg-warning-subtle text-warning-emphasis',
                                                    'Physical' => 'bg-danger-subtle text-danger',
                                                    default => 'bg-secondary-subtle text-secondary',
                                                };
                                                $icon = match($report->problem_category) {
                                                    'Sensor' => 'bi-wifi',
                                                    'Battery' => 'bi-battery-half',
                                                    'Physical' => 'bi-tools',
                                                    default => 'bi-gear',
                                                };
                                            @endphp
                                            <span class="badge {{ $categoryClass }} rounded-pill border-0 px-3 py-2 urban-badge">
                                                <i class="bi {{ $icon }} me-1"></i> {{ strtoupper($report->problem_category) }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="staff-avatar me-2">
                                                    {{ substr($report->reporter->name ?? 'U', 0, 1) }}
                                                </div>
                                                <div>
                                                    <div class="fw-bold text-dark small">{{ $report->reporter->name ?? 'Unknown' }}</div>
                                                    <small class="text-muted" style="font-size: 0.65rem;">Staff Operator</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            @if(!$report->is_viewed)
                                                <span class="badge bg-danger text-white rounded-pill px-3 py-1 urban-badge shadow-sm animate__animated animate__pulse animate__infinite">
                                                    NEW REPORT
                                                </span>
                                            @else
                                                <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1 urban-badge">
                                                    <i class="bi bi-check-all me-1"></i> SEEN
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-end pe-4">
                                            <button class="btn btn-action-pill" data-bs-toggle="modal" data-bs-target="#viewReport{{ $report->id }}">
                                                DETAILS <i class="bi bi-chevron-right ms-1"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            @if($reports->hasPages())
                <div class="mt-4 px-2 d-flex justify-content-center">
                    {{ $reports->links('vendor.pagination.premium-admin') }}
                </div>
            @endif
        @else
            <div class="text-center py-5 animate__animated animate__fadeInUp">
                <div class="empty-state-icon bg-light rounded-circle d-inline-flex p-5 mb-4 border border-white shadow-sm">
                    <i class="bi bi-envelope-open-fill text-muted display-3 mt-1"></i>
                </div>
                <h4 class="fw-bold text-dark">Clear Skies!</h4>
                <p class="text-muted">No maintenance incidents or reports require your attention right now.</p>
                <div class="mt-4">
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-primary rounded-pill px-5 shadow-blue fw-bold">Return to Dashboard</a>
                </div>
            </div>
        @endif
    </div>

    <!-- Modals Section (Outside of overflowing containers) -->
    @foreach($reports as $report)
        <div class="modal fade" id="viewReport{{ $report->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg animate__animated animate__zoomIn">
                <div class="modal-content border-0 shadow-premium rounded-5 overflow-hidden">
                    <div class="modal-header border-0 bg-gradient-report p-4 text-white">
                        <h5 class="modal-title fw-bold">
                            <i class="bi bi-file-earmark-text me-2"></i>Report Analysis #{{ $report->id }}
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="row g-4">
                            <div class="col-md-5">
                                <label class="small fw-bold text-muted mb-3 uppercase tracking-wider">VISUAL EVIDENCE</label>
                                @if($report->evidence_image_path)
                                    <div class="evidence-wrapper rounded-4 overflow-hidden border shadow-sm">
                                        <img src="{{ asset('storage/' . $report->evidence_image_path) }}" class="img-fluid" alt="Evidence">
                                    </div>
                                @else
                                    <div class="bg-light rounded-4 d-flex flex-column align-items-center justify-content-center border-dashed" style="height: 250px;">
                                        <i class="bi bi-camera-video-off text-muted display-4 mb-2"></i>
                                        <p class="text-muted small">No visual data provided</p>
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-7">
                                <div class="info-group mb-4">
                                    <label class="small fw-bold text-muted mb-2 d-block uppercase tracking-wider">DEVICE SOURCE</label>
                                    <div class="p-3 bg-light rounded-4 border d-flex align-items-center">
                                        <div class="bg-primary text-white rounded-3 p-2 me-3">
                                            <i class="bi bi-cpu fs-5"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold mb-0 text-dark">{{ $report->device->name ?? 'Hardware Unit' }}</h6>
                                            <small class="text-muted"><i class="bi bi-geo-alt me-1"></i>{{ $report->device->location ?? 'N/A' }}</small>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mb-4">
                                    <div class="col-6">
                                        <label class="small fw-bold text-muted mb-2 d-block uppercase tracking-wider">SEVERITY</label>
                                        @php
                                            $categoryClass = match($report->problem_category) {
                                                'Sensor' => 'bg-info-subtle text-info',
                                                'Battery' => 'bg-warning-subtle text-warning-emphasis',
                                                'Physical' => 'bg-danger-subtle text-danger',
                                                default => 'bg-secondary-subtle text-secondary',
                                            };
                                        @endphp
                                        <span class="badge {{ $categoryClass }} rounded-pill px-3 py-2 w-100 urban-badge">
                                            {{ strtoupper($report->problem_category) }}
                                        </span>
                                    </div>
                                    <div class="col-6">
                                        <label class="small fw-bold text-muted mb-2 d-block uppercase tracking-wider">REPORTER</label>
                                        <div class="d-flex align-items-center">
                                            <div class="staff-avatar me-2" style="width: 32px; height: 32px; font-size: 0.8rem;">{{ substr($report->reporter->name ?? 'U', 0, 1) }}</div>
                                            <span class="fw-bold text-dark small">{{ $report->reporter->name ?? 'System' }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="small fw-bold text-muted mb-2 d-block uppercase tracking-wider">INCIDENT DESCRIPTION</label>
                                    <div class="description-box p-3 rounded-4 bg-white border">
                                        <p class="mb-0 text-dark small" style="line-height: 1.6;">{{ $report->description }}</p>
                                    </div>
                                </div>

                                <div class="small text-muted text-end">
                                    <i class="bi bi-clock-fill me-1"></i> Logged at {{ $report->created_at->format('M d, Y H:i') }}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-4 pt-0">
                        <button type="button" class="btn btn-light rounded-pill px-4 fw-bold text-muted" data-bs-dismiss="modal">CLOSE</button>
                        <form action="{{ route('admin.tasks.create') }}" method="GET" class="d-inline">
                            <input type="hidden" name="device_id" value="{{ $report->device_id }}">
                            <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-blue">
                                DISPATCH TECHNICIAN <i class="bi bi-lightning-auto ms-1"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<style>
    /* Premium UI Tokens */
    .shadow-premium { box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.08); }
    .shadow-blue { box-shadow: 0 10px 15px -3px rgba(59, 130, 246, 0.4); }
    .urban-badge { letter-spacing: 1.2px; font-size: 0.65rem; font-weight: 800; }
    
    /* Hero/Header Styling */
    .reports-hero { border-bottom: 1px solid #f1f5f9; background: #fff; padding-bottom: 25px; }

    .glass-counter {
        min-width: 180px;
        border: 1px solid #f1f5f9 !important;
        transition: transform 0.3s ease;
    }
    .glass-counter:hover { transform: translateY(-3px); }

    /* Table Customization */
    .custom-report-table thead.table-light-premium tr th {
        background-color: #f8fafc;
        border: none;
        padding: 18px 12px;
        color: #64748b;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.7rem;
        letter-spacing: 1px;
    }
    .custom-report-table tbody tr { border-bottom: 1px solid #f1f5f9; }
    .custom-report-table tbody tr:hover { background-color: #fcfdfe; }

    /* Icons and Avatars */
    .date-icon {
        width: 42px; height: 42px;
        background: #f1f5f9;
        border-radius: 12px;
        display: flex; flex-direction: column; align-items: center; justify-content: center;
        line-height: 1; border: 1px solid #e2e8f0;
    }

    .staff-avatar {
        width: 36px; height: 36px;
        background: linear-gradient(135deg, #3b82f6, #1e40af);
        color: white; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-weight: 800; font-size: 1rem;
    }

    /* Action Buttons */
    .btn-action-pill {
        background: #f8fafc;
        color: #475569;
        border: 1px solid #e2e8f0;
        border-radius: 50px;
        padding: 7px 18px;
        font-size: 0.75rem;
        font-weight: 800;
        transition: all 0.25s ease;
    }
    .btn-action-pill:hover { background: #3b82f6; color: #fff; border-color: #3b82f6; box-shadow: 0 4px 10px rgba(59, 130, 246, 0.3); }

    /* Modal Decor */
    .bg-gradient-report { background: linear-gradient(135deg, #ef4444 0%, #991b1b 100%); }
    .evidence-wrapper img { transition: transform 0.5s ease; width: 100%; }
    .evidence-wrapper:hover img { transform: scale(1.05); }
    .description-box { min-height: 100px; border: 1px dashed #e2e8f0; }

    .empty-state-icon { transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
    .empty-state-icon:hover { transform: scale(1.1) rotate(5deg); }

    .transition-all { transition: all 0.25s ease; }
</style>

<!-- Add Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
@endsection
