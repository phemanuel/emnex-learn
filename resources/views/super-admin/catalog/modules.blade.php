
@extends('layouts.eduvelis-admin')


@push('styles')

<link rel="stylesheet" href="{{ asset('css/eduvelis-catalog.css') }}">

@endpush


@section('title', 'Modules')


@section('content')


@include('super-admin.catalog.feedback')

<div class="ev-page-heading"><div><span class="ev-eyebrow">PRODUCT CATALOGUE</span><h1>Modules</h1><p>Organise the services available to your clients.</p></div><?php if (auth()->check() && app(\App\Services\Authorization\AccessService::class)->platform(auth()->user(), 'modules.create')) { ?><?php if (auth()->check() && app(\App\Services\Authorization\AccessService::class)->platform(auth()->user(), 'modules.toggle_status')) { ?><a class="cat-primary" href="{{ route('super-admin.modules.create') }}">+ Add module</a><?php } ?><?php } ?></div>
<form method="GET" class="cat-filter"><label>Search modules<input name="q" value="{{ $q }}" placeholder="Name or code"></label><button class="cat-secondary">Search</button><a class="cat-secondary" href="{{ route('super-admin.modules.index') }}">Reset</a></form>
<div class="cat-cards"><?php $__eduvelisEmpty1 = true; foreach ($modules as $module) { $__eduvelisEmpty1 = false; ?>
<article class="cat-module"><div class="cat-card-top"><span class="cat-icon"><x-eduvelis.icon :name="(['cbt'=>'exam','elearning'=>'book','commerce'=>'wallet','community'=>'users','branding'=>'settings'][$module->code] ?? 'layers')" /></span><x-eduvelis.status :status="$module->is_active ? 'active' : 'inactive'"/></div><h2>{{ $module->name }}</h2><code>{{ $module->code }}</code><p>{{ $module->description ?: 'No description provided.' }}</p><strong>{{ $module->features_count }} features</strong><div class="cat-actions"><?php if (auth()->check() && app(\App\Services\Authorization\AccessService::class)->platform(auth()->user(), 'features.view')) { ?><a class="cat-primary cat-dark" href="{{ route('super-admin.features.index',['module_id'=>$module->id]) }}">Manage features <x-eduvelis.icon name="chevron"/></a><?php } ?><?php if (auth()->check() && app(\App\Services\Authorization\AccessService::class)->platform(auth()->user(), 'modules.edit')) { ?><?php if (auth()->check() && app(\App\Services\Authorization\AccessService::class)->platform(auth()->user(), 'modules.toggle_status')) { ?><a class="cat-secondary" href="{{ route('super-admin.modules.edit',$module) }}">Edit</a><?php } ?><?php } ?></div></article>
<?php } if ($__eduvelisEmpty1) { ?><div class="ev-card ev-empty">No modules found.</div><?php } ?></div>

@include('super-admin.catalog.pagination',['pages'=>$modules])


@endsection

