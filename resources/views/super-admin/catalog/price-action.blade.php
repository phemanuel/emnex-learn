@php
$action=$form['action']; $target=$form['price'];
$editing=in_array($action,['publish','revise','edit_scheduled'],true);
$restore=old('action')===$action && old('billing_cycle')===$cycle;
$destructive=in_array($action,['retire','cancel'],true);
$defaultTime=$target && $action==='edit_scheduled' ? $target->effective_at->format('Y-m-d\TH:i') : '';
@endphp
<details class="price-action" @if($restore) open @endif><summary class="{{ $destructive?'price-danger':'cat-primary cat-dark' }}">{{ $form['title'] }}</summary>
<form method="POST" action="{{ route('super-admin.features.prices.store',$feature) }}" class="cat-form price-form">
@csrf
<input type="hidden" name="action" value="{{ $action }}"><input type="hidden" name="currency" value="NGN"><input type="hidden" name="billing_cycle" value="{{ $cycle }}">
@if($target)
<input type="hidden" name="price_id" value="{{ $target->id }}"><input type="hidden" name="version" value="{{ \App\Services\Feature\CatalogService::priceVersion($target) }}">
@endif
@if($editing)
<div class="cat-fields"><label>Recurring fee (₦)<input name="recurring" inputmode="decimal" required value="{{ $restore?old('recurring'):($target?number_format($target->recurring_minor/100,2,'.',''):'') }}"></label><label>One-time setup fee (₦)<input name="setup" inputmode="decimal" required value="{{ $restore?old('setup'):($target?number_format($target->setup_minor/100,2,'.',''):'0') }}"></label></div>
@if($action==='edit_scheduled')
<input type="hidden" name="timing" value="future">
@else
<label>Effective timing<select name="timing"><option value="now" @selected(!$restore||old('timing')==='now')>Immediately on publication</option><option value="future" @selected($restore&&old('timing')==='future')>Schedule a future date</option></select></label>
@endif
<label>Future effective date/time ({{ config('app.timezone') }})<input type="datetime-local" name="effective_at" value="{{ $restore?old('effective_at'):$defaultTime }}" @if($action==='edit_scheduled') required @endif></label><p class="price-note">Required only for scheduled changes. The current price remains valid until the replacement begins.</p>
@elseif($action==='retire')
<p class="price-note">Retirement stops new quotations for this cycle immediately. Existing subscriptions are not cancelled.</p>
@else
<p class="price-note">Cancelling keeps the current price in effect, if one exists. The cancelled version remains in history.</p>
@endif
<label>Reason (required)<textarea name="reason" required maxlength="500" rows="2">{{ $restore?old('reason'):'' }}</textarea></label>
<button type="submit" class="{{ $destructive?'price-danger':'cat-primary cat-dark' }}">{{ $form['title'] }}</button>
</form></details>
