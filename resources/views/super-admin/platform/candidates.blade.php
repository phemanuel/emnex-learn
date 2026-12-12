@extends('layouts.eduvelis-admin')
@section('title','Candidate oversight')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/eduvelis-catalog.css') }}">
<link rel="stylesheet" href="{{ asset('css/eduvelis-platform.css') }}?v=4811">
@endpush
@section('content')
<div class="ev-page-heading"><div><span class="ev-eyebrow">PLATFORM OVERSIGHT</span><h1>Candidates</h1><p>View all or filter by organisation. Select an organisation for operational management.</p></div><a class="cat-secondary" href="{{ route('super-admin.oversight.index') }}">Client oversight</a></div>
<form class="ep-filters cat-form" method="GET"><label>Organisation<select name="tenant"><option value="">All organisations (Super Admin)</option><?php foreach ($tenants as $tenant) { ?><option value="{{ $tenant->id }}" {{ (string)($filters['tenant']??'')===(string)$tenant->id?'selected':'' }}>{{ $tenant->name }}</option><?php } ?></select></label><label>Search<input name="q" value="{{ $filters['q']??'' }}" placeholder="Candidate name or number"></label><label>Status<select name="status"><option value="">All statuses</option><?php foreach (['active','inactive'] as $status) { ?><option value="{{ $status }}" {{ ($filters['status']??'')===$status?'selected':'' }}>{{ ucfirst($status) }}</option><?php } ?></select></label><button class="cat-primary">View candidates</button></form>
<?php if (!empty($filters['tenant']) && app(\App\Services\Authorization\AccessService::class)->isSuperAdmin(auth()->user())) { ?>
<?php $selectedOrg=$tenants->firstWhere('id',(int)$filters['tenant']); ?>
<?php if($selectedOrg && app(\App\Services\Authorization\FeatureEntitlementService::class)->allows((int)$selectedOrg->id,'cbt.candidates')) { ?><a class="cat-primary" href="{{ route('super-admin.operational.cbt.candidates.index',[$selectedOrg->slug]) }}">Manage selected organisation</a><?php } ?>
<?php } ?>
<?php if ($rows===null) { ?><section class="ev-card ep-panel">Select a client to display its candidates.</section><?php } else { ?>
<section class="ev-card ep-panel"><h2>{{ number_format($rows->total()) }} matching candidates</h2><div class="ep-table-wrap"><table class="ep-table"><thead><tr><th>Organisation</th><th>Candidate number</th><th>Name</th><th>Status</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($rows as $row) { ?><tr><td>{{ $row->organisation }}</td><td>{{ $row->candidate_number }}</td><td>{{ $row->name }}</td><td><x-eduvelis.status :status="$row->status"/></td><td><?php if(app(\App\Services\Authorization\AccessService::class)->isSuperAdmin(auth()->user())) { ?><a class="cat-secondary" href="{{ route('super-admin.operational.select',['tenant'=>$row->tenant_slug]) }}">Manage organisation</a><?php } ?></td></tr><?php } ?>
<?php if ($rows->isEmpty()) { ?><tr><td colspan="5">No matching candidates.</td></tr><?php } ?>
</tbody></table></div></section>
@include('super-admin.platform.pagination',['pages'=>$rows])
<?php } ?>
@endsection
