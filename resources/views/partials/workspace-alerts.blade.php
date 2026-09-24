@foreach(['success' => 'check-circle', 'error' => 'exclamation-circle'] as $kind => $icon)
    @if(session($kind))<div class="alert alert-{{ $kind === 'error' ? 'danger' : 'success' }} alert-dismissible fade show" role="alert"><i class="bi bi-{{ $icon }} me-2" aria-hidden="true"></i>{{ session($kind) }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Dismiss message"></button></div>@endif
@endforeach
@if($errors->any())<div class="alert alert-danger" role="alert"><strong>Please check your details.</strong><ul class="mb-0 mt-2">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
