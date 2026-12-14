@extends('layouts.eduvelis-client')
@section('title', 'Manage user')
@section('content')
@include('super-admin.catalog.feedback')
<?php $ctx=app(\App\Services\Tenancy\TenantContext::class);$slug=$ctx->tenant()->slug;$access=app(\App\Services\Authorization\AccessService::class);$owner=$access->owner($ctx->membership()); ?>
<div class="ev-page-heading"><div><h1>{{ $target?'Manage membership':'Add organisation user' }}</h1><p>Changes apply only within this organisation.</p></div><a class="ev-return-link cat-secondary" href="{{ route('admin.users.index',[$slug]) }}">← Staff users</a></div><form class="ev-card client-panel cat-form" method="POST" action="{{ $target?route('admin.users.update',[$slug,$target->id]):route('admin.users.store',[$slug]) }}">
@csrf
<?php if($target){ ?>
@method('PUT')
<p>{{ $user->name }} · {{ $user->email }}</p><label>Membership status<select name="status"><?php foreach(['active','inactive','suspended'] as $status){ ?><option value="{{ $status }}" {{ old('status',$target->status)===$status?'selected':'' }}>{{ ucfirst($status) }}</option><?php } ?></select></label>
<?php }else{ ?><label>Name<input name="name" required maxlength="150" value="{{ old('name') }}"></label><label>Email<input name="email" type="email" required maxlength="255" value="{{ old('email') }}"></label><p class="cat-note">Use a new email address for this staff account.</p>
@include('components.eduvelis.staff-password-setup')
<?php } ?>
<h2>Assign roles</h2><?php foreach($roles as $role){ ?><label class="cat-check"><input type="checkbox" name="roles[]" value="{{ $role->id }}" {{ in_array((string)$role->id,array_map('strval',(array)old('roles',$selected)),true)?'checked':'' }}> {{ $role->name }}</label><?php } ?>
<?php if($roles->isEmpty()){ ?><p>Create a custom role first.</p><?php } ?><button class="cat-primary" {{ $roles->isEmpty()?'disabled':'' }}>Save membership</button></form>
@endsection
