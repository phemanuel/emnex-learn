
@extends('layouts.eduvelis-admin')


@push('styles')

<link rel="stylesheet" href="{{ asset('css/eduvelis-catalog.css') }}">

@endpush


@section('title', 'Module details')


@section('content')


@include('super-admin.catalog.feedback')

<div class="ev-page-heading"><div><h1>{{ $module->exists ? 'Edit module' : 'Create module' }}</h1><p>Module codes are permanent identifiers.</p></div><a class="ev-return-link cat-secondary" href="{{ route('super-admin.modules.index') }}">← Back to modules</a></div>
<form class="ev-card cat-form" method="POST" action="{{ $module->exists ? route('super-admin.modules.update',$module) : route('super-admin.modules.store') }}"><?php echo csrf_field(); ?> <?php if ($module->exists) { ?> <?php echo method_field('PUT'); ?> <?php } ?>
<div class="cat-fields"><label>Module name<input required name="name" value="{{ old('name',$module->name) }}" maxlength="150"></label><label>Module code<input name="code" value="{{ old('code',$module->code) }}" {{ $module->exists ? 'readonly' : 'required' }} placeholder="e.g. cbt"></label><label>Display order<input type="number" min="0" name="sort_order" value="{{ old('sort_order',$module->sort_order ?? 0) }}" required></label><label>Catalogue status<select name="is_active"><option value="1" <?php echo (old('is_active',$module->is_active ?? true)) ? 'selected' : ''; ?>>Active</option><option value="0" <?php echo (!old('is_active',$module->is_active ?? true)) ? 'selected' : ''; ?>>Inactive</option></select></label></div>
<label>Description<textarea name="description" rows="4">{{ old('description',$module->description) }}</textarea></label><p class="cat-note">Inactive modules should be excluded from new purchases by the subscription engine. Existing data is retained.</p><div class="cat-actions"><button class="cat-primary">Save module</button><a class="ev-return-link cat-secondary" href="{{ route('super-admin.modules.index') }}">← Cancel</a></div></form>

@endsection

