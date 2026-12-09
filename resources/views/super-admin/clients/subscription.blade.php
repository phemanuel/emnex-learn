@extends('layouts.eduvelis-admin')
@section('title','Subscription details')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/eduvelis-catalog.css') }}">
<link rel="stylesheet" href="{{ asset('css/eduvelis-clients.css') }}">
@endpush
@section('content')
@include('super-admin.catalog.feedback')
<?php
$money=static function($minor){$n=(int)$minor;return '₦'.number_format(intdiv($n,100),0,'.',',').'.'.str_pad((string)($n%100),2,'0',STR_PAD_LEFT);};
$recurring=$items->sum(fn($item)=>(int)$item->recurring_minor*(int)$item->quantity);
$setup=$items->sum(fn($item)=>(int)$item->setup_minor*(int)$item->quantity);
$access=app(\App\Services\Authorization\AccessService::class);
?>
<div class="ev-page-heading"><div><span class="ev-eyebrow">SUBSCRIPTION #{{ $subscription->id }}</span><h1>{{ $subscription->tenant->name }}</h1><p>{{ ucfirst($subscription->billing_cycle) }} agreement · {{ $subscription->currency }}</p></div><a class="cat-secondary" href="{{ route('super-admin.subscriptions.index') }}">All subscriptions</a></div>
<section class="ev-card client-panel"><h2>Subscription period</h2><x-eduvelis.status :status="$subscription->status==='active' && $subscription->current_period_end?->isPast()?'expired':$subscription->status"/><dl class="client-dl"><dt>Start</dt><dd>{{ $subscription->current_period_start?->format('d M Y H:i')??'—' }}</dd><dt>End (exclusive)</dt><dd>{{ $subscription->current_period_end?->format('d M Y H:i')??'—' }}</dd></dl><p class="cat-note">Manual activation is not proof of payment. Amounts below are historical price snapshots.</p></section>
<section class="ev-card client-panel client-section"><h2>Subscribed features</h2><div class="client-table-wrap"><table class="client-table"><thead><tr><th>Feature</th><th>Quantity</th><th>Recurring</th><th>Setup</th></tr></thead><tbody>
<?php foreach ($items as $item) { ?><tr><td>{{ $item->feature_name }}</td><td>{{ $item->quantity }}</td><td>{{ $money($item->recurring_minor*$item->quantity) }}</td><td>{{ $money($item->setup_minor*$item->quantity) }}</td></tr><?php } ?>
</tbody></table></div><div class="client-totals"><div>Recurring total <strong>{{ $money($recurring) }}</strong></div><div>Initial setup total <strong>{{ $money($setup) }}</strong></div><div class="client-grand">Initial agreement total <strong>{{ $money($recurring+$setup) }}</strong></div></div></section>
<?php if ($subscription->status==='active' && $access->platform(auth()->user(),'subscriptions.cancel')) { ?>
<section class="ev-card client-panel client-section"><h2>Cancel subscription</h2><p class="cat-note">Cancels access immediately; does not issue a refund or delete historical records.</p><form method="POST" class="cat-form" action="{{ route('super-admin.subscriptions.cancel',$subscription) }}">
@csrf
@method('PATCH')
<label class="cat-check"><input type="checkbox" required name="confirm" value="1"> Confirm cancellation</label><button class="cat-secondary">Cancel subscription</button></form></section>
<?php } ?>
<?php $latest=!\Illuminate\Support\Facades\DB::table('subscriptions')->where('tenant_id',$subscription->tenant_id)->where('id','>',$subscription->id)->exists(); ?>
<?php if ($latest && $subscription->current_period_end && in_array($subscription->status,['active','expired'],true)) { $mode=$subscription->current_period_end->isFuture()?'modify':'renew'; ?>
<?php if ($access->platform(auth()->user(),'subscriptions.'.$mode)) { ?>
<section class="ev-card client-panel client-section"><h2>{{ ucfirst($mode) }} subscription</h2><p>Review a new agreement at current catalogue prices.</p><a class="cat-primary" href="{{ route('super-admin.subscriptions.'.$mode.'.form',$subscription) }}">{{ ucfirst($mode) }} agreement</a></section>
<?php } } ?>
@endsection
