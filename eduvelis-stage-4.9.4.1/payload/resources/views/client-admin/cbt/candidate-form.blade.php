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
<div class="ev-page-heading"><div><h1>{{ $candidate?'Edit candidate':'Register candidate' }}</h1><p>Candidate numbers are unique within your organisation.</p></div><a class="ev-return-link cat-secondary" href="{{ route(app(\App\Services\Tenancy\TenantContext::class)->routeName('admin.cbt.candidates.index'),[$slug]) }}">← Candidates</a></div>
<form class="ev-card client-panel cat-form" method="POST" action="{{ $candidate?route(app(\App\Services\Tenancy\TenantContext::class)->routeName('admin.cbt.candidates.update'),[$slug,$candidate->id]):route(app(\App\Services\Tenancy\TenantContext::class)->routeName('admin.cbt.candidates.store'),[$slug]) }}">
@csrf
<?php if($candidate){ ?>
@method('PUT')
<p>{{ $identity->name }} · {{ $identity->email ?? 'No email registered' }}</p><p class="cat-note">Student login ID: {{ $identity->student_login_id }}. The login ID stays the same when the institutional number changes. Global identity details are read-only here.</p>
<?php }else{ ?><label>Full name<input name="name" required maxlength="150" value="{{ old('name') }}"></label><label>Email address (optional)<input name="email" type="email" maxlength="255" value="{{ old('email') }}"></label><p class="cat-note">Leave email blank if the student does not have one. A unique student login ID is assigned automatically, using the student number if available. Share the login ID shown on the Candidates page and a temporary password after registration. Email recovery is unavailable without an email; use Reset password in Candidates.</p><?php } ?>
<label>Student / candidate number<input name="candidate_number" required maxlength="80" value="{{ old('candidate_number',$candidate?->candidate_number) }}"></label><button class="cat-primary">Save candidate</button></form>
@endsection
