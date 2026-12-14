
@extends('layouts.eduvelis-admin')


@push('styles')

<link rel="stylesheet" href="{{ asset('css/eduvelis-catalog.css') }}">

@endpush


@section('title', 'Feature details')


@section('content')


@include('super-admin.catalog.feedback')

<div class="ev-page-heading"><div><h1>{{ $feature->exists ? 'Edit feature' : 'Create feature' }}</h1><p>Define a capability and its prerequisite features.</p></div><div class="cat-actions"><?php if (auth()->check() && app(\App\Services\Authorization\AccessService::class)->platform(auth()->user(), 'features.view')) { ?><a class="ev-return-link cat-secondary" href="{{ route('super-admin.features.index') }}">← Back to features</a><?php } ?><?php if ($feature->exists) { ?><?php if (auth()->check() && app(\App\Services\Authorization\AccessService::class)->platform(auth()->user(), 'features.view')) { ?><?php if (auth()->check() && app(\App\Services\Authorization\AccessService::class)->platform(auth()->user(), 'pricing.view')) { ?><a class="cat-primary" href="{{ route('super-admin.features.prices.index',$feature) }}">Manage pricing</a><?php } ?><?php } ?><?php } ?></div></div>
<form class="ev-card cat-form" method="POST" action="{{ $feature->exists ? route('super-admin.features.update',$feature) : route('super-admin.features.store') }}"><?php echo csrf_field(); ?> <?php if ($feature->exists) { ?> <?php echo method_field('PUT'); ?> <?php } ?>
<div class="cat-fields"><label>Feature name<input name="name" required maxlength="150" value="{{ old('name',$feature->name) }}"></label><label>Module<select name="module_id" required <?php echo ($feature->exists) ? 'disabled' : ''; ?>><?php foreach ($modules as $module) { ?><option value="{{ $module->id }}" <?php echo (old('module_id',$feature->module_id)==$module->id) ? 'selected' : ''; ?>>{{ $module->name }}</option><?php } ?></select></label><label>Feature code<input name="code" value="{{ old('code',$feature->code) }}" {{ $feature->exists ? 'readonly' : 'required' }} placeholder="cbt.example"></label><label>Display order<input name="sort_order" type="number" min="0" required value="{{ old('sort_order',$feature->sort_order ?? 0) }}"></label><label>Icon identifier<input name="icon" value="{{ old('icon',$feature->icon) }}" placeholder="layers"></label><label>Usage unit (optional)<input name="unit" value="{{ old('unit',$feature->unit) }}" placeholder="candidates"></label><label>Default usage limit (optional)<input type="number" min="1" max="1000000000" name="default_limit" value="{{ old('default_limit',$feature->default_limit) }}" placeholder="Unlimited if blank"></label><label>Catalogue status<select name="is_active"><option value="1" <?php echo (old('is_active',$feature->is_active ?? true)) ? 'selected' : ''; ?>>Active</option><option value="0" <?php echo (!old('is_active',$feature->is_active ?? true)) ? 'selected' : ''; ?>>Inactive</option></select></label><label>Required feature flag<select name="is_required"><option value="0" <?php echo (!old('is_required',$feature->is_required ?? false)) ? 'selected' : ''; ?>>Optional</option><option value="1" <?php echo (old('is_required',$feature->is_required ?? false)) ? 'selected' : ''; ?>>Required</option></select></label></div>
<label>Description<textarea name="description" rows="3">{{ old('description',$feature->description) }}</textarea></label>
<fieldset class="cat-dependencies"><legend>Prerequisite features</legend><p class="cat-note">Selected prerequisites will be included during client configuration. Circular dependencies are rejected.</p><input type="hidden" name="dependency_form" value="1"><div class="cat-options"><?php $__eduvelisEmpty1 = true; foreach ($options as $option) { $__eduvelisEmpty1 = false; ?><label class="cat-check"><input type="checkbox" name="dependencies[]" value="{{ $option->id }}" <?php echo (in_array($option->id,old('dependency_form') ? old('dependencies',[]) : $selected)) ? 'checked' : ''; ?>><span><strong>{{ $option->name }}</strong><small>{{ $option->code }}{{ $option->is_active ? '' : ' · Inactive' }}</small></span></label><?php } if ($__eduvelisEmpty1) { ?><p>No prerequisite options available.</p><?php } ?></div></fieldset><div class="cat-actions"><button class="cat-primary">Save feature</button><?php if (auth()->check() && app(\App\Services\Authorization\AccessService::class)->platform(auth()->user(), 'features.view')) { ?><a class="ev-return-link cat-secondary" href="{{ route('super-admin.features.index') }}">← Cancel</a><?php } ?></div></form>

@endsection

