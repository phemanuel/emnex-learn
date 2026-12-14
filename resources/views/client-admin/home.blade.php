@extends('layouts.eduvelis-client')
@section('title', 'Dashboard')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/eduvelis-platform.css') }}?v=4811">
@endpush
@section('content')
@include('super-admin.catalog.feedback')
<?php $platformInfo=app(\App\Services\Platform\PlatformSettings::class)->get(); ?>
<?php if ($platformInfo['announcement']!=='') { ?><section class="ev-card ep-panel"><h2>Platform announcement</h2><p class="ep-announcement">{{ $platformInfo['announcement'] }}</p></section><?php } ?>
<?php if ($platformInfo['support_email']!=='' || $platformInfo['support_phone']!=='') { ?><section class="ev-card ep-panel"><h2>Eduvelis support</h2><p class="ep-support">{{ $platformInfo['support_email'] }} {{ $platformInfo['support_phone'] }}</p></section><?php } ?>
<div class="ev-page-heading"><div><span class="ev-eyebrow">ORGANISATION WORKSPACE</span><h1>{{ $tenant->name }}</h1><p>Manage your authorised education services.</p></div></div><section class="ev-welcome"><div><h2>Welcome back, {{ auth()->user()->name }}</h2><p>Your workspace is configured for your organisation.</p></div><div class="ev-welcome-mark"><x-eduvelis.icon name="brand"/></div></section>
<?php if($staffCount!==null){ ?><div class="ev-card client-panel client-section"><dl class="ev-metric-grid ev-metric-compact"><div><dt>Active administrative memberships</dt><dd>{{ $staffCount }}</dd></div></dl></div><?php } ?>
<?php if($subscription){ ?><section class="ev-card client-panel client-section"><h2>Subscription</h2><p>{{ ucfirst($subscription->status==='active' && \Illuminate\Support\Carbon::parse($subscription->current_period_end)->lte(now())?'expired':$subscription->status) }} · {{ ucfirst($subscription->billing_cycle) }} · period ends {{ $subscription->current_period_end }}</p><p class="cat-note">Feature availability depends on the active subscription. Contact Eduvelis administration to renew or change your agreement.</p></section><?php } ?>
<h2 class="client-section">Your administration areas</h2><div class="ca-grid">
<?php foreach($groups as $group=>$links){foreach($links as $link){if($link['route']==='admin.dashboard')continue; ?>
<article class="ca-tile"><span class="cat-icon"><x-eduvelis.icon :name="$link['icon']"/></span><h2>{{ $link['label'] }}</h2><p>{{ $group }}</p><a class="cat-primary cat-dark" href="{{ route($link['route'],['tenantSlug'=>$tenant->slug]) }}">Open {{ strtolower($link['label']) }}</a></article>
<?php }} ?></div>
<?php if(app(\App\Services\Authorization\AccessService::class)->owner(app(\App\Services\Tenancy\TenantContext::class)->membership())){ ?>
<section class="ev-card client-panel client-section"><h2>Subscribed features</h2><p class="cat-note">Purchased features appear here. Their navigation links become available only when their application routes and permissions are implemented.</p>
<?php foreach($features as $module=>$items){ ?><h3>{{ $module }}</h3><div class="ca-grid"><?php foreach($items as $item){ ?><div class="ca-feature">{{ $item->name }}</div><?php } ?></div><?php } ?>
<?php if($features->isEmpty()){ ?><p>No currently entitled features.</p><?php } ?></section><?php } ?>
@endsection
