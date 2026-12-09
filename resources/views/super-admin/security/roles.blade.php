
@extends('layouts.eduvelis-admin')


@push('styles')

<link rel="stylesheet" href="{{ asset('css/eduvelis-catalog.css') }}">

@endpush


@section('title', 'Roles')


@section('content')


@include('super-admin.catalog.feedback')

<div class="ev-page-heading"><div><span class="ev-eyebrow">ADMINISTRATION &amp; SECURITY</span><h1>Platform roles</h1><p>Configure access to platform capabilities.</p></div><?php if (app(\App\Services\Authorization\AccessService::class)->isSuperAdmin(auth()->user())) { ?><a class="cat-primary" href="{{ route('super-admin.roles.create') }}">+ Add role</a><?php } ?></div><div class="cat-cards"><?php $__eduvelisEmpty1 = true; foreach ($rows as $role) { $__eduvelisEmpty1 = false; ?><article class="cat-module"><div class="cat-card-top"><span class="cat-icon"><x-eduvelis.icon name="users"/></span><x-eduvelis.status :status="$role->is_active ? 'active' : 'inactive'"/></div><h2>{{ $role->name }}</h2><code>{{ $role->code }}</code><p>{{ $role->description ?? 'Platform access role' }}</p><?php if (app(\App\Services\Authorization\AccessService::class)->isSuperAdmin(auth()->user())) { ?><?php if ($role->code !== 'super_admin') { ?><a class="cat-primary cat-dark" href="{{ route('super-admin.roles.edit',$role->id) }}">Manage permissions</a><?php } else { ?><p>Protected system role · Full access</p><?php } ?> <?php } ?></article><?php } if ($__eduvelisEmpty1) { ?><p>No roles available.</p><?php } ?></div>
@include('super-admin.catalog.pagination',['pages'=>$rows])


@endsection

