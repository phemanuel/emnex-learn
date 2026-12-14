@extends('layouts.eduvelis-admin')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/eduvelis-catalog.css') }}">
<link rel="stylesheet" href="{{ asset('css/eduvelis-pricing.css') }}?v=4811">
@endpush
@section('title', 'Feature pricing')
@section('content')
@include('super-admin.catalog.feedback')
<div class="ev-page-heading"><div><span class="ev-eyebrow">FEATURE PRICING</span><h1>{{ $feature->name }}</h1><p>{{ $feature->code }} · Revise prices without changing existing subscriptions.</p></div><a class="ev-return-link cat-secondary" href="{{ route('super-admin.features.index') }}">← Back to features</a></div>
<p class="price-note">Monthly and annual prices are independent. New quotations use the effective price. Retiring a price without a replacement prevents new quotations for that billing cycle. Existing agreed subscription amounts remain unchanged.</p>
<div class="price-grid">
@foreach($cycles as $cycle=>$state)
@php
$current=$state['current']; $scheduled=$state['scheduled'];
$forms=[];
if ($canChange) {
    if (!$current && !$scheduled) $forms[]=['action'=>'publish','title'=>'Publish price','price'=>null];
    if ($current && !$scheduled) { $forms[]=['action'=>'revise','title'=>'Revise price','price'=>$current]; $forms[]=['action'=>'retire','title'=>'Retire current price','price'=>$current]; }
    if ($scheduled) { $forms[]=['action'=>'edit_scheduled','title'=>'Edit scheduled price','price'=>$scheduled]; $forms[]=['action'=>'cancel','title'=>'Cancel scheduled price','price'=>$scheduled]; }
}
@endphp
<section class="ev-card price-cycle" id="price-{{ $cycle }}">
<h2>{{ ucfirst($cycle) }} billing</h2>
<div class="price-current"><span>Current recurring fee</span><strong>{{ $current ? '₦'.number_format($current->recurring_minor/100,2) : 'Not set' }}</strong><span>Setup: {{ $current ? '₦'.number_format($current->setup_minor/100,2) : '—' }}</span></div>
@if($scheduled)
<div class="price-scheduled"><strong>Scheduled replacement</strong><span>₦{{ number_format($scheduled->recurring_minor/100,2) }} recurring · ₦{{ number_format($scheduled->setup_minor/100,2) }} setup</span><span>Starts {{ $scheduled->effective_at->format('d M Y, H:i') }} ({{ config('app.timezone') }})</span></div>
@endif
@foreach($forms as $form)
@include('super-admin.catalog.price-action',['form'=>$form,'cycle'=>$cycle])
@endforeach
</section>
@endforeach
</div>
<details class="ev-card price-history" open><summary>Price history <span>{{ $prices->total() }} versions</span></summary><div class="ev-table-wrap"><table><thead><tr><th>Cycle</th><th>Currency</th><th>Recurring</th><th>Setup</th><th>Effective from</th><th>Ends / retired at</th><th>Status</th></tr></thead><tbody>
@forelse($prices as $price)
@php
$status=\App\Services\Feature\PriceTimeline::status($price->effective_at->format('Y-m-d H:i:s'),$price->retired_at?->format('Y-m-d H:i:s'),$now);
@endphp
<tr><td>{{ ucfirst($price->billing_cycle) }}</td><td>{{ $price->currency }}</td><td>{{ number_format($price->recurring_minor/100,2) }}</td><td>{{ number_format($price->setup_minor/100,2) }}</td><td>{{ $price->effective_at->format('d M Y, H:i') }}</td><td>{{ $price->retired_at?->format('d M Y, H:i') ?? '—' }}</td><td><strong>{{ $status }}</strong></td></tr>
@empty
<tr><td colspan="7">No prices published yet.</td></tr>
@endforelse
</tbody></table></div>@include('super-admin.catalog.pagination',['pages'=>$prices])<p class="price-note">All effective times use {{ config('app.timezone') }}. Reasons and administrator identities are recorded in platform Activity Logs.</p></details>
@endsection
