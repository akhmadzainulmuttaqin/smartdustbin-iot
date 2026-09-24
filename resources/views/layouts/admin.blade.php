@extends('layouts.app')
@section('content')
<div class="container-fluid p-0"><div class="row g-0 workspace-shell">
    @include('partials.workspace-sidebar')
    <div class="col-md-9 col-lg-10 content-area">
        <div class="workspace-context"><span><i class="bi bi-grid" aria-hidden="true"></i> Workspace <i class="bi bi-chevron-right" aria-hidden="true"></i> {{ auth()->user()->company->name ?? 'Administration' }}</span><span class="context-date"><i class="bi bi-calendar3" aria-hidden="true"></i> {{ now()->format('d M Y') }}</span></div>
        <div class="workspace-body">@include('partials.workspace-alerts')<div class="admin-card">@yield('admin_content')</div><footer class="workspace-footer"><span>SmartDustbin <b>IoT</b></span><span>Manage tasks. Keep spaces clean.</span></footer></div>
    </div>
</div></div>
@endsection
