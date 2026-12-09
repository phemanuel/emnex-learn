
@extends('layouts.eduvelis-admin')


@push('styles')

<link rel="stylesheet" href="{{ asset('css/eduvelis-catalog.css') }}">

@endpush


@section('title', 'Dashboard')


@section('content')


@include('super-admin.catalog.feedback')

<div class="ev-page-heading"><div><span class="ev-eyebrow">ADMINISTRATION &amp; SECURITY</span><h1>Welcome back, {{ auth()->user()->name }}</h1><p>Choose an authorised administration area.</p></div></div><div class="cat-cards"><?php foreach ([['Clients','clients.view','clients.index'],['Subscriptions','subscriptions.view','subscriptions.index'],['Modules','modules.view','modules.index'],['Features & pricing','features.view','features.index'],['Users','users.view','users.index'],['Roles','roles.view','roles.index'],['Permissions','permissions.view','permissions.index'],['Activity logs','activity.view','activity-logs.index']] as [$label,$code,$route]) { ?><?php if (auth()->check() && app(\App\Services\Authorization\AccessService::class)->platform(auth()->user(), $code)) { ?><article class="cat-module"><span class="cat-icon"><x-eduvelis.icon name="layers"/></span><h2>{{ $label }}</h2><a class="cat-primary cat-dark" href="{{ route('super-admin.'.$route) }}">Open {{ strtolower($label) }}</a></article><?php } ?> <?php } ?></div>

@endsection

