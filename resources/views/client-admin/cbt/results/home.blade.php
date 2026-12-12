@extends(app(\App\Services\Tenancy\TenantContext::class)->layout())
@section('title','Results & Reports')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/eduvelis-exams.css') }}?v=4811">
<link rel="stylesheet" href="{{ asset('css/eduvelis-results.css') }}?v=4811">
@endpush
@section('content')
<?php $ctx=app(\App\Services\Tenancy\TenantContext::class);$url=fn($m)=>route($ctx->routeName('admin.cbt.results.index'),['tenantSlug'=>$ctx->tenant()->slug,'mode'=>$m]); ?>
<div class="ex-heading"><div><h1>Results &amp; Reports</h1><p>Choose an assessment category to review attempts, grades and result visibility.</p></div></div>
<?php if(app(\App\Services\Authorization\ModuleAccess::class)->allows('tenant.settings.edit')) { ?><p><a class="er-action er-action-view" href="{{ route($ctx->routeName('admin.branding.edit'),['tenantSlug'=>$ctx->tenant()->slug]) }}">Manage institution logo for printable documents</a></p><?php } ?>
<div class="er-modules">
<?php foreach($modes as $mode) { ?><article class="er-module {{ $mode==='practice'?'er-green':'' }}"><span class="er-kicker">{{ $mode==='scheduled'?'FORMAL ASSESSMENTS':'LEARNING & MOCK TESTS' }}</span><h2>{{ $mode==='scheduled'?'Examination results':'Practice test results' }}</h2><p>{{ $mode==='scheduled'?'Review submitted examinations, scores and result release.':'Review submitted practice attempts, scores and result release.' }}</p><a class="ex-btn" href="{{ $url($mode) }}">Open {{ $mode==='scheduled'?'examination':'practice' }} reports</a></article><?php } if(!$modes) { ?><div class="ex-card">No assessment reporting modules are enabled. Contact your subscription administrator.</div><?php } ?>
</div>
@endsection
