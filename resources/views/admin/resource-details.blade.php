@extends('layouts.admin')
@section('title', $title . ' | SmartDustbin')
@section('admin_content')
<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center gap-3 mb-4 flex-wrap">
        <div><span class="eyebrow">{{ strtoupper($resource) }}</span><h1 class="h3 mt-2">{{ $title }}</h1></div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.' . $resource . '.index') }}" class="btn btn-outline-primary">Back to list</a>
            <a href="{{ route('admin.' . $resource . '.edit', $record) }}" class="btn btn-primary">Edit</a>
        </div>
    </div>
    <dl class="row mb-0">
        @foreach($details as $label => $value)
            <dt class="col-sm-3 mb-2">{{ $label }}</dt>
            <dd class="col-sm-9 mb-3" style="white-space: pre-wrap; overflow-wrap: anywhere">{{ $value ?? 'Not provided' }}</dd>
        @endforeach
    </dl>
</div>
@endsection
