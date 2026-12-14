@extends('layouts.eduvelis-admin')
@section('title', 'Create client')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/eduvelis-catalog.css') }}">
<link rel="stylesheet" href="{{ asset('css/eduvelis-clients.css') }}">
@endpush
@section('content')
@include('super-admin.catalog.feedback')
<div class="ev-page-heading"><div><span class="ev-eyebrow">CLIENT MANAGEMENT</span><h1>Create client</h1><p>Configure the organisation, administrator and initial subscription.</p></div><a class="ev-return-link cat-secondary" href="{{ route('super-admin.clients.index') }}">← Back to clients</a></div>
<form method="POST" action="{{ route('super-admin.clients.store') }}" id="client-create" class="cat-form client-create" data-quote-url="{{ route('super-admin.clients.quote') }}">
    @csrf
    <section class="ev-card client-panel">
        <h2>1. Organisation details</h2>
        @include('super-admin.clients.fields', ['tenant'=>null])
        <label>Workspace slug <input name="slug" required maxlength="80" pattern="[a-z0-9]+(-[a-z0-9]+)*" value="{{ old('slug') }}" placeholder="example-academy"><small>Used in /t/your-slug/admin/dashboard. Cannot be changed here.</small></label>
    </section>
    <section class="ev-card client-panel">
        <h2>2. Organisation owner</h2>
        <div class="cat-fields"><label>Administrator name <input name="admin_name" required maxlength="150" value="{{ old('admin_name') }}"></label><label>Administrator email <input type="email" name="admin_email" required maxlength="255" value="{{ old('admin_email') }}"></label></div>
        <label class="cat-check"><input type="checkbox" name="generate_temporary" value="1" checked> Generate a temporary password and display it once after creation</label><p class="cat-note">If unchecked, the owner uses Forgot password. Use a new email address. An existing account is never silently given ownership.</p>
    </section>
    <?php $billingDefault=app(\App\Services\Platform\PlatformSettings::class)->get()['default_billing_cycle']; ?>
    <section class="ev-card client-panel">
        <h2>3. Select subscription features</h2>
        <label>Billing cycle <select name="cycle"><option value="monthly" {{ old('cycle',$billingDefault)==='monthly'?'selected':'' }}>Monthly</option><option value="annual" {{ old('cycle',$billingDefault)==='annual'?'selected':'' }}>Annual</option></select></label>
        <p class="cat-note">Dependencies and required features in selected modules are automatically included in the quote. A feature with no current price cannot be purchased.</p>
        <?php foreach ($groups as $module => $features) { ?>
            <details class="client-feature-group" open>
                <summary>{{ $module }} <span>{{ $features->count() }} features</span></summary>
                <div class="client-feature-grid">
                    <?php foreach ($features as $feature) { ?>
                        <label class="client-feature"><input type="checkbox" name="features[]" value="{{ $feature->id }}" {{ in_array((string)$feature->id, array_map('strval',(array)old('features',[])),true)?'checked':'' }}><span><strong>{{ $feature->name }}</strong><small>{{ $feature->description ?: $feature->code }}</small><?php if ($feature->is_required) { ?><small>Required in this module</small><?php } ?></span></label>
                    <?php } ?>
                </div>
            </details>
        <?php } ?>
    </section>
    <section class="ev-card client-panel" aria-live="polite">
        <h2>4. Review and activate</h2>
        <p id="quote-message" role="status">Select features to calculate the subscription.</p>
        <div id="quote-items" class="client-quote-items"></div>
        <div class="client-totals"><div>Recurring charge <strong id="quote-recurring">—</strong></div><div>One-time setup <strong id="quote-setup">—</strong></div><div class="client-grand">Initial total <strong id="quote-total">—</strong></div></div>
        <input type="hidden" name="quote_token" id="quote-token" value="">
        <button type="button" class="cat-secondary" id="refresh-quote">Recalculate</button>
        <label class="cat-check"><input type="checkbox" name="confirm_activation" value="1" required> I authorise immediate manual activation. This does not confirm payment.</label>
        <button type="submit" id="activate-client" class="cat-primary cat-dark" disabled>Create client and activate subscription</button>
        <noscript><p>JavaScript is required to review the calculated quote before creating this client.</p></noscript>
    </section>
</form>
<script src="{{ asset('js/eduvelis-clients.js') }}?v=4912" defer></script>
@endsection
