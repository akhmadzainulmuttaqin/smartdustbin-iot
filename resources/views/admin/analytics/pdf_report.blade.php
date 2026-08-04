<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Waste Analytics Report</title>
    <style>
        @page {
            margin: 1.5cm;
        }
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 11px;
            color: #333;
            line-height: 1.5;
        }
        .header {
            border-bottom: 2px solid #2563eb;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .logo-text {
            font-size: 24px;
            font-weight: bold;
            color: #2563eb;
            margin: 0;
        }
        .report-title {
            float: right;
            text-align: right;
            margin-top: -35px;
        }
        .report-title h1 {
            margin: 0;
            font-size: 18px;
            color: #1e293b;
            text-transform: uppercase;
        }
        .report-title p {
            margin: 2px 0 0;
            color: #64748b;
            font-size: 10px;
        }
        .meta-info {
            margin-bottom: 30px;
            background: #f8fafc;
            padding: 15px;
            border-radius: 8px;
        }
        .meta-info table {
            width: 100%;
            border: none;
        }
        .meta-info td {
            border: none;
            padding: 5px 0;
        }
        .label {
            font-weight: bold;
            color: #64748b;
            width: 120px;
        }
        
        /* Stats Grid */
        .stats-container {
            margin-bottom: 30px;
        }
        .stats-row {
            width: 100%;
            margin-left: -5px;
            margin-right: -5px;
        }
        .stat-card {
            float: left;
            width: 30.33%;
            margin: 0 1.5%;
            background: #fff;
            border: 1px solid #e2e8f0;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
        }
        .stat-value {
            font-size: 20px;
            font-weight: bold;
            color: #2563eb;
            display: block;
        }
        .stat-label {
            font-size: 9px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-top: 5px;
        }
        .clearfix::after {
            content: "";
            clear: both;
            display: table;
        }

        /* Tables */
        h2 {
            font-size: 14px;
            color: #1e293b;
            border-left: 4px solid #2563eb;
            padding-left: 10px;
            margin: 40px 0 15px;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .data-table th {
            background-color: #f1f5f9;
            color: #475569;
            font-weight: 600;
            text-align: left;
            padding: 10px 12px;
            border-bottom: 2px solid #e2e8f0;
            text-transform: uppercase;
            font-size: 9px;
        }
        .data-table td {
            padding: 10px 12px;
            border-bottom: 1px solid #f1f5f9;
        }
        .data-table tr:nth-child(even) {
            background-color: #fbfcfd;
        }
        .badge {
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: 600;
        }
        .badge-blue { background: #dbeafe; color: #1e40af; }
        .badge-green { background: #dcfce7; color: #166534; }
        
        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            border-top: 1px solid #e2e8f0;
            padding-top: 10px;
            font-size: 9px;
            color: #94a3b8;
            text-align: center;
        }
        .page-number:after {
            content: counter(page);
        }
    </style>
</head>
<body>
    <div class="header">
        <p class="logo-text">SMART DUSTBIN</p>
        <div class="report-title">
            <h1>Analytics Report</h1>
            <p>Generated on {{ now()->format('F j, Y \a\t g:i A') }}</p>
        </div>
    </div>

    <div class="meta-info">
        <table>
            <tr>
                <td class="label">Organization:</td>
                <td>{{ $company->name ?? 'Global Fleet' }}</td>
                <td class="label">Time Period:</td>
                <td>
                    @if($startDate && $endDate)
                        {{ $startDate->format('M d, Y') }} - {{ $endDate->format('M d, Y') }}
                    @else
                        All Time
                    @endif
                </td>
            </tr>
            <tr>
                <td class="label">Scope:</td>
                <td>{{ $area ?: 'All Areas' }}</td>
                <td class="label">Report ID:</td>
                <td>WA-{{ now()->format('Ymd') }}-{{ strtoupper(substr(md5(uniqid()), 0, 6)) }}</td>
            </tr>
            <tr>
                <td class="label">Generated By:</td>
                <td>{{ auth()->user()->name ?? 'System' }}</td>
                <td class="label">Status:</td>
                <td>Official Report</td>
            </tr>
        </table>
    </div>

    <div class="stats-container clearfix">
        <div class="stat-card">
            <span class="stat-value">{{ number_format($stats['total_reports']) }}</span>
            <span class="stat-label">Total Readings</span>
        </div>
        <div class="stat-card">
            <span class="stat-value">{{ $stats['avg_capacity'] }}%</span>
            <span class="stat-label">Avg. Capacity</span>
        </div>
        <div class="stat-card">
            <span class="stat-value">{{ $stats['most_active_area'] }}</span>
            <span class="stat-label">Most Active Area</span>
        </div>
    </div>
    
    <div class="stats-container clearfix" style="margin-top: 20px;">
        <div class="stat-card">
            <span class="stat-value">{{ $stats['max_capacity'] }}%</span>
            <span class="stat-label">Max Capacity Detected</span>
        </div>
        <div class="stat-card">
            <span class="stat-value">{{ $stats['avg_fill_speed'] }}</span>
            <span class="stat-label">Avg. Fill Speed (%/hr)</span>
        </div>
        <div class="stat-card">
            <span class="stat-value">{{ $stats['max_fill_speed'] }}</span>
            <span class="stat-label">Peak Fill Speed (%/hr)</span>
        </div>
    </div>

    <h2>Area Performance Summary</h2>
    <table class="data-table">
        <thead>
            <tr>
                <th>Area / Zone</th>
                <th>Total Reports</th>
                <th>Average Capacity</th>
                <th>Highest Fill Speed</th>
            </tr>
        </thead>
        <tbody>
            @foreach($areaSummaries as $areaName => $summary)
            <tr>
                <td><strong>{{ $areaName ?: 'Unknown' }}</strong></td>
                <td>{{ $summary['count'] }}</td>
                <td>
                    <span class="badge {{ $summary['avg_capacity'] > 70 ? 'badge-blue' : 'badge-green' }}">
                        {{ $summary['avg_capacity'] }}%
                    </span>
                </td>
                <td>{{ $summary['max_fill_speed'] }} %/hr</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div style="page-break-before: always;"></div>
    
    <h2>Detailed Logs</h2>
    <table class="data-table">
        <thead>
            <tr>
                <th>Timestamp</th>
                <th>Device</th>
                <th>Area</th>
                <th>Capacity</th>
                <th>Fill Speed</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reports->take(500) as $report) {{-- Limit to prevent massive PDF if too many logs --}}
                <tr>
                    <td style="color: #64748b;">{{ $report->reported_at->format('M d, H:i') }}</td>
                    <td>{{ $report->device->name ?? 'Unknown' }}</td>
                    <td>{{ $report->area ?? 'N/A' }}</td>
                    <td>
                        <div style="width: 100%; height: 6px; background: #f1f5f9; border-radius: 3px; margin-bottom: 4px;">
                            <div style="width: {{ $report->capacity_level }}%; height: 100%; background: {{ $report->capacity_level > 80 ? '#ef4444' : ($report->capacity_level > 50 ? '#f59e0b' : '#3b82f6') }}; border-radius: 3px;"></div>
                        </div>
                        {{ number_format($report->capacity_level, 1) }}%
                    </td>
                    <td>{{ number_format($report->fill_speed, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 30px;">No detailed records found for the selected period.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    
    @if($reports->count() > 500)
        <p style="text-align: center; color: #94a3b8; font-style: italic;">Showing first 500 records. {{ $reports->count() - 500 }} more records hidden.</p>
    @endif

    <div class="footer">
        Smart Dustbin Management System - Confidential Data - Page <span class="page-number"></span>
    </div>
</body>
</html>
