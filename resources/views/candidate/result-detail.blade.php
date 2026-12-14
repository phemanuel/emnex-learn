@extends('layouts.eduvelis-candidate')
@section('content')
<?php $slug=request()->route('tenantSlug'); ?>
<link rel="stylesheet" href="{{ asset('css/eduvelis-results.css') }}?v=4811">
<a class="ev-return-link cp-back" href="{{ route('candidate.results.index',['tenantSlug'=>$slug,'mode'=>$mode]) }}">← My results</a>
<div class="cp-assessment-hero"><p>{{ $item['code'] }} · ATTEMPT {{ $item['attempt'] }}</p><h1>{{ $item['title'] }}</h1><p>{{ $item['status']==='submitted'?'Assessment submitted successfully':'Assessment attempt status' }}</p></div>
@include('components.eduvelis.module-guide')
<div class="cp-card er-result-panel">@include('candidate.result-summary',['item'=>$item])<div class="er-actions"><a class="ev-return-link cp-button" href="{{ route('candidate.results.index',['tenantSlug'=>$slug,'mode'=>$mode]) }}">← Back to attempt history</a><a class="ev-return-link cp-button cp-secondary" href="{{ route('candidate.cbt',['tenantSlug'=>$slug]) }}">← Return to CBT workspace</a></div></div>
<?php if($reviewAllowed) { ?>
<link rel="stylesheet" href="{{ asset('css/eduvelis-review.css') }}?v=4811">
<div class="cp-card" id="cp-math"><h2>Review your answers</h2><p>See the original questions and your submitted responses. Open a question to review its details.</p><?php if(!$keysAllowed) { ?><div class="er-notice"><strong>Submitted responses only</strong><p>{{ $keysDeferred?'Correct answers and grader feedback become available when all examination windows close and no attempts remain active.':'Your institution has not enabled correct-answer review.' }}</p></div><?php } ?>
<?php if($keysAllowed) { ?><label>Show questions <select data-review-filter><option value="all">All questions</option><option value="correct">Correct</option><option value="incorrect">Incorrect</option><option value="unanswered">Unanswered</option><option value="partial">Partial</option></select></label><?php } ?>
<?php $student=true;$imageUrl=fn($q,$m)=>route('candidate.results.image',['tenantSlug'=>$slug,'mode'=>$mode,'attempt'=>$item['id'],'question'=>$q,'media'=>$m]); ?>
<div class="ev-compact-actions" hidden><button type="button" class="cp-secondary" data-ev-expand="#cp-math .ev-review-disclosure">Expand all questions</button><button type="button" class="cp-secondary" data-ev-collapse="#cp-math .ev-review-disclosure">Collapse all questions</button></div>
@include('components.eduvelis.attempt-review')
<p data-review-empty hidden>No questions match this filter.</p></div><script defer src="{{ asset('js/eduvelis-review.js').'?v=487' }}"></script>
<?php } elseif($item['visible']) { ?><div class="cp-card"><h2>Answer review unavailable</h2><p>Your score is released, but submitted-response review is not currently permitted. Contact your institution to enable it. Correct-answer review is separately controlled and may remain unavailable while examination windows are open.</p></div><?php } ?>
@endsection
