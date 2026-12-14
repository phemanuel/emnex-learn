@extends(app(\App\Services\Tenancy\TenantContext::class)->layout())
@section('title','Academic update preview')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/eduvelis-catalog.css') }}">
<link rel="stylesheet" href="{{ asset('css/eduvelis-questions.css') }}?v=4811">
@endpush
@section('content')
<?php $ctx=app(\App\Services\Tenancy\TenantContext::class);$url=fn($n)=>route($ctx->routeName('admin.academic.enrolment.'.$n),['tenantSlug'=>$ctx->tenant()->slug]); ?>
@include('super-admin.catalog.feedback')
<div class="ev-page-heading"><div><h1>Academic update preview</h1><dl class="ev-metric-grid ev-metric-compact"><div><dt>Rows to validate</dt><dd>{{ count($rows) }}</dd></div></dl><p>All rows must pass validation.</p></div><a class="ev-return-link cat-secondary" href="{{ $url('index') }}">← Academic enrolments</a></div>
<?php if($importErrors) { ?><div class="cat-error"><ul><?php foreach($importErrors as $issue) { ?><li>{{ $issue }}</li><?php } ?></ul></div><?php } ?>
<div class="qb-panel qb-table"><table class="client-table"><thead><tr><?php foreach(['Row','Enrolment ID','Candidate Number','Action','Programme Code','Level Code','Academic Session Name','Academic Period Name','Subject Code'] as $h) { ?><th>{{ $h }}</th><?php } ?></tr></thead><tbody><?php foreach($rows as $row) { ?><tr><td>{{ $row['line'] }}</td><?php foreach($row['values'] as $v) { ?><td>{{ $v }}</td><?php } ?></tr><?php } ?></tbody></table></div>
<?php if(!$importErrors) { ?><form method="POST" action="{{ $url('confirm') }}">@csrf
<input type="hidden" name="token" value="{{ $token }}"><button class="cat-primary">Confirm all updates</button></form><?php } ?>
@endsection
