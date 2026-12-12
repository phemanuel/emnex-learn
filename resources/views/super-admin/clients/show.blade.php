@extends('layouts.eduvelis-admin')
@section('title','Client details')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/eduvelis-catalog.css') }}">
<link rel="stylesheet" href="{{ asset('css/eduvelis-clients.css') }}">
@endpush
@section('content')
@include('super-admin.catalog.feedback')
<?php $access=app(\App\Services\Authorization\AccessService::class); $user=auth()->user(); ?>
<div class="ev-page-heading"><div><span class="ev-eyebrow">CLIENT MANAGEMENT</span><h1>{{ $tenant->name }}</h1><p>{{ $tenant->slug }} · {{ $tenant->currency }}</p></div><div class="cat-actions"><a class="cat-secondary" href="{{ route('super-admin.clients.index') }}">All clients</a><?php if ($access->platform($user,'oversight.view')) { ?><a class="cat-secondary" href="{{ route('super-admin.oversight.show',$tenant) }}">Client oversight</a><?php } ?><?php if ($access->platform($user,'clients.edit')) { ?><a class="cat-primary" href="{{ route('super-admin.clients.edit',$tenant) }}">Edit details</a><?php } ?></div></div>
<div class="client-detail-grid">
    <section class="ev-card client-panel"><h2>Organisation details</h2><x-eduvelis.status :status="$tenant->status"/><dl class="client-dl"><dt>Contact email</dt><dd>{{ $tenant->settings['contact_email']??'—' }}</dd><dt>Phone</dt><dd>{{ $tenant->settings['contact_phone']??'—' }}</dd><dt>Address</dt><dd>{{ $tenant->settings['address']??'—' }}</dd><dt>Timezone</dt><dd>{{ $tenant->timezone }}</dd><dt>Workspace URL</dt><dd>{{ route('admin.dashboard',['tenantSlug'=>$tenant->slug]) }}</dd></dl>
    <?php if ($access->platform($user,'clients.suspend')) { ?>
        <form method="POST" action="{{ route('super-admin.clients.status',$tenant) }}" class="cat-form">
            @csrf
            @method('PATCH')
            <input type="hidden" name="status" value="{{ $tenant->status==='active'?'suspended':'active' }}">
            <label class="cat-check"><input type="checkbox" name="confirm" value="1" required> Confirm organisation status change</label>
            <button class="cat-secondary">{{ $tenant->status==='active'?'Suspend organisation':'Reactivate organisation' }}</button>
        </form>
        <p class="cat-note">Suspension blocks workspace access. Reactivation does not extend an expired subscription.</p>
    <?php } ?>
    </section>
    <section class="ev-card client-panel"><h2>Administrative members</h2>
        <?php if($access->isSuperAdmin($user)&&$access->platform($user,'clients.reset_password')){ ?>
        <h3>Organisation owner accounts</h3>
        <?php foreach($owners as $owner){ ?><div class="client-member"><strong>{{ $owner->name }}</strong><small>{{ $owner->email }}</small><?php if((int)$owner->user_id!==(int)auth()->id()){ ?><a class="cat-secondary" href="{{ route('super-admin.clients.reset-password',[$tenant->id,$owner->membership_id]) }}">Reset password</a><?php } ?></div><?php } ?>
        <?php } ?>
        <?php foreach ($members as $member) { ?><div class="client-member"><strong>{{ $member->name }}</strong><small>{{ $member->email }} · {{ ucfirst($member->status) }}</small></div><?php } ?>
        <?php if ($members->isEmpty()) { ?><p>No administrative members.</p><?php } ?>
        @include('super-admin.catalog.pagination',['pages'=>$members])
    </section>
</div>
<?php if ($subscriptions!==null) { ?>
<section class="ev-card client-panel client-section"><h2>Subscriptions</h2>
    <?php foreach ($subscriptions as $subscription) { ?><div class="client-member"><strong>{{ ucfirst($subscription->billing_cycle) }} · #{{ $subscription->id }}</strong><small>{{ $subscription->status==='active' && $subscription->current_period_end?->isPast()?'Expired':ucfirst($subscription->status) }} · Ends {{ $subscription->current_period_end?->format('d M Y')??'—' }}</small><a class="cat-secondary" href="{{ route('super-admin.subscriptions.show',$subscription) }}">View subscription</a></div><?php } ?>
    <?php if ($subscriptions->isEmpty()) { ?><p>No subscriptions.</p><?php } ?>
    @include('super-admin.catalog.pagination',['pages'=>$subscriptions])
</section>
<?php } ?>
@endsection
