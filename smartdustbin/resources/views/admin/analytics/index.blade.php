@extends('layouts.admin')

@section('admin_content')
<div class="p-0">
    <!-- Premium Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-5 animate__animated animate__fadeIn">
        <div>
            <span class="badge bg-primary-subtle text-primary mb-2 px-3 py-2 rounded-pill fw-bold urban-badge shadow-sm">
                <i class="bi bi-graph-up-arrow me-1"></i> INTELLIGENCE SUITE
            </span>
            <h2 class="fw-bold text-dark m-0">Waste Analytics</h2>
            <p class="text-muted small mb-0">Deep-dive into filling patterns and operational efficiency across all sectors.</p>
        </div>
        <div class="text-end">
            <button class="btn btn-primary rounded-pill px-4 py-2 fw-bold shadow-blue animate__animated animate__fadeInRight transition-all" data-bs-toggle="modal" data-bs-target="#exportModal">
                <i class="bi bi-file-earmark-pdf me-2"></i>Export
            </button>
        </div>
    </div>

    <!-- Analytics Overview Stats -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="stats-glass bg-primary-gradient animate__animated animate__fadeInUp">
                <div class="d-flex align-items-center">
                    <div class="glass-icon-circle me-3">
                        <i class="bi bi-trash3"></i>
                    </div>
                    <div>
                        <p class="text-white-50 small fw-bold mb-1 uppercase tracking-wider">TOTAL HARDWARE</p>
                        <h4 class="fw-bold text-white mb-0">{{ $totalDevices }} Units</h4>
                    </div>
                </div>
                <div class="overlay-icon"><i class="bi bi-trash3"></i></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-glass bg-success-gradient animate__animated animate__fadeInUp" style="animation-delay: 0.1s;">
                <div class="d-flex align-items-center">
                    <div class="glass-icon-circle me-3">
                        <i class="bi bi-broadcast"></i>
                    </div>
                    <div>
                        <p class="text-white-50 small fw-bold mb-1 uppercase tracking-wider">ACTIVE FEED</p>
                        <h4 class="fw-bold text-white mb-0">{{ $activeDevices }} Online</h4>
                    </div>
                </div>
                <div class="overlay-icon text-success-light"><i class="bi bi-check-circle"></i></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-glass bg-white shadow-premium border-0 animate__animated animate__fadeInUp" style="animation-delay: 0.2s;">
                <div class="d-flex align-items-center">
                    <div class="glass-icon-circle bg-light-subtle text-primary me-3">
                        <i class="bi bi-geo-alt"></i>
                    </div>
                    <div>
                        <p class="text-muted small fw-bold mb-1 uppercase tracking-wider font-inter">DEPLOYED AREAS</p>
                        <h4 class="fw-bold text-dark mb-0 font-inter">{{ count($areas) ?? 0 }} Zones</h4>
                    </div>
                </div>
                <div class="overlay-icon text-primary opacity-5"><i class="bi bi-map"></i></div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Main Performance Chart -->
        <div class="col-lg-8 animate__animated animate__fadeInLeft">
            <div class="card border-0 shadow-premium rounded-5 overflow-hidden chart-card-container h-100">
                <div class="card-header bg-white border-0 p-4 pb-0 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold mb-0 text-dark">Capacity Area</h5>
                        <p class="text-muted small mb-0">Real-time breakdown of waste concentration by geographic zone</p>
                    </div>
                    <div class="live-indicator">
                        <span class="pulsating-dot me-2"></span> LIVE DATA
                    </div>
                </div>
                <div class="card-body p-4 pt-1">
                    <div style="height: 350px;">
                        <canvas id="capacityByAreaChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Strategy & Insights -->
        <div class="col-lg-4 animate__animated animate__fadeInRight">
            <div class="card border-0 shadow-premium rounded-5 overflow-hidden bg-primary-gradient h-100 position-relative">
                <div class="card-body p-4 d-flex flex-column h-100 justify-content-center">
                    <div class="mb-4">
                        <div class="insight-icon-container mb-3 shadow-lg animate__animated animate__pulse animate__infinite">
                            <i class="bi bi-lightbulb-fill text-warning"></i>
                        </div>
                        <h4 class="fw-bold text-white mb-3">Operational Insight</h4>
                        <p class="text-white-50 small pe-3" style="line-height: 1.6;">
                            System analysis indicates that high-density sectors may require priority collection intervals. 
                            <strong>Action Suggested:</strong> Optimize routing for the FoodCourt area during peak hours.
                        </p>
                    </div>
                    
                    <div class="mt-auto border-top border-white border-opacity-10 pt-4">
                        <div class="d-flex align-items-center mb-2">
                            <div class="small-dot bg-success me-2"></div>
                            <span class="text-white small fw-bold uppercase urban-badge">Efficiency: 94.2%</span>
                        </div>
                        <div class="progress bg-white bg-opacity-10" style="height: 8px; border-radius: 10px;">
                            <div class="progress-bar bg-white w-75 rounded-pill" role="progressbar"></div>
                        </div>
                    </div>
                </div>
                <div class="insight-pattern"></div>
            </div>
        </div>
    </div>
</div>

<!-- Export Modal -->
<div class="modal fade" id="exportModal" tabindex="-1" aria-labelledby="exportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-5 overflow-hidden">
            <div class="modal-header bg-primary-gradient p-4 text-white border-0 position-relative">
                <div class="z-3">
                    <h5 class="modal-title fw-bold" id="exportModalLabel">Fleet Research Export</h5>
                    <p class="text-white-50 small mb-0">Generate strategic PDF intelligence reports.</p>
                </div>
                <button type="button" class="btn-close btn-close-white position-absolute end-0 top-0 m-4 z-3" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="modal-header-pattern"></div>
            </div>
            <form action="{{ route('admin.analytics.export') }}" method="GET">
                <div class="modal-body p-4 pt-5">
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-muted uppercase tracking-wider mb-2">TEMPORAL WINDOW</label>
                        <div class="input-group premium-input-group">
                            <span class="input-group-text bg-light border-0"><i class="bi bi-calendar-range text-primary"></i></span>
                            <input type="date" class="form-control" name="start_date" required value="{{ $startDate->format('Y-m-d') }}">
                            <span class="input-group-text bg-light border-0 px-1 opacity-50">to</span>
                            <input type="date" class="form-control" name="end_date" required value="{{ $endDate->format('Y-m-d') }}">
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-muted uppercase tracking-wider mb-2">ZONE FILTER</label>
                        <div class="input-group premium-input-group">
                            <span class="input-group-text bg-light border-0"><i class="bi bi-map text-primary"></i></span>
                            <select class="form-select border-0 bg-light" name="area">
                                <option value="">Global Fleet Analysis</option>
                                @foreach($areas as $area)
                                    <option value="{{ $area }}">{{ $area }} Sector</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-2">
                    <button type="button" class="btn btn-light rounded-pill px-4 fw-bold" data-bs-dismiss="modal">Decline</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-blue">
                        <i class="bi bi-shield-check me-2"></i>Execute Export
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('capacityByAreaChart').getContext('2d');
        const initialData = @json($capacityData);

        // Chart Gradient
        const gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(59, 130, 246, 0.8)');
        gradient.addColorStop(1, 'rgba(30, 64, 175, 0.2)');

        const chart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: initialData.areas,
                datasets: [{
                    label: 'Avg Capacity (%)',
                    data: initialData.capacities,
                    backgroundColor: gradient,
                    borderColor: '#3b82f6',
                    borderWidth: 2,
                    borderRadius: 12,
                    barThickness: 50,
                    hoverBackgroundColor: '#2563eb',
                    hoverBorderColor: '#1e40af'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        titleFont: { size: 14, weight: 'bold' },
                        bodyFont: { size: 13 },
                        padding: 12,
                        cornerRadius: 12,
                        displayColors: false,
                        callbacks: {
                            label: function(context) {
                                return 'Average Load: ' + context.raw + '%';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        grid: {
                            display: true,
                            color: '#f1f5f9',
                            borderDash: [5, 5]
                        },
                        ticks: {
                            color: '#94a3b8',
                            font: { size: 11, weight: 'bold' },
                            callback: function(value) { return value + '%'; }
                        }
                    },
                    x: {
                        grid: { display: false },
                        ticks: {
                            color: '#475569',
                            font: { size: 12, weight: 'bold' }
                        }
                    }
                },
                animation: {
                    duration: 2000,
                    easing: 'easeOutQuart'
                }
            }
        });

        // Auto-update with smooth transition
        setInterval(() => {
            fetch("{{ route('admin.analytics.capacity-by-area') }}")
                .then(response => response.json())
                .then(data => {
                    chart.data.labels = data.areas;
                    chart.data.datasets[0].data = data.capacities;
                    chart.update('active');
                })
                .catch(error => console.error('Error fetching analytics:', error));
        }, 10000);
    });
</script>

<style>
    /* Premium UI Tokens */
    .shadow-premium { box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.08); }
    .shadow-blue { box-shadow: 0 10px 15px -3px rgba(59, 130, 246, 0.4); }
    .urban-badge { letter-spacing: 1.2px; font-size: 0.65rem; font-weight: 800; }
    
    /* Stats Glass */
    .stats-glass {
        padding: 25px;
        border-radius: 24px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        transition: transform 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    .stats-glass:hover { transform: translateY(-5px); }
    .bg-primary-gradient { background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%); }
    .bg-success-gradient { background: linear-gradient(135deg, #10b981 0%, #064e3b 100%); }
    .glass-icon-circle {
        width: 45px; height: 45px;
        background: rgba(255, 255, 255, 0.15);
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        color: white; font-size: 1.4rem;
    }
    .overlay-icon {
        position: absolute; right: -15px; bottom: -15px;
        font-size: 5rem; opacity: 0.1; color: white;
    }
    .bg-light-subtle { background: #f8fafc !important; }

    /* Chart Card */
    .chart-card-container { background-color: #ffffff; }
    .live-indicator {
        font-size: 0.65rem; font-weight: 800; color: #10b981;
        letter-spacing: 1px; display: flex; align-items: center;
    }
    .pulsating-dot {
        width: 8px; height: 8px; background-color: #10b981; border-radius: 50%;
        animation: pulse-green 2s infinite;
    }
    @keyframes pulse-green {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
        70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(16, 185, 129, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
    }

    /* Insights Box */
    .insight-icon-container {
        width: 60px; height: 60px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 20px;
        display: flex; align-items: center; justify-content: center;
        font-size: 2rem;
    }
    .small-dot { width: 8px; height: 8px; border-radius: 50%; }
    .insight-pattern {
        position: absolute; inset: 0;
        background-image: radial-gradient(rgba(255,255,255,0.05) 1px, transparent 1px);
        background-size: 20px 20px;
        pointer-events: none;
    }

    /* Modal Styling */
    .modal-header-pattern {
        position: absolute; inset: 0;
        background-image: radial-gradient(rgba(255,255,255,0.1) 1px, transparent 1px);
        background-size: 15px 15px;
        opacity: 0.3;
    }
    .premium-input-group .form-control {
        border-radius: 0 12px 12px 0; border: none; padding: 12px 15px; font-weight: 600;
    }
    .premium-input-group .input-group-text {
        border-radius: 12px 0 0 12px; border: none;
    }
    .premium-input-group select.form-select {
        border-radius: 0 12px 12px 0; padding: 12px 15px; font-weight: 600;
    }

    .transition-all { transition: all 0.25s ease; }
    .uppercase { text-transform: uppercase; }
    .tracking-wider { letter-spacing: 0.1em; }
    .font-inter { font-family: 'Inter', sans-serif; }
</style>

<!-- Add Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
@endsection