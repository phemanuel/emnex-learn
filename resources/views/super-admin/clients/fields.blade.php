<?php $settings = $tenant?->settings ?? []; $platformDefaults = $tenant ? [] : app(\App\Services\Platform\PlatformSettings::class)->get(); ?>
<div class="cat-fields">
    <label>Organisation name <input name="name" required maxlength="150" value="{{ old('name', $tenant?->name) }}"></label>
    <label>Organisation type
        <select name="organisation_type" required>
            <?php foreach (['school'=>'School','academy'=>'Academy','university'=>'University','training_centre'=>'Training centre','company'=>'Company','other'=>'Other'] as $value=>$label) { ?>
                <option value="{{ $value }}" {{ old('organisation_type', $settings['organisation_type'] ?? $platformDefaults['default_organisation_type'] ?? 'school') === $value ? 'selected' : '' }}>{{ $label }}</option>
            <?php } ?>
        </select>
    </label>
    <label>Contact email <input name="contact_email" type="email" required maxlength="255" value="{{ old('contact_email', $settings['contact_email'] ?? '') }}"></label>
    <label>Contact phone <input name="contact_phone" maxlength="40" value="{{ old('contact_phone', $settings['contact_phone'] ?? '') }}"></label>
    <label>Timezone <select name="timezone" required>
        <?php foreach (\DateTimeZone::listIdentifiers() as $zone) { ?>
            <option value="{{ $zone }}" {{ old('timezone', $tenant?->timezone ?? $platformDefaults['default_timezone'] ?? 'Africa/Lagos') === $zone ? 'selected' : '' }}>{{ $zone }}</option>
        <?php } ?>
    </select></label>
    <label>Address <textarea name="address" rows="2" maxlength="500">{{ old('address', $settings['address'] ?? '') }}</textarea></label>
</div>
