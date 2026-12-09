@extends('layouts.eduvelis-client')
@section('title', 'Roles & permissions')
@section('content')
@include('super-admin.catalog.feedback')
<?php $ctx=app(\App\Services\Tenancy\TenantContext::class);$slug=$ctx->tenant()->slug;$access=app(\App\Services\Authorization\AccessService::class);$owner=$access->owner($ctx->membership()); ?>
<div class="ev-page-heading"><div><h1>Organisation roles</h1><p>Assign permissions from your subscribed and implemented features.</p></div><?php if($owner){ ?><a class="cat-primary" href="{{ route('admin.roles.create',[$slug]) }}">Create role</a><?php } ?></div><div class="ca-grid"><?php foreach($rows as $role){ ?><article class="ca-tile"><span class="cat-icon"><x-eduvelis.icon name="users"/></span><h2>{{ $role->name }}</h2><p>{{ $role->description??$role->code }}</p><?php if($role->code==='organisation_owner'){ ?><small>Protected owner role · all eligible tenant permissions</small><?php }elseif($owner){ ?><a class="cat-primary cat-dark" href="{{ route('admin.roles.edit',[$slug,$role->id]) }}">Manage permissions</a><?php } ?></article><?php } ?></div>
@include('super-admin.catalog.pagination',['pages'=>$rows])
@endsection
