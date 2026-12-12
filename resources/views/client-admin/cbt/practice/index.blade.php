@extends(app(\App\Services\Tenancy\TenantContext::class)->layout())
@section('title', 'Practice tests')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/eduvelis-exams.css') }}?v=4811">
@endpush
@section('content')
<?php
$ctx=app(\App\Services\Tenancy\TenantContext::class);
$url=fn($name,$params=[])=>route($ctx->routeName('admin.cbt.practice.'.$name),['tenantSlug'=>$ctx->tenant()->slug]+$params);
$can=fn($action)=>app(\App\Services\Authorization\ModuleAccess::class)->allows('cbt.practice_tests.'.$action);
?>
@include('client-admin.cbt.exams.feedback')
<div class="ex-heading"><div><h1>Practice tests</h1><p>Create, schedule and assign practice tests.</p></div><?php if($can('create')) { ?><a class="ex-btn" href="{{ $url('create') }}">Create practice test</a><?php } ?></div>
<?php if(app(\App\Services\Authorization\ModuleAccess::class)->allows('cbt.core.results_view')) { ?><p><a class="ex-btn" href="{{ route($ctx->routeName('admin.cbt.results.index'),['tenantSlug'=>$ctx->tenant()->slug,'mode'=>'practice']) }}">View practice test results &amp; reports</a></p><?php } ?>
<div class="ex-card"><form class="ex-grid" method="GET" action="{{ $url('index') }}"><label>Search<input name="q" value="{{ request('q') }}"></label><label>Status<select name="status"><option value="">All statuses</option><?php foreach(['draft','published','suspended','archived'] as $s) { ?><option value="{{ $s }}" {{ request('status')===$s?'selected':'' }}>{{ ucfirst($s) }}</option><?php } ?></select></label><button class="ex-btn">Filter</button></form></div>
<div class="ex-card ex-table"><table><thead><tr><th>Code</th><th>Practice test</th><th>Duration</th><th>Status</th><th>Action</th></tr></thead><tbody><?php foreach($rows as $row) { ?><tr><td>{{ $row->code }}</td><td>{{ $row->title }}</td><td>{{ $row->duration_seconds ? ($row->duration_seconds/60).' min' : 'Untimed' }}</td><td>{{ ucfirst($row->status) }}</td><td><a href="{{ $url('show',['test'=>$row->id]) }}">Manage</a></td></tr><?php } ?></tbody></table><?php if($rows->isEmpty()) { ?><p>No practice tests found.</p><?php } ?>{{ $rows->links('pagination::simple-tailwind') }}</div>
@endsection
