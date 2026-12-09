@extends('layouts.eduvelis-client')
@section('title', 'Organisation settings')
@section('content')
@include('super-admin.catalog.feedback')
<?php $ctx=app(\App\Services\Tenancy\TenantContext::class);$slug=$ctx->tenant()->slug;$access=app(\App\Services\Authorization\AccessService::class);$owner=$access->owner($ctx->membership()); ?>
<div class="ev-page-heading"><div><h1>Organisation settings</h1><p>Update your organisation's contact information and timezone.</p></div></div><form class="ev-card client-panel cat-form" method="POST" action="{{ route('admin.settings.update',[$slug]) }}">
@csrf
@method('PUT')
<label>Organisation name<input required name="name" maxlength="150" value="{{ old('name',$tenant->name) }}"></label><label>Timezone<select name="timezone"><?php foreach(\DateTimeZone::listIdentifiers() as $zone){ ?><option value="{{ $zone }}" {{ old('timezone',$tenant->timezone)===$zone?'selected':'' }}>{{ $zone }}</option><?php } ?></select></label><label>Contact email<input type="email" required name="contact_email" value="{{ old('contact_email',$tenant->settings['contact_email']??'') }}"></label><label>Contact phone<input name="contact_phone" maxlength="40" value="{{ old('contact_phone',$tenant->settings['contact_phone']??'') }}"></label><label>Address<textarea name="address" maxlength="500">{{ old('address',$tenant->settings['address']??'') }}</textarea></label><p class="cat-note">Workspace slug and subscription are managed by platform administration.</p><button class="cat-primary">Save settings</button></form>
@endsection
