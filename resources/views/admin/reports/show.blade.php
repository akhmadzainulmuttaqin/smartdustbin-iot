@extends('layouts.admin')
@section('title', 'Incident report | SmartDustbin')
@section('admin_content')
<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center gap-3 mb-4">
        <div><span class="eyebrow">INCIDENT REPORT</span><h1 class="h3 mt-2">{{ $report->problem_category }} issue</h1></div>
        <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-primary">Back to reports</a>
    </div>
    <dl class="row">
        <dt class="col-sm-3">Device</dt><dd class="col-sm-9">{{ $report->device->name ?? 'Unavailable device' }}</dd>
        <dt class="col-sm-3">Reported by</dt><dd class="col-sm-9">{{ $report->reporter->name ?? 'Unknown' }}</dd>
        <dt class="col-sm-3">Date</dt><dd class="col-sm-9">{{ $report->created_at->format('d M Y, H:i') }}</dd>
        <dt class="col-sm-3">Description</dt><dd class="col-sm-9" style="white-space: pre-wrap">{{ $report->description }}</dd>
    </dl>
    @if($report->device)
        <div class="mb-4"><a href="{{ route('admin.tasks.create', ['device_id' => $report->device_id]) }}" class="btn btn-primary">Assign repair task</a></div>
    @endif
    @if($report->evidence_image_path)
        <div><h2 class="h6">Evidence</h2><img src="{{ asset('storage/' . $report->evidence_image_path) }}" alt="Evidence submitted for the reported device issue" class="img-fluid rounded-3" style="max-height: 480px"></div>
    @endif
</div>
@endsection
