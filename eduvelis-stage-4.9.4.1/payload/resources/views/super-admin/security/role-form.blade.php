@extends('layouts.eduvelis-admin')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/eduvelis-catalog.css') }}">
<link rel="stylesheet" href="{{ asset('css/eduvelis-permissions.css') }}?v=4811">
@endpush
@section('title', 'Role details')
@section('content')
@include('super-admin.catalog.feedback')
<div class="ev-page-heading"><div><span class="ev-eyebrow">ADMINISTRATION &amp; SECURITY</span><h1>Platform role</h1><p>Assign implemented platform permissions. Client permissions belong to organisation roles.</p></div></div>
<form class="ev-card cat-form" method="POST" action="{{ $role->exists ? route('super-admin.roles.update',$role) : route('super-admin.roles.store') }}">
<?php echo csrf_field(); if ($role->exists) { echo method_field('PUT'); } ?>
<div class="cat-fields"><label>Name<input name="name" required maxlength="150" value="{{ old('name',$role->name) }}"></label><?php if(!$role->exists){ ?><label>Role code (automatic)<input data-role-code-preview readonly placeholder="Generated when you enter a name" value="{{ old('name') ? \App\Services\Authorization\RoleCode::base(old('name')) : '' }}"><small style="color:#000">A unique code is assigned when you save. No manual entry required.</small></label><?php }else{ ?><label>Role code<input readonly value="{{ $role->code }}"><small style="color:#000">The existing code stays unchanged if you rename this role.</small></label><?php } ?><label>Status<select name="is_active"><option value="1" <?php echo old('is_active',$role->is_active ?? true) ? 'selected' : ''; ?>>Active</option><option value="0" <?php echo !old('is_active',$role->is_active ?? true) ? 'selected' : ''; ?>>Inactive</option></select></label></div>
<label>Description<textarea name="description">{{ old('description',$role->description) }}</textarea></label>
<input type="hidden" name="permissions_form" value="1">
<div class="ep-toolbar"><label>Search permissions<input type="search" data-permission-search placeholder="Name or code"></label><span data-permission-total></span><button type="button" class="cat-secondary" data-select-all>Select all available</button></div>
<?php $chosen = (array)(old('permissions_form') ? old('permissions',[]) : $selected); ?>
<?php foreach ($permissions as $group => $items) { ?>
<details class="ep-group" open><summary>{{ ucfirst(str_replace('_',' ',$group)) }} <span data-group-count></span></summary>
<div class="ep-inner"><label class="ep-select"><input type="checkbox" data-group-select> Select available in group</label><div class="cat-options">
<?php foreach ($items as $p) { ?>
<label class="cat-check ep-item" data-search="{{ strtolower($p->name.' '.$p->code) }}"><input type="checkbox" name="permissions[]" value="{{ $p->id }}" <?php echo in_array($p->id,$chosen) ? 'checked' : ''; ?> <?php echo !$p->is_implemented ? 'disabled' : ''; ?>><span><strong>{{ $p->name }}</strong><small>{{ $p->code }}</small><?php if (!$p->is_implemented) { ?><small>Planned — unavailable</small><?php } ?></span></label>
<?php } ?>
</div></div></details>
<?php } ?>
<div class="cat-actions"><button class="cat-primary">Save role</button><a class="ev-return-link cat-secondary" href="{{ route('super-admin.roles.index') }}">← Cancel</a><a class="cat-secondary" href="{{ route('super-admin.permissions.index',['scope'=>'tenant']) }}">View client permission catalogue</a></div></form>
<script src="{{ asset('js/eduvelis-permissions.js') }}" defer></script>
<script defer src="{{ asset('js/eduvelis-role-code.js') }}"></script>
@endsection
