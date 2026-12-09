
@extends('layouts.eduvelis-admin')


@push('styles')

<link rel="stylesheet" href="{{ asset('css/eduvelis-catalog.css') }}">

@endpush


@section('title', 'Feature pricing')


@section('content')


@include('super-admin.catalog.feedback')

<div class="ev-page-heading"><div><span class="ev-eyebrow">FEATURE PRICING</span><h1>{{ $feature->name }}</h1><p>{{ $feature->code }} · Prices are versioned, not overwritten.</p></div><?php if (auth()->check() && app(\App\Services\Authorization\AccessService::class)->platform(auth()->user(), 'features.view')) { ?><a class="cat-secondary" href="{{ route('super-admin.features.index') }}">Back to features</a><?php } ?></div>
<?php if (auth()->check() && app(\App\Services\Authorization\AccessService::class)->platform(auth()->user(), 'pricing.create')) { ?><div class="ev-card cat-form"><h2>Publish a new price</h2><p class="cat-note">Set monthly and annual fees independently. A zero fee is valid; an unset fee is not a free feature. The setup fee applies once for the selected cycle.</p><form method="POST" action="{{ route('super-admin.features.prices.store',$feature) }}" class="cat-form"><?php echo csrf_field(); ?><div class="cat-fields"><label>Currency<select name="currency"><option>NGN</option></select></label><label>Billing cycle<select name="billing_cycle"><option value="monthly" <?php echo (old('billing_cycle')==='monthly') ? 'selected' : ''; ?>>Monthly</option><option value="annual" <?php echo (old('billing_cycle')==='annual') ? 'selected' : ''; ?>>Annual</option></select></label><label>Recurring fee (₦)<input name="recurring" inputmode="decimal" required value="{{ old('recurring') }}" placeholder="2500.00"></label><label>One-time setup fee (₦)<input name="setup" inputmode="decimal" required value="{{ old('setup','0') }}"></label></div><div class="cat-actions"><button class="cat-primary">Publish price</button></div></form></div><?php } ?>
<div class="ev-card ev-table-wrap cat-history"><h2>Price history</h2><table><thead><tr><th>Cycle</th><th>Currency</th><th>Recurring</th><th>Setup</th><th>Effective from</th><th>Retired at</th><th>Status</th></tr></thead><tbody><?php $__eduvelisEmpty1 = true; foreach ($prices as $price) { $__eduvelisEmpty1 = false; ?><tr><td>{{ ucfirst($price->billing_cycle) }}</td><td>{{ $price->currency }}</td><td>{{ number_format($price->recurring_minor/100,2) }}</td><td>{{ number_format($price->setup_minor/100,2) }}</td><td>{{ $price->effective_at }}</td><td>{{ $price->retired_at ?? '—' }}</td><td><x-eduvelis.status :status="$price->retired_at ? 'inactive' : ($price->effective_at->isFuture() ? 'pending' : 'active')"/></td></tr><?php } if ($__eduvelisEmpty1) { ?><tr><td colspan="7" class="ev-empty">No prices published yet.</td></tr><?php } ?></tbody></table></div>
@include('super-admin.catalog.pagination',['pages'=>$prices])


@endsection

