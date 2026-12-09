@extends('layouts.eduvelis-admin')
@section('title','Subscriptions')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/eduvelis-catalog.css') }}">
<link rel="stylesheet" href="{{ asset('css/eduvelis-clients.css') }}">
@endpush
@section('content')
@include('super-admin.catalog.feedback')
<div class="ev-page-heading"><div><span class="ev-eyebrow">BILLING</span><h1>Subscriptions</h1><p>Review current and historical agreements.</p></div></div>
<form method="GET" class="cat-filter"><label>Status<select name="status"><option value="">All statuses</option><?php foreach (['active','expired','cancelled','draft','superseded'] as $status) { ?><option value="{{ $status }}" {{ ($filters['status']??'')===$status?'selected':'' }}>{{ ucfirst($status) }}</option><?php } ?></select></label><button class="cat-secondary">Filter</button></form>
<div class="cat-cards">
    <?php foreach ($rows as $subscription) { ?><article class="cat-module"><div class="cat-card-top"><span class="cat-icon"><x-eduvelis.icon name="credit"/></span><x-eduvelis.status :status="$subscription->status==='active' && $subscription->current_period_end?->isPast()?'expired':$subscription->status"/></div><h2>{{ $subscription->tenant->name }}</h2><p>{{ ucfirst($subscription->billing_cycle) }} · {{ $subscription->currency }}</p><p>Ends {{ $subscription->current_period_end?->format('d M Y')??'—' }}</p><div class="cat-actions"><a class="cat-primary cat-dark" href="{{ route('super-admin.subscriptions.show',$subscription) }}">View subscription</a></div></article><?php } ?>
    <?php if ($rows->isEmpty()) { ?><div class="ev-card ev-empty">No subscriptions found.</div><?php } ?>
</div>
@include('super-admin.catalog.pagination',['pages'=>$rows])
@endsection
