@php
    $role = auth()->user()->role;
    $roleName = ucwords(str_replace('_', ' ', $role));
    $navigation = match ($role) {
        'super_admin' => [
            ['OVERVIEW', 'grid-1x2', 'Dashboard', 'super-admin.dashboard', 'super-admin.dashboard'],
            ['MANAGEMENT', 'people', 'Administrators', 'super-admin.admins.index', 'super-admin.admins.index'],
            ['', 'person-plus', 'Add administrator', 'super-admin.admins.create', 'super-admin.admins.create'],
        ],
        'admin' => [
            ['OVERVIEW', 'grid-1x2', 'Dashboard', 'admin.dashboard', 'admin.dashboard'],
            ['MANAGEMENT', 'people', 'Team members', 'admin.users.index', 'admin.users*'],
            ['', 'trash3', 'Devices & bins', 'admin.devices.index', 'admin.devices*'],
            ['', 'buildings', 'Locations', 'admin.buildings.index', 'admin.buildings*'],
            ['OPERATIONS', 'clipboard-check', 'Tasks', 'admin.tasks.index', 'admin.tasks*'],
            ['', 'calendar-check', 'Cleaning schedules', 'admin.schedules.index', 'admin.schedules*'],
            ['', 'inbox', 'Incident reports', 'admin.reports.index', 'admin.reports*'],
            ['', 'bar-chart-line', 'Analytics', 'admin.analytics.index', 'admin.analytics*'],
            ['', 'clock-history', 'Activity history', 'admin.history.index', 'admin.history*'],
            ['ACCOUNT', 'person-circle', 'My profile', 'admin.profile', 'admin.profile*'],
        ],
        default => [
            ['OVERVIEW', 'grid-1x2', 'Dashboard', 'staff.dashboard', 'staff.dashboard'],
            ['OPERATIONS', 'exclamation-circle', 'Report a problem', 'staff.report', 'staff.report'],
            ['', 'calendar-check', 'Cleaning schedules', 'staff.schedules', 'staff.schedules*'],
            ['', 'clock-history', 'Work history', 'staff.history', 'staff.history'],
            ['ACCOUNT', 'person-circle', 'My profile', 'staff.profile', 'staff.profile*'],
        ],
    };
@endphp
<aside class="col-md-3 col-lg-2 sidebar workspace-sidebar">
    <div class="sidebar-header d-flex align-items-center">
        <span class="workspace-role-icon"><i class="bi bi-{{ $role === 'super_admin' ? 'shield-check' : 'building' }}" aria-hidden="true"></i></span>
        <div><strong>{{ $roleName }}</strong><small>{{ auth()->user()->company->name ?? 'SmartDustbin workspace' }}</small></div>
    </div>
    <nav class="nav flex-column custom-nav" aria-label="Workspace navigation">
        @foreach($navigation as [$group, $icon, $label, $route, $pattern])
            @if($group)<div class="nav-label">{{ $group }}</div>@endif
            <a href="{{ route($route) }}" class="nav-link {{ request()->routeIs($pattern) ? 'active' : '' }}" @if(request()->routeIs($pattern)) aria-current="page" @endif><i class="bi bi-{{ $icon }}" aria-hidden="true"></i><span>{{ $label }}</span>@if($route === 'admin.reports.index' && ($activeReportsCount ?? 0) > 0)<span class="nav-count">{{ $activeReportsCount }}</span>@endif</a>
        @endforeach
        <div class="sidebar-bottom">
            <div class="sidebar-message"><span class="sidebar-leaf"><i class="bi bi-tree" aria-hidden="true"></i></span><strong>Small actions.<br>Cleaner spaces.</strong><p>Work together to keep every area clean.</p><a href="{{ route('landing') }}">Explore SmartDustbin <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a></div>
            <form action="{{ route('logout') }}" method="POST">@csrf<button class="nav-link logout-btn w-100" type="submit"><i class="bi bi-box-arrow-right" aria-hidden="true"></i> Sign out</button></form>
        </div>
    </nav>
</aside>

