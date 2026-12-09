
@extends('layouts.eduvelis-admin')


@push('styles')

<link rel="stylesheet" href="{{ asset('css/eduvelis-catalog.css') }}">

@endpush


@section('title', 'Features & pricing')


@section('content')


@include('super-admin.catalog.feedback')

<div class="ev-page-heading"><div><span class="ev-eyebrow">PRODUCT CATALOGUE</span><h1>Features & pricing</h1><p>Manage individual capabilities and their subscription fees.</p></div><?php if (auth()->check() && app(\App\Services\Authorization\AccessService::class)->platform(auth()->user(), 'features.create')) { ?><?php if (auth()->check() && app(\App\Services\Authorization\AccessService::class)->platform(auth()->user(), 'features.dependencies')) { ?><?php if (auth()->check() && app(\App\Services\Authorization\AccessService::class)->platform(auth()->user(), 'features.toggle_status')) { ?><a class="cat-primary" href="{{ route('super-admin.features.create',['module_id'=>$filters['module_id'] ?? null]) }}">+ Add feature</a><?php } ?><?php } ?><?php } ?></div>
<form method="GET" class="cat-filter"><label>Search<input name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Name or code"></label><label>Module<select name="module_id"><option value="">All modules</option><?php foreach ($modules as $module) { ?><option value="{{ $module->id }}" <?php echo (($filters['module_id'] ?? null)==$module->id) ? 'selected' : ''; ?>>{{ $module->name }}</option><?php } ?></select></label><label>Status<select name="status"><option value="">All statuses</option><option value="active" <?php echo (($filters['status'] ?? '')==='active') ? 'selected' : ''; ?>>Active</option><option value="inactive" <?php echo (($filters['status'] ?? '')==='inactive') ? 'selected' : ''; ?>>Inactive</option></select></label><button class="cat-secondary">Filter</button><?php if (auth()->check() && app(\App\Services\Authorization\AccessService::class)->platform(auth()->user(), 'features.view')) { ?><a class="cat-secondary" href="{{ route('super-admin.features.index') }}">Reset</a><?php } ?></form>
<div class="ev-card ev-table-wrap"><table><thead><tr><th>Feature</th><th>Module</th><th>Monthly (NGN)</th><th>Annual (NGN)</th><th>Status</th><th>Actions</th></tr></thead><tbody><?php $__eduvelisEmpty1 = true; foreach ($features as $feature) { $__eduvelisEmpty1 = false; ?>
<?php
$monthly = $feature->featurePrices->where('currency','NGN')->where('billing_cycle','monthly')->sortByDesc('effective_at')->first();
$annual = $feature->featurePrices->where('currency','NGN')->where('billing_cycle','annual')->sortByDesc('effective_at')->first();
?>
<tr><td><strong>{{ $feature->name }}</strong><small>{{ $feature->code }}</small></td><td>{{ $feature->module->name }}</td><td><?php if (auth()->check() && app(\App\Services\Authorization\AccessService::class)->platform(auth()->user(), 'pricing.view')) { ?>{{ $monthly ? number_format($monthly->recurring_minor/100,2) : 'Not set' }}<?php } else { ?> — <?php } ?></td><td><?php if (auth()->check() && app(\App\Services\Authorization\AccessService::class)->platform(auth()->user(), 'pricing.view')) { ?>{{ $annual ? number_format($annual->recurring_minor/100,2) : 'Not set' }}<?php } else { ?> — <?php } ?></td><td><x-eduvelis.status :status="$feature->is_active && $feature->module->is_active ? 'active' : 'inactive'"/></td><td><div class="cat-actions"><?php if (auth()->check() && app(\App\Services\Authorization\AccessService::class)->platform(auth()->user(), 'features.edit')) { ?><?php if (auth()->check() && app(\App\Services\Authorization\AccessService::class)->platform(auth()->user(), 'features.dependencies')) { ?><?php if (auth()->check() && app(\App\Services\Authorization\AccessService::class)->platform(auth()->user(), 'features.toggle_status')) { ?><a class="cat-secondary" href="{{ route('super-admin.features.edit',$feature) }}">Edit</a><?php } ?><?php } ?><?php } ?><?php if (auth()->check() && app(\App\Services\Authorization\AccessService::class)->platform(auth()->user(), 'features.view')) { ?><?php if (auth()->check() && app(\App\Services\Authorization\AccessService::class)->platform(auth()->user(), 'pricing.view')) { ?><a class="cat-primary cat-dark" href="{{ route('super-admin.features.prices.index',$feature) }}">Pricing</a><?php } ?><?php } ?></div></td></tr>
<?php } if ($__eduvelisEmpty1) { ?><tr><td colspan="6" class="ev-empty">No features found.</td></tr><?php } ?></tbody></table></div>
@include('super-admin.catalog.pagination',['pages'=>$features])


@endsection

