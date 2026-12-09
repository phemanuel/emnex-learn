@extends('layouts.eduvelis-admin')
@section('title','Clients')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/eduvelis-catalog.css') }}">
<link rel="stylesheet" href="{{ asset('css/eduvelis-clients.css') }}">
@endpush
@section('content')
@include('super-admin.catalog.feedback')
<?php $access=app(\App\Services\Authorization\AccessService::class); $user=auth()->user(); ?>
<div class="ev-page-heading"><div><span class="ev-eyebrow">PLATFORM MANAGEMENT</span><h1>Clients</h1><p>Manage organisations and their workspaces.</p></div>
<?php if ($access->isSuperAdmin($user) && $access->platform($user,'clients.create') && $access->platform($user,'clients.memberships') && $access->platform($user,'subscriptions.create')) { ?><a class="cat-primary" href="{{ route('super-admin.clients.create') }}">+ Create client</a><?php } ?></div>
<form class="cat-filter" method="GET"><label>Search<input name="q" value="{{ $filters['q']??'' }}" placeholder="Organisation name or slug"></label><label>Status<select name="status"><option value="">All statuses</option><?php foreach (['active','suspended','inactive'] as $status) { ?><option value="{{ $status }}" {{ ($filters['status']??'')===$status?'selected':'' }}>{{ ucfirst($status) }}</option><?php } ?></select></label><button class="cat-secondary">Filter</button><a class="cat-secondary" href="{{ route('super-admin.clients.index') }}">Reset</a></form>
<div class="cat-cards">
    <?php foreach ($rows as $tenant) { ?>
        <article class="cat-module"><div class="cat-card-top"><span class="cat-icon"><x-eduvelis.icon name="building"/></span><x-eduvelis.status :status="$tenant->status"/></div><h2>{{ $tenant->name }}</h2><code>{{ $tenant->slug }}</code><p>{{ ucfirst(str_replace('_',' ',$tenant->settings['organisation_type']??'Organisation')) }}</p><strong>{{ $tenant->tenant_memberships_count }} members</strong><div class="cat-actions"><a class="cat-primary cat-dark" href="{{ route('super-admin.clients.show',$tenant) }}">Manage client</a></div></article>
    <?php } ?>
    <?php if ($rows->isEmpty()) { ?><div class="ev-card ev-empty">No clients match your search.</div><?php } ?>
</div>
@include('super-admin.catalog.pagination',['pages'=>$rows])
@endsection
