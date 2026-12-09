@extends('layouts.eduvelis-admin')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/eduvelis-catalog.css') }}">
@endpush
@section('title','Dashboard')
@section('content')
@include('super-admin.catalog.feedback')
<?php
$staffAccess=app(\App\Services\Authorization\AccessService::class);
$staffAreas=[['Clients',['clients.view'],'clients.index'],['Client oversight',['oversight.view'],'oversight.index'],['Candidates',['oversight.view','oversight.candidates_view'],'candidates.index'],['Subscriptions',['subscriptions.view'],'subscriptions.index'],['Modules',['modules.view'],'modules.index'],['Features & pricing',['features.view'],'features.index'],['Users',['users.view'],'users.index'],['Roles',['roles.view'],'roles.index'],['Permissions',['permissions.view'],'permissions.index'],['Activity logs',['activity.view'],'activity-logs.index'],['Settings',['settings.view'],'settings.index']];
?>
<div class="ev-page-heading"><div><span class="ev-eyebrow">ADMINISTRATION &amp; SECURITY</span><h1>Welcome back, {{ auth()->user()->name }}</h1><p>Choose an authorised administration area.</p></div></div>
<div class="cat-cards">
<?php foreach ($staffAreas as [$areaLabel,$areaPermissions,$areaRoute]) { ?>
    <?php if (!\Illuminate\Support\Facades\Route::has('super-admin.'.$areaRoute)) continue; if (!collect($areaPermissions)->every(fn($code)=>$staffAccess->platform(auth()->user(),$code))) continue; ?>
    <article class="cat-module"><span class="cat-icon"><x-eduvelis.icon name="layers"/></span><h2>{{ $areaLabel }}</h2><a class="cat-primary cat-dark" href="{{ route('super-admin.'.$areaRoute) }}">Open {{ strtolower($areaLabel) }}</a></article>
<?php } ?>
</div>
@endsection
