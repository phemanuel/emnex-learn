@extends('layouts.eduvelis-candidate')
@section('content')
<?php $slug=request()->route('tenantSlug'); $ctx=app(\App\Services\Tenancy\TenantContext::class); ?>
<a class="ev-return-link" href="{{ route('candidate.home',['tenantSlug'=>$slug]) }}">← Student home</a><h1>My profile</h1>
@include('components.eduvelis.module-guide')
<div class="cp-card"><h2>{{ auth()->user()->name }}</h2><p>Candidate number: {{ $profile->candidate_number }}</p><p>Student login ID: {{ auth()->user()->student_login_id }}</p><p>Email: {{ auth()->user()->email ?? 'No email registered — use student login ID to sign in' }}</p><p>Organisation: {{ $ctx->tenant()->name }}</p><a href="{{ route('password.change') }}">Change password</a><p class="cp-muted">Contact your institution to correct identity or academic information.</p></div>
<?php if($academic) { ?><h2>Academic history</h2><div class="cp-grid"><?php foreach($academic as $a) { ?><article class="cp-card"><h3>{{ $a['programme']??'Academic enrolment' }}</h3><p>{{ implode(' · ',array_filter([$a['level'],$a['session'],ucfirst($a['status'])])) }}</p><h3>Active course registrations</h3><?php if($a['courses']) { ?><ul><?php foreach($a['courses'] as $course) { ?><li>{{ $course }}</li><?php } ?></ul><?php } else { ?><p>No registered courses.</p><?php } ?></article><?php } ?></div><?php } ?>
@endsection
