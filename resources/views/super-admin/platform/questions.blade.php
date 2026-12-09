@extends('layouts.eduvelis-admin')
@section('title','Question bank')
@push('styles')
@include('client-admin.cbt.questions.styles')
@endpush
@section('content')
<div class="ev-page-heading"><div><h1>Question bank</h1><p>Platform-wide read-only question directory. Select an entitled organisation to manage questions.</p></div></div>
<form method="GET" class="qb-panel qb-grid"><label>Organisation<select name="tenant"><option value="">{{ $canOperate?'All organisations':'Select organisation' }}</option><?php foreach($organisations as $org) { ?><option value="{{ $org->id }}" {{ (string)($f['tenant']??'')===(string)$org->id?'selected':'' }}>{{ $org->name }}</option><?php } ?></select></label><label>Search<input name="q" value="{{ $f['q']??'' }}"></label><label>Classification<select name="kind"><?php foreach(['subjects','topics','banks'] as $k) { ?><option value="{{ $k }}" {{ $kind===$k?'selected':'' }}>{{ ucfirst($k) }}</option><?php } ?></select></label><div><button class="cat-primary">Filter</button></div></form>
<?php if($operable) { ?><div class="qb-actions"><a class="cat-primary" href="{{ route('super-admin.operational.cbt.questions.index',[$selected->slug]) }}">Manage {{ $selected->name }}</a></div><?php } ?>
<div class="qb-panel qb-table"><table class="client-table"><thead><tr><th>Organisation</th><th>Name</th><th>Questions</th><th>Availability</th><th>Actions</th></tr></thead><tbody><?php foreach($rows as $row) { ?><tr><td>{{ $row->organisation }}</td><td>{{ $row->name }}</td><td>{{ $row->question_count }}</td><td>{{ $row->is_enabled?'Enabled':'Disabled' }} · {{ $row->is_locked?'Locked':'Unlocked' }}</td><td><?php if($canOperate&&app(\App\Services\Authorization\FeatureEntitlementService::class)->allows((int)$row->tenant_id,'cbt.question_bank')) { ?><a class="cat-secondary" href="{{ route('super-admin.operational.cbt.questions.directory',['tenantSlug'=>$row->slug,'kind'=>$kind,'item'=>$row->id]) }}">View questions</a><?php } ?></td></tr><?php } ?><?php if($rows->isEmpty()) { ?><tr><td colspan="5">No classifications found.</td></tr><?php } ?></tbody></table></div>
@include('super-admin.catalog.pagination',['pages'=>$rows])
@endsection
