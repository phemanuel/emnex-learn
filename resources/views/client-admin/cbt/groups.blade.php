@extends(app(\App\Services\Tenancy\TenantContext::class)->layout())
@push('styles')
<?php if(app(\App\Services\Tenancy\TenantContext::class)->platformActor()!==null) { ?>
<link rel="stylesheet" href="{{ asset('css/eduvelis-catalog.css') }}">
<link rel="stylesheet" href="{{ asset('css/eduvelis-clients.css') }}">
<link rel="stylesheet" href="{{ asset('css/eduvelis-client-admin.css') }}">
<?php } ?>
@endpush
@section('title', 'Candidate groups')
@section('content')
@include('super-admin.catalog.feedback')
<?php $slug=app(\App\Services\Tenancy\TenantContext::class)->tenant()->slug; ?>
<div class="ev-page-heading"><div><h1>Candidate groups</h1><p>Organise candidates into classes, batches or examination groups.</p></div><a class="ev-return-link cat-secondary" href="{{ route(app(\App\Services\Tenancy\TenantContext::class)->routeName('admin.cbt.candidates.index'),[$slug]) }}">← Back to candidates</a></div>
<form class="ev-card client-panel cat-form" method="POST" action="{{ route(app(\App\Services\Tenancy\TenantContext::class)->routeName('admin.cbt.groups.store'),[$slug]) }}">
@csrf
<h2>Create group</h2><label>Name<input name="name" required maxlength="150" value="{{ old('name') }}"></label><label>Code<input name="code" required maxlength="80" pattern="[A-Za-z0-9_-]+" value="{{ old('code') }}"></label><label>Description<textarea name="description" maxlength="1000">{{ old('description') }}</textarea></label><button class="cat-primary">Create group</button></form>
<div class="ca-grid"><?php foreach($rows as $group){ ?><article class="ca-tile"><span class="cat-icon"><x-eduvelis.icon name="users"/></span><h2>{{ $group->name }}</h2><small>{{ $group->code }}</small><p>{{ $group->description }}</p><a class="cat-primary cat-dark" href="{{ route(app(\App\Services\Tenancy\TenantContext::class)->routeName('admin.cbt.groups.show'),[$slug,$group->id]) }}">Manage group</a></article><?php } ?></div>
@include('super-admin.catalog.pagination',['pages'=>$rows])
@endsection
