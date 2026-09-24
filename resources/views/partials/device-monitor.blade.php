<section class="device-monitor" data-device-monitor>
    <header class="monitor-heading">
        <div><span class="eyebrow">YOUR DEVICE NETWORK</span><h2>Live Device Monitoring</h2><p>Check bin levels and see which devices need attention.</p></div>
        <button type="button" class="btn btn-outline-primary" data-monitor-refresh><i class="bi bi-arrow-clockwise" aria-hidden="true"></i> Refresh</button>
    </header>
    <div class="monitor-toolbar">
        <span class="monitor-connection" data-monitor-connection role="status">Connecting to live updates…</span>
        <div class="monitor-legend"><span><i class="level-dot normal"></i> Below 50%</span><span><i class="level-dot filling"></i> 50–79%</span><span><i class="level-dot full"></i> 80% and above</span></div>
    </div>
    <div class="monitor-grid">
        @forelse($devices as $device)
            @php
                $level = max(0, min(100, round($device->capacity ?? 0)));
                $tone = $level >= 80 ? 'full' : ($level >= 50 ? 'filling' : 'normal');
                $state = $device->status === 'active' && (!$device->last_seen || $device->last_seen->diffInMinutes(now()) >= 2) ? 'offline' : $device->status;
                $stateLabel = ['active' => 'Online', 'inactive' => 'Inactive', 'offline' => 'Offline', 'maintenance' => 'Maintenance'][$state] ?? 'Unknown';
            @endphp
            <article class="monitor-device" data-device-id="{{ $device->id }}" data-level="{{ $tone }}" data-state="{{ $state }}">
                <div class="monitor-device-top"><span class="monitor-device-icon"><i class="bi bi-trash3" aria-hidden="true"></i></span><span class="monitor-status" data-device-status>{{ $stateLabel }}</span></div>
                <h3>{{ $device->name }}</h3>
                <p class="monitor-location"><i class="bi bi-geo-alt" aria-hidden="true"></i> {{ $device->location ?: 'No location set' }}@if($device->floor)<span>{{ $device->floor }}</span>@endif</p>
                <div class="monitor-reading"><div class="monitor-bin" aria-hidden="true"><div class="monitor-bin-fill" data-bin-fill style="height: {{ $level }}%"></div><i class="bi bi-recycle"></i></div><div><span class="monitor-reading-label">BIN FILL LEVEL</span><strong data-device-level>{{ $level }}<small>%</small></strong><span class="monitor-level-note" data-level-note>{{ $level >= 80 ? 'Ready for collection' : ($level >= 50 ? 'Filling up' : 'Plenty of space') }}</span></div></div>
                <div class="monitor-progress" role="progressbar" aria-label="Fill level for {{ $device->name }}" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $level }}"><span style="width: {{ $level }}%"></span></div>
                <dl class="monitor-meta"><div><dt>Serial number</dt><dd>{{ $device->serial_number ?: 'Not set' }}</dd></div><div><dt>Last sensor update</dt><dd data-device-seen>{{ $device->last_seen?->diffForHumans() ?? 'No reading yet' }}</dd></div></dl>
                <footer class="monitor-device-footer">@if(auth()->user()->role === 'admin')<a href="{{ route('admin.devices.show', $device) }}">View device <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>@else<a href="{{ route('staff.report', ['device_id' => $device->id]) }}">Report a problem <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>@endif</footer>
            </article>
        @empty
            <div class="monitor-empty"><i class="bi bi-broadcast" aria-hidden="true"></i><h3>No devices to monitor yet</h3><p>Device readings will appear here after a bin is added and starts sending data.</p>@if(auth()->user()->role === 'admin')<a class="btn btn-primary" href="{{ route('admin.devices.create') }}">Add your first device</a>@endif</div>
        @endforelse
    </div>
</section>
