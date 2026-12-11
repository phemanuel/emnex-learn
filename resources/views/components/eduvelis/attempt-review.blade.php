<?php $previousSection=null; ?>
<div class="ev-review-list">
<?php foreach($review as $q) { if($q['section']!==$previousSection) { $previousSection=$q['section']; ?><h2 class="ev-review-section">{{ $previousSection }}</h2><?php } ?>
<section class="ev-review-question" data-review-state="{{ $q['state']??'response' }}">
<div class="ev-review-title"><small>Question {{ $q['position'] }} · {{ ucfirst(str_replace('_',' ',$q['type'])) }}</small><?php if($q['state']!==null) { ?><strong class="ev-review-state ev-review-{{ $q['state'] }}">{{ $q['state']==='pending'?'Awaiting grading':ucfirst($q['state']) }}</strong><?php } ?></div>
<p class="ev-review-text">{{ $q['body'] }}</p>
<?php foreach($q['attachments'] as $media) { ?><img class="ev-review-image" src="{{ $imageUrl($q['id'],$media) }}" alt="Question {{ $q['position'] }} attachment" loading="eager"><?php } ?>
<?php foreach($q['options'] as $o) { ?><div class="ev-review-option {{ $o['correct']?'ev-review-correct':($o['selected']&&$q['state']!==null?'ev-review-incorrect':'') }}"><span>{{ $o['label'] }}.</span> <span class="ev-review-text">{{ $o['body'] }}</span><?php if($o['selected']||$o['correct']) { ?><small>{{ $o['selected']?'Selected':'' }}{{ $o['selected']&&$o['correct']?' · ':'' }}{{ $o['correct']?'Correct answer':'' }}</small><?php } ?></div><?php } ?>
<div class="ev-review-response"><strong>{{ $student?'Your answer':'Candidate answer' }}</strong><p class="ev-review-text">{{ $q['response']?implode("\n",$q['response']):'Unanswered' }}</p></div>
<?php if($q['expected']) { ?><div class="ev-review-response"><strong>Correct / accepted answer(s)</strong><p class="ev-review-text">{{ implode("\n",$q['expected']) }}</p></div><?php } elseif($q['state']!==null&&in_array($q['type'],['short_answer','essay'],true)) { ?><p>Subjective question — assessed by an authorised grader. No fixed answer key is available.</p><?php } ?>
<?php if($q['explanation']) { ?><div class="ev-review-response"><strong>Explanation</strong><p class="ev-review-text">{{ $q['explanation'] }}</p></div><?php } ?>
<?php if(array_key_exists('marks',$q)) { ?><p><strong>Marks awarded:</strong> {{ $q['score']===null?'Awaiting grading':\App\Services\Cbt\ResultVisibility::label($q['score']).' / '.\App\Services\Cbt\ResultVisibility::label($q['marks']) }}</p><?php } ?>
</section><?php } ?>
</div>
