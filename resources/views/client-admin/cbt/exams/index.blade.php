@extends(app(\App\Services\Tenancy\TenantContext::class)->layout())
@section('title', 'Examinations')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/eduvelis-exams.css') }}?v=4811">
@endpush
@section('content')
<?php
$ctx=app(\App\Services\Tenancy\TenantContext::class);
$url=fn($name,$params=[])=>route($ctx->routeName('admin.cbt.exams.'.$name),['tenantSlug'=>$ctx->tenant()->slug]+$params);
$can=fn($action)=>app(\App\Services\Authorization\ModuleAccess::class)->allows('cbt.scheduled_exams.'.$action);
?>
@include('client-admin.cbt.exams.feedback')
<div class="ex-heading"><div><h1>Examinations</h1><p>Create, schedule and assign examinations.</p></div><?php if($can('create')) { ?><a class="ex-btn" href="{{ $url('create') }}">Create examination</a><?php } ?></div>
<?php if(app(\App\Services\Authorization\ModuleAccess::class)->allows('cbt.core.results_view')) { ?><p><a class="ex-btn" href="{{ route($ctx->routeName('admin.cbt.results.index'),['tenantSlug'=>$ctx->tenant()->slug,'mode'=>'scheduled']) }}">View examination results &amp; reports</a></p><?php } ?>
<div class="ex-card"><form class="ex-grid" method="GET" action="{{ $url('index') }}"><label>Search<input name="q" value="{{ request('q') }}"></label><label>Status<select name="status"><option value="">All statuses</option><?php foreach(['draft','published','suspended','archived'] as $s) { ?><option value="{{ $s }}" {{ request('status')===$s?'selected':'' }}>{{ ucfirst($s) }}</option><?php } ?></select></label><button class="ex-btn">Filter</button></form></div>
<div class="ex-card ex-table"><table><thead><tr><th>Code</th><th>Examination</th><th>Duration</th><th>Status</th><th>Action</th></tr></thead><tbody><?php foreach($rows as $row) { ?><tr><td>{{ $row->code }}</td><td>{{ $row->title }}</td><td>{{ $row->duration_seconds/60 }} min</td><td>{{ ucfirst($row->status) }}</td><td><a href="{{ $url('show',['exam'=>$row->id]) }}">Manage</a></td></tr><?php } ?></tbody></table><?php if($rows->isEmpty()) { ?><p>No examinations found.</p><?php } ?>{{ $rows->links('pagination::simple-tailwind') }}</div>
@endsection
