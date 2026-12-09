
@extends('layouts.eduvelis-admin')


@push('styles')

<link rel="stylesheet" href="{{ asset('css/eduvelis-catalog.css') }}">

@endpush


@section('title', 'User details')


@section('content')


@include('super-admin.catalog.feedback')

<div class="ev-page-heading"><div><span class="ev-eyebrow">ADMINISTRATION &amp; SECURITY</span><h1>User details</h1><p>Manage account status and platform roles.</p></div></div><form class="ev-card cat-form" method="POST" action="{{ $user->exists ? route('super-admin.users.update',$user) : route('super-admin.users.store') }}"><?php echo csrf_field(); ?> <?php if ($user->exists) { ?> <?php echo method_field('PUT'); ?> <?php } ?>
<div class="cat-fields"><label>Name<input name="name" required value="{{ old('name',$user->name) }}"></label><label>Email<input type="email" name="email" required value="{{ old('email',$user->email) }}"></label><?php if(!$user->exists){ ?><label>Password ({{ $user->exists ? 'leave blank to retain' : 'minimum 12 characters' }})<input name="password" type="password" autocomplete="new-password" {{ $user->exists ? '' : 'required' }}></label><label>Confirm password<input name="password_confirmation" type="password" autocomplete="new-password"></label><?php } ?><label>Status<select name="status"><?php foreach (['active','inactive','suspended'] as $status) { ?><option <?php echo (old('status',$user->status ?? 'active')===$status) ? 'selected' : ''; ?> value="{{ $status }}">{{ ucfirst($status) }}</option><?php } ?></select></label></div><fieldset class="cat-dependencies"><legend>Platform roles</legend><input type="hidden" name="roles_form" value="1"><div class="cat-options"><?php foreach ($roles as $role) { ?><label class="cat-check"><input type="checkbox" name="roles[]" value="{{ $role->id }}" <?php echo (in_array($role->id,old('roles_form')?old('roles',[]):$selected)) ? 'checked' : ''; ?>><span>{{ $role->name }}</span></label><?php } ?></div></fieldset><div class="cat-actions"><button class="cat-primary">Save user</button><a class="cat-secondary" href="{{ route('super-admin.users.index') }}">Cancel</a></div></form>

@endsection

