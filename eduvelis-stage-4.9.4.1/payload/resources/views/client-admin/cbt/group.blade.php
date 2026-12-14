@extends(app(\App\Services\Tenancy\TenantContext::class)->layout())
@push('styles')
<?php if(app(\App\Services\Tenancy\TenantContext::class)->platformActor()!==null) { ?>
<link rel="stylesheet" href="{{ asset('css/eduvelis-catalog.css') }}">
<link rel="stylesheet" href="{{ asset('css/eduvelis-clients.css') }}">
<link rel="stylesheet" href="{{ asset('css/eduvelis-client-admin.css') }}">
<?php } ?>
@endpush
@section('title', 'Manage group')
@section('content')
@include('super-admin.catalog.feedback')
<?php $slug=app(\App\Services\Tenancy\TenantContext::class)->tenant()->slug; ?>
<div class="ev-page-heading"><div><h1>{{ $model->name }}</h1><p>Manage group details and candidate membership.</p></div><a class="ev-return-link cat-secondary" href="{{ route(app(\App\Services\Tenancy\TenantContext::class)->routeName('admin.cbt.groups.index'),[$slug]) }}">← Back</a></div>
<form class="ev-card client-panel cat-form" method="POST" action="{{ route(app(\App\Services\Tenancy\TenantContext::class)->routeName('admin.cbt.groups.update'),[$slug,$model->id]) }}">
@csrf
@method('PUT')
<label>Name<input name="name" required maxlength="150" value="{{ old('name',$model->name) }}"></label><label>Code<input name="code" required maxlength="80" pattern="[A-Za-z0-9_-]+" value="{{ old('code',$model->code) }}"></label><label>Description<textarea name="description" maxlength="1000">{{ old('description',$model->description) }}</textarea></label><button class="cat-primary">Save group</button></form>
<h2>Group members</h2><form method="GET" class="cat-filter"><label>Search<input name="q" value="{{ $filters['q']??'' }}"></label><button class="cat-secondary">Search</button></form>
<form class="ev-card client-panel cat-form" method="POST" action="{{ route(app(\App\Services\Tenancy\TenantContext::class)->routeName('admin.cbt.groups.members'),[$slug,$model->id]) }}">
@csrf
@method('PUT')
<p class="cat-note">Save your selections on this page before moving to the next page. Other pages are not changed.</p>
<?php foreach($rows as $row){ ?><input type="hidden" name="visible[]" value="{{ $row->id }}"><label class="cat-check"><input type="checkbox" name="selected[]" value="{{ $row->id }}" {{ in_array((int)$row->id,$selected,true)?'checked':'' }}> {{ $row->candidate_number }} — {{ $row->name }} ({{ $row->status }})</label><?php } ?>
<?php if(!$rows->isEmpty()){ ?><button class="cat-primary">Save page membership</button><?php }else{ ?><p>No candidates found.</p><?php } ?></form>
@include('super-admin.catalog.pagination',['pages'=>$rows])
@endsection
