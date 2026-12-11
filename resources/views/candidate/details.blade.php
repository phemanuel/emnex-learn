@extends('layouts.eduvelis-candidate')
@section('content')
<?php $slug=request()->route('tenantSlug'); $ctx=app(\App\Services\Tenancy\TenantContext::class);$local=fn($v)=>\Carbon\CarbonImmutable::parse($v,'UTC')->setTimezone($ctx->tenant()->timezone??'UTC')->format('d M Y, H:i T');$state=$availability['state']; ?>
<a class="cp-back" href="{{ route('candidate.cbt',['tenantSlug'=>$slug]) }}">← CBT workspace</a>
<div class="cp-assessment-hero"><p>{{ $exam->code }} · {{ $exam->mode==='practice'?'Practice test':'Scheduled examination' }}</p><h1>{{ $exam->title }}</h1><p class="cp-pre">{{ $exam->description }}</p></div>
@include('components.eduvelis.module-guide')
<div class="cp-assessment-stats"><article><small>Duration</small><strong>{{ $exam->duration_seconds ? $exam->duration_seconds/60 . ' min' : 'Untimed' }}</strong></article><article><small>Questions</small><strong>{{ $summary['questions'] }}</strong></article><article><small>Maximum marks</small><strong>{{ $summary['marks'] }}</strong></article><article><small>Attempts allowed</small><strong>{{ $exam->max_attempts ?: 'Unlimited' }}</strong></article></div>
<div class="cp-card"><h2>Examination instructions</h2><p class="cp-pre">{{ $exam->instructions ?: 'Read each question carefully and submit before the time limit.' }}</p><?php if($exam->mode==='scheduled') { ?><p>Pass mark: {{ $exam->pass_mark }}%</p><p>Closing or refreshing your browser does not pause the timer. Only server-confirmed saved answers are retained.</p><?php } ?></div>
<div class="cp-card cp-availability {{ $state==='Available now'||$state==='In progress'?'cp-available':'cp-unavailable' }}"><h2>{{ $state }}</h2><p>{{ $availability['message'] }}</p>
<?php if($schedule) { ?><p>Opening time: {{ $local($schedule->opens_at) }}</p><p>Closing time: {{ $local($schedule->closes_at) }}</p><?php } ?>
<?php if($exam->mode==='scheduled') { ?><p>Remaining permitted attempts: {{ $availability['remaining'] }}</p><?php } ?>
<?php if($availability['resume']) { ?><a class="cp-button" href="{{ route('candidate.attempt',['tenantSlug'=>$slug,'attempt'=>$availability['resume']]) }}">Resume examination</a><?php } elseif($state==='Available now') { ?><form method="post" action="{{ route('candidate.start',['tenantSlug'=>$slug,'exam'=>$exam->id]) }}">
@csrf
<label class="cp-read-confirm"><input type="checkbox" required> I have read and understood the instructions.</label><button type="submit">Start examination</button></form><?php } ?></div>
@endsection
