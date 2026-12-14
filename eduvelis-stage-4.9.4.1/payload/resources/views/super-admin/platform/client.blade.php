@extends('layouts.eduvelis-admin')
@section('title','Client oversight')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/eduvelis-catalog.css') }}">
<link rel="stylesheet" href="{{ asset('css/eduvelis-platform.css') }}?v=4811">
@endpush
@section('content')
<?php $access=app(\App\Services\Authorization\AccessService::class); $user=auth()->user(); ?>
<div class="ev-page-heading"><div><span class="ev-eyebrow">PLATFORM OVERSIGHT</span><h1>{{ $tenant->name }}</h1><p>{{ $tenant->slug }} · {{ ucfirst($tenant->status) }} · Read-only oversight</p></div><a class="ev-return-link cat-secondary" href="{{ route('super-admin.oversight.index') }}">← All organisations</a></div>
<div class="ep-grid">
<?php foreach ($counts as $label=>$count) { ?>
<article class="ep-tile"><h2>{{ $label }}</h2><strong class="ep-number">{{ number_format($count) }}</strong>
<?php if ($label==='Candidates') { ?><?php if($hasCandidates && $access->isSuperAdmin($user) && $access->platform($user,'oversight.operate')) { ?><a class="cat-primary" href="{{ route('super-admin.operational.cbt.candidates.index',[$tenant->slug]) }}">Manage candidates</a><?php } ?><dl class="ev-metric-grid ev-metric-compact"><div><dt>Active candidates</dt><dd>{{ number_format($activeCandidates) }}</dd></div></dl><p>Feature entitlement: {{ $hasCandidates?'Active':'Unavailable' }}</p><?php if ($access->platform($user,'oversight.candidates_view')) { ?><a class="cat-primary cat-dark" href="{{ route('super-admin.candidates.index',['tenant'=>$tenant->id]) }}">View candidates</a><?php } ?><?php } ?>
<?php if ($label==='Activity records' && $access->platform($user,'activity.view')) { ?><a class="cat-primary cat-dark" href="{{ route('super-admin.activity-logs.index',['scope'=>'tenant','tenant'=>$tenant->id]) }}">View activity logs</a><?php } ?>
</article>
<?php } ?>
</div>
<section class="ev-card ep-panel"><h2>Client administration</h2><p>Statistics include stored historical records. Unimplemented modules have no operational links. Operational management is available to authorised Super Admins when the feature is active.</p><?php if ($access->platform($user,'clients.view')) { ?><a class="cat-secondary" href="{{ route('super-admin.clients.show',$tenant) }}">Open client details and subscriptions</a><?php } ?></section>
@endsection
