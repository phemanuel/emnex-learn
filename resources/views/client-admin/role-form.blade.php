@extends('layouts.eduvelis-client')
@section('title', 'Configure role')
@section('content')
@include('super-admin.catalog.feedback')
<?php $ctx=app(\App\Services\Tenancy\TenantContext::class);$slug=$ctx->tenant()->slug;$access=app(\App\Services\Authorization\AccessService::class);$owner=$access->owner($ctx->membership()); ?>
<div class="ev-page-heading"><div><h1>{{ $model?'Edit role':'Create role' }}</h1><p>Only implemented, entitled and delegable tenant permissions are selectable.</p></div><a class="cat-secondary" href="{{ route('admin.roles.index',[$slug]) }}">Back</a></div><form class="ev-card client-panel cat-form" method="POST" action="{{ $model?route('admin.roles.update',[$slug,$model->id]):route('admin.roles.store',[$slug]) }}" id="tenant-role-form">
@csrf
<?php if($model){ ?>
@method('PUT')
<?php }else{ ?><label>Role code<input name="code" required maxlength="80" pattern="[a-z][a-z0-9_]*" value="{{ old('code') }}"></label><?php } ?>
<label>Role name<input name="name" required maxlength="150" value="{{ old('name',$model?->name) }}"></label><label>Description<textarea name="description" maxlength="1000">{{ old('description',$model?->description) }}</textarea></label><p class="cat-note">Assign admin.dashboard for administrative staff to access this workspace. Owner-only actions cannot be delegated. Existing unavailable grants are retained but remain ineffective until entitlement returns.</p><div class="ca-permission-toolbar"><input id="tenant-permission-search" type="search" placeholder="Search permissions"><button type="button" class="cat-secondary" id="tenant-permission-all">Select all visible</button><span id="tenant-permission-count" aria-live="polite"></span></div>
<?php foreach($permissions as $group=>$items){ ?><details class="client-feature-group ca-permission-group" open><summary>{{ str_replace(['_','.'],' ',$group) }}</summary><button type="button" class="cat-secondary ca-select-group">Toggle group</button><div class="ca-permissions"><?php foreach($items as $p){ ?><label class="cat-check ca-permission"><input type="checkbox" name="permissions[]" value="{{ $p->id }}" {{ in_array((string)$p->id,array_map('strval',(array)old('permissions',$selected)),true)?'checked':'' }}><span>{{ $p->name }}<small>{{ $p->code }}</small></span></label><?php } ?></div></details><?php } ?><button class="cat-primary">Save role</button></form>
@endsection
