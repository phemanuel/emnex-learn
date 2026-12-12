
@extends('layouts.eduvelis-admin')


@push('styles')

<link rel="stylesheet" href="{{ asset('css/eduvelis-catalog.css') }}">

@endpush


@section('title', 'Users')


@section('content')


@include('super-admin.catalog.feedback')

<div class="ev-page-heading"><div><span class="ev-eyebrow">ADMINISTRATION &amp; SECURITY</span><h1>Administrative users</h1><p>Manage administrative accounts and access. Candidate-only and student-only accounts are managed in their dedicated directories.</p></div><?php if (app(\App\Services\Authorization\AccessService::class)->isSuperAdmin(auth()->user())) { ?><a class="cat-primary" href="{{ route('super-admin.users.create') }}">+ Add user</a><?php } ?></div><form method="GET" class="cat-filter"><label>Search<input name="q" value="{{ $q }}"></label><button class="cat-secondary">Search</button></form><div class="ev-card ev-table-wrap"><table><thead><tr><th>Name</th><th>Email</th><th>Status</th><th>Actions</th></tr></thead><tbody><?php $__eduvelisEmpty1 = true; foreach ($rows as $user) { $__eduvelisEmpty1 = false; ?><tr><td>{{ $user->name }}</td><td>{{ $user->email }}</td><td><x-eduvelis.status :status="$user->status"/></td><td><?php if (app(\App\Services\Authorization\AccessService::class)->isSuperAdmin(auth()->user())) { ?><a class="cat-secondary" href="{{ route('super-admin.users.edit',$user) }}">Manage</a><?php if((int)$user->id!==(int)auth()->id()){ ?><a class="cat-secondary" href="{{ route('super-admin.users.reset-password',$user->id) }}">Reset password</a><?php } ?><?php } ?></td></tr><?php } if ($__eduvelisEmpty1) { ?><tr><td colspan="4">No administrative users found.</td></tr><?php } ?></tbody></table></div>
@include('super-admin.catalog.pagination',['pages'=>$rows])


@endsection

