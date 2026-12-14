@extends(app(\App\Services\Tenancy\TenantContext::class)->layout())
@section('title','Academic import preview')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/eduvelis-catalog.css') }}">
<link rel="stylesheet" href="{{ asset('css/eduvelis-questions.css') }}?v=4811">
@endpush
@section('content')
<?php $ctx=app(\App\Services\Tenancy\TenantContext::class);$url=fn($n,$p=[])=>route($ctx->routeName('admin.academic.'.$n),['tenantSlug'=>$ctx->tenant()->slug]+$p); ?>
@include('super-admin.catalog.feedback')
<div class="ev-page-heading"><div><h1>Academic import preview</h1><dl class="ev-metric-grid ev-metric-compact"><div><dt>Rows to validate</dt><dd>{{ count($rows) }}</dd></div></dl><p>All must be valid before confirmation.</p></div><a class="ev-return-link cat-secondary" href="{{ $url('index',['kind'=>'candidate_academic_enrolments']) }}">← Academic setup</a></div>
<?php if (count($importErrors) > 0) { ?><div class="cat-error" role="alert"><strong>Import validation failed. Correct the following rows and upload again:</strong><ul><?php foreach ($importErrors as $error) { ?><li>{{ $error }}</li><?php } ?></ul></div><?php } ?>
<div class="qb-panel qb-table"><table class="client-table"><thead><tr><th>Row</th><th>Candidate</th><th>Programme</th><th>Level</th><th>Session</th><th>Period</th><th>Subject</th></tr></thead><tbody><?php foreach($rows as $row) { ?><tr><td>{{ $row['line'] }}</td><?php foreach($row['values'] as $value) { ?><td>{{ $value }}</td><?php } ?></tr><?php } ?></tbody></table></div>
<?php if(!$importErrors) { ?><form method="POST" action="{{ $url('confirm') }}">
@csrf
<input type="hidden" name="token" value="{{ $token }}"><button class="cat-primary">Confirm import</button></form><?php } ?>
@endsection
