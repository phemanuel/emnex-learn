@extends('layouts.eduvelis-admin')
@section('title','Platform settings')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/eduvelis-catalog.css') }}">
<link rel="stylesheet" href="{{ asset('css/eduvelis-platform.css') }}?v=4811">
@endpush
@section('content')
@include('super-admin.catalog.feedback')
<?php $canEdit=app(\App\Services\Authorization\AccessService::class)->platform(auth()->user(),'settings.edit'); ?>
<div class="ev-page-heading"><div><span class="ev-eyebrow">SYSTEM</span><h1>Platform settings</h1><p>Manage shared support information and defaults for new organisations.</p></div></div>
<form class="cat-form ep-form" method="POST" action="{{ route('super-admin.settings.update') }}">
    @csrf
    @method('PUT')
    <fieldset class="ep-fieldset" {{ $canEdit?'':'disabled' }}>
        <section class="ev-card ep-panel"><h2>General and support</h2><p class="cat-note">These details appear on client dashboards.</p>
            <div class="cat-fields"><label>Support email<input type="email" name="support_email" maxlength="255" value="{{ old('support_email',$settings['support_email']) }}"></label><label>Support phone<input name="support_phone" maxlength="40" value="{{ old('support_phone',$settings['support_phone']) }}"></label></div>
            <label>Platform announcement<textarea name="announcement" maxlength="1000" rows="4">{{ old('announcement',$settings['announcement']) }}</textarea><small>Leave empty to hide the announcement. Plain text only.</small></label>
        </section>
        <section class="ev-card ep-panel"><h2>New client defaults</h2><p class="cat-note">Applied to the creation form only; existing organisations and agreements are not changed.</p>
            <div class="cat-fields">
                <label>Default timezone<select name="default_timezone" required>
                <?php foreach (\DateTimeZone::listIdentifiers() as $zone) { ?>
                    <option value="{{ $zone }}" {{ old('default_timezone',$settings['default_timezone'])===$zone?'selected':'' }}>{{ $zone }}</option>
                <?php } ?>
                </select></label>
                <label>Organisation type<select name="default_organisation_type" required>
                <?php foreach (['school'=>'School','academy'=>'Academy','university'=>'University','training_centre'=>'Training centre','company'=>'Company','other'=>'Other'] as $value=>$label) { ?>
                    <option value="{{ $value }}" {{ old('default_organisation_type',$settings['default_organisation_type'])===$value?'selected':'' }}>{{ $label }}</option>
                <?php } ?>
                </select></label>
                <label>Default billing cycle<select name="default_billing_cycle" required>
                    <option value="monthly" {{ old('default_billing_cycle',$settings['default_billing_cycle'])==='monthly'?'selected':'' }}>Monthly</option>
                    <option value="annual" {{ old('default_billing_cycle',$settings['default_billing_cycle'])==='annual'?'selected':'' }}>Annual</option>
                </select></label>
            </div>
            <?php if ($canEdit) { ?><button class="cat-primary cat-dark" type="submit">Save platform settings</button><?php } ?>
        </section>
    </fieldset>
</form>
<section class="ev-card ep-panel"><h2>Environment and future configuration</h2><p class="cat-note">Application name: {{ config('app.name') }} · Billing currency: NGN. Application branding, SMTP credentials, session/security policy and maintenance mode remain deployment-managed. Tax rules, automated renewal reminders, CBT defaults, file policy and audit retention will be enabled when their runtime enforcement is implemented.</p></section>
@endsection
