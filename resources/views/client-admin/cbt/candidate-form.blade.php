@extends(app(\App\Services\Tenancy\TenantContext::class)->layout())
@push('styles')
<?php if(app(\App\Services\Tenancy\TenantContext::class)->platformActor()!==null) { ?>
<link rel="stylesheet" href="{{ asset('css/eduvelis-catalog.css') }}">
<link rel="stylesheet" href="{{ asset('css/eduvelis-clients.css') }}">
<link rel="stylesheet" href="{{ asset('css/eduvelis-client-admin.css') }}">
<?php } ?>
@endpush
@section('title', 'Manage candidate')
@section('content')
@include('super-admin.catalog.feedback')
<?php $slug=app(\App\Services\Tenancy\TenantContext::class)->tenant()->slug; ?>
<div class="ev-page-heading"><div><h1>{{ $candidate?'Edit candidate':'Register candidate' }}</h1><p>Candidate numbers are unique within your organisation.</p></div><a class="cat-secondary" href="{{ route(app(\App\Services\Tenancy\TenantContext::class)->routeName('admin.cbt.candidates.index'),[$slug]) }}">Back</a></div>
<form class="ev-card client-panel cat-form" method="POST" action="{{ $candidate?route(app(\App\Services\Tenancy\TenantContext::class)->routeName('admin.cbt.candidates.update'),[$slug,$candidate->id]):route(app(\App\Services\Tenancy\TenantContext::class)->routeName('admin.cbt.candidates.store'),[$slug]) }}">
@csrf
<?php if($candidate){ ?>
@method('PUT')
<p>{{ $identity->name }} · {{ $identity->email }}</p><p class="cat-note">Global identity details are read-only here.</p>
<?php }else{ ?><label>Full name<input name="name" required maxlength="150" value="{{ old('name') }}"></label><label>Email<input name="email" type="email" required maxlength="255" value="{{ old('email') }}"></label><p class="cat-note">Use a new email address. Candidate portal access will be introduced in Stage 5.</p><?php } ?>
<label>Candidate number<input name="candidate_number" required maxlength="80" value="{{ old('candidate_number',$candidate?->candidate_number) }}"></label><button class="cat-primary">Save candidate</button></form>
@endsection
