@extends('layouts.eduvelis-admin')
@section('title', 'Subscription lifecycle')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/eduvelis-catalog.css') }}">
<link rel="stylesheet" href="{{ asset('css/eduvelis-clients.css') }}">
@endpush
@section('content')
@include('super-admin.catalog.feedback')
<div class="ev-page-heading"><div><h1>{{ ucfirst($mode) }} subscription</h1><p>Current catalogue prices apply. Previously configured features have no additional setup charge. Modification replaces the period immediately without credit.</p></div></div>
<form method="POST" id="client-create" class="cat-form client-create" action="{{ route('super-admin.subscriptions.'.$mode.'.store',$subscription) }}" data-quote-url="{{ route('super-admin.subscriptions.'.$mode.'.quote',$subscription) }}">
@csrf
    <section class="ev-card client-panel">
        <h2>1. Select subscription features</h2>
        <label>Billing cycle <select name="cycle"><option value="monthly" {{ old('cycle',$subscription->billing_cycle)==='monthly'?'selected':'' }}>Monthly</option><option value="annual" {{ old('cycle',$subscription->billing_cycle)==='annual'?'selected':'' }}>Annual</option></select></label>
        <p class="cat-note">Dependencies and required features in selected modules are automatically included in the quote. A feature with no current price cannot be purchased.</p>
        <?php foreach ($groups as $module => $features) { ?>
            <details class="client-feature-group" open>
                <summary>{{ $module }} <span>{{ $features->count() }} features</span></summary>
                <div class="client-feature-grid">
                    <?php foreach ($features as $feature) { ?>
                        <label class="client-feature"><input type="checkbox" name="features[]" value="{{ $feature->id }}" {{ in_array((string)$feature->id, array_map('strval',(array)old('features',$selected)),true)?'checked':'' }}><span><strong>{{ $feature->name }}</strong><small>{{ $feature->description ?: $feature->code }}</small><?php if ($feature->is_required) { ?><small>Required in this module</small><?php } ?></span></label>
                    <?php } ?>
                </div>
            </details>
        <?php } ?>
    </section>
    <section class="ev-card client-panel" aria-live="polite">
        <h2>2. Review and activate</h2>
        <p id="quote-message" role="status">Select features to calculate the subscription.</p>
        <div id="quote-items" class="client-quote-items"></div>
        <div class="client-totals"><div>Recurring charge <strong id="quote-recurring">—</strong></div><div>One-time setup <strong id="quote-setup">—</strong></div><div class="client-grand">Initial total <strong id="quote-total">—</strong></div></div>
        <input type="hidden" name="quote_token" id="quote-token" value="">
        <button type="button" class="cat-secondary" id="refresh-quote">Recalculate</button>
        <label class="cat-check"><input type="checkbox" name="confirm_activation" value="1" required> I authorise immediate replacement at the quoted price. Unused time is not credited; no payment or refund is recorded.</label>
        <button type="submit" id="activate-client" class="cat-primary cat-dark" disabled>Confirm new agreement</button>
        <noscript><p>JavaScript is required to review the calculated quote before confirming this agreement.</p></noscript>
    </section>
</form>
<script src="{{ asset('js/eduvelis-clients.js') }}?v=4912" defer></script>
@endsection
