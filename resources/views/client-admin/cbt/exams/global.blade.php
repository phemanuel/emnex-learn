@extends('layouts.eduvelis-admin')
@section('title','Examinations')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/eduvelis-exams.css') }}?v=4811">
@endpush
@section('content')
<div class="ex-heading"><div><h1>Examinations</h1><p>All organisations · Read-only directory</p></div></div><div class="ex-card"><form method="GET" class="ex-grid"><label>Organisation<select name="tenant"><option value="">All organisations</option><?php foreach($organisations as $org) { ?><option value="{{ $org->id }}" {{ (string)request('tenant')===(string)$org->id?'selected':'' }}>{{ $org->name }}</option><?php } ?></select></label><label>Search<input name="q" value="{{ request('q') }}"></label><button class="ex-btn">Filter</button></form></div><div class="ex-card ex-table"><table><thead><tr><th>Organisation</th><th>Code</th><th>Title</th><th>Status</th><th>Action</th></tr></thead><tbody><?php foreach($rows as $r) { ?><tr><td>{{ $r->organisation }}</td><td>{{ $r->code }}</td><td>{{ $r->title }}</td><td>{{ ucfirst($r->status) }}</td><td><?php if(app(\App\Services\Authorization\AccessService::class)->isSuperAdmin(auth()->user())&&app(\App\Services\Authorization\AccessService::class)->platform(auth()->user(),'oversight.operate')&&app(\App\Services\Authorization\FeatureEntitlementService::class)->allows($r->tenant_id,'cbt.scheduled_exams')) { ?><a href="{{ route('super-admin.operational.cbt.exams.show',['tenantSlug'=>$r->slug,'exam'=>$r->id]) }}">Manage</a><?php } ?></td></tr><?php } ?></tbody></table>{{ $rows->links('pagination::simple-tailwind') }}</div>
@endsection
