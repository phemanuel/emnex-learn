@extends('layouts.eduvelis-client')
@section('title', 'Users')
@section('content')
@include('super-admin.catalog.feedback')
<?php $ctx=app(\App\Services\Tenancy\TenantContext::class);$slug=$ctx->tenant()->slug;$access=app(\App\Services\Authorization\AccessService::class);$owner=$access->owner($ctx->membership()); ?>
<div class="ev-page-heading"><div><span class="ev-eyebrow">ACCESS CONTROL</span><h1>Administrative users</h1><p>Manage organisation owners and administrative staff. Student and candidate accounts are managed in the Candidates module.</p></div><?php if($owner){ ?><a class="cat-primary" href="{{ route('admin.users.create',[$slug]) }}">Add user</a><?php } ?></div><form method="GET" class="cat-filter"><label>Search<input name="q" value="{{ $q }}" placeholder="Name or email"></label><button class="cat-secondary">Search</button></form><div class="ev-card client-panel client-table-wrap"><table class="client-table"><thead><tr><th>Name</th><th>Email</th><th>Roles</th><th>Membership</th><th>Action</th></tr></thead><tbody>
<?php foreach($rows as $row){$assigned=$assignments->get($row->id,collect()); ?><tr><td>{{ $row->name }}</td><td>{{ $row->email }}</td><td>{{ $assigned->pluck('name')->implode(', ') }}</td><td>{{ ucfirst($row->status) }}</td><td><?php if($owner&&!$assigned->contains('code','organisation_owner')){ ?><a class="cat-secondary" href="{{ route('admin.users.edit',[$slug,$row->id]) }}">Manage</a><a class="cat-secondary" href="{{ route('admin.users.reset-password',[$slug,$row->id]) }}">Reset password</a><?php } ?></td></tr><?php } ?>
</tbody></table><?php if($rows->isEmpty()){ ?><p>No administrative users found.</p><?php } ?></div>
@include('super-admin.catalog.pagination',['pages'=>$rows])
@endsection
