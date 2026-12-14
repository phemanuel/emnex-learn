@extends('layouts.eduvelis-admin')
@section('title','Client oversight')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/eduvelis-catalog.css') }}">
<link rel="stylesheet" href="{{ asset('css/eduvelis-platform.css') }}?v=4811">
@endpush
@section('content')
<?php $access=app(\App\Services\Authorization\AccessService::class); ?>
<div class="ev-page-heading"><div><span class="ev-eyebrow">PLATFORM OVERSIGHT</span><h1>Client oversight</h1><p>Read-only operational statistics across organisations.</p></div><?php if ($access->platform(auth()->user(),'oversight.candidates_view')) { ?><a class="cat-primary cat-dark" href="{{ route('super-admin.candidates.index') }}">Candidate directory</a><?php } ?></div>
<form class="ep-filters cat-form" method="GET"><label>Search<input name="q" value="{{ $filters['q']??'' }}" placeholder="Name or workspace slug"></label><label>Status<select name="status"><option value="">All statuses</option><?php foreach (['active','suspended','inactive'] as $status) { ?><option value="{{ $status }}" {{ ($filters['status']??'')===$status?'selected':'' }}>{{ ucfirst($status) }}</option><?php } ?></select></label><button class="cat-primary">Filter</button></form>
<div class="ep-grid">
<?php foreach ($rows as $row) { ?>
<article class="ep-tile"><span class="cat-icon"><x-eduvelis.icon name="building"/></span><h2>{{ $row->name }}</h2><p>{{ $row->slug }} · {{ ucfirst($row->status) }}</p><dl class="ev-metric-grid ev-metric-compact"><div><dt>Candidates</dt><dd>{{ number_format($row->candidate_count) }}</dd></div><div><dt>Active memberships</dt><dd>{{ number_format($row->member_count) }}</dd></div></dl><a class="cat-primary cat-dark" href="{{ route('super-admin.oversight.show',$row->id) }}">View oversight</a></article>
<?php } ?>
</div>
<?php if ($rows->isEmpty()) { ?><p class="ev-card ep-panel">No organisations match your filters.</p><?php } ?>
@include('super-admin.platform.pagination',['pages'=>$rows])
@endsection
