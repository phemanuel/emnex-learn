@extends(app(\App\Services\Tenancy\TenantContext::class)->layout())
@section('title', 'Examinations')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/eduvelis-exams.css') }}">
@endpush
@section('content')
<?php
$ctx=app(\App\Services\Tenancy\TenantContext::class);
$url=fn($name,$params=[])=>route($ctx->routeName('admin.cbt.exams.'.$name),['tenantSlug'=>$ctx->tenant()->slug]+$params);
$can=fn($action)=>app(\App\Services\Authorization\ModuleAccess::class)->allows('cbt.scheduled_exams.'.$action);
?>
@include('client-admin.cbt.exams.feedback')
<?php $draft=$exam->status==='draft';$actionUrl=$url('action',['exam'=>$exam->id]);$total=$sections->sum(fn($s)=>$s->manual->count()+$s->pools->sum('question_count')); ?>
<div class="ex-heading"><div><a href="{{ $url('index') }}">Back to examinations</a><h1>{{ $exam->title }}</h1><p>{{ $exam->code }} · {{ ucfirst($exam->status) }} · {{ $exam->duration_seconds/60 }} minutes</p></div><?php if($draft&&$can('edit')) { ?><a class="ex-btn" href="{{ $url('edit',['exam'=>$exam->id]) }}">Edit settings</a><?php } ?></div>
<div class="ex-stats"><div>Questions<strong>{{ $total }}</strong></div><div>Sections<strong>{{ $sections->count() }}</strong></div><div>Assigned candidates<strong>{{ $schedules->sum('assigned') }}</strong></div></div>
<div class="ex-card"><h2>Review and instructions</h2><p class="ex-text">{{ $exam->description }}</p><p class="ex-text">{{ $exam->instructions }}</p><p>Pass percentage: {{ $exam->pass_mark }}% · Attempts: {{ $exam->max_attempts }}</p><p>Publication freezes selected question versions and random pool membership.</p></div>
<div class="ex-card"><h2>Sections and question selection</h2><?php if($draft&&$can('edit')) { ?><form method="POST" action="{{ $actionUrl }}" class="ex-form">
@csrf
<input type="hidden" name="action" value="section"><label>Section title<input name="title" required></label><label>Subject<select name="subject_id"><option value="">Any / curriculum course</option><?php foreach($lists['subjects'] as $r) { ?><option value="{{ $r->id }}">{{ $r->name }}</option><?php } ?></select></label><label>Instructions<textarea name="instructions"></textarea></label><button class="ex-btn" type="submit">Add section</button></form>
<form class="ex-grid" method="GET" action="{{ $url('show',['exam'=>$exam->id]) }}"><label>Browse question bank<select name="bank"><option value="">Select bank</option><?php foreach($lists['question_banks'] as $b) { ?><option value="{{ $b->id }}" {{ (string)($filters['bank']??'')===(string)$b->id?'selected':'' }}>{{ $b->name }}</option><?php } ?></select></label><label>Search<input name="search" value="{{ $filters['search']??'' }}"></label><button class="ex-btn">Find questions</button></form>
<?php if(!empty($filters['bank'])) { ?><div class="ex-table"><table><thead><tr><th>Question</th><th>Add to section</th></tr></thead><tbody><?php foreach($questions as $q) { ?><tr><td>{{ $q->body }}<small>{{ $q->difficulty }}</small></td><td><form method="POST" action="{{ $actionUrl }}" class="ex-form">
@csrf
<input type="hidden" name="action" value="manual"><input type="hidden" name="question" value="{{ $q->id }}"><select name="section" required><?php foreach($sections as $s) { ?><option value="{{ $s->id }}">{{ $s->title }}</option><?php } ?></select><button class="ex-btn" type="submit">Add question</button></form>
</td></tr><?php } ?></tbody></table></div>{{ $questions->links('pagination::simple-tailwind') }}<?php } ?>
<?php } ?>
<?php foreach($sections as $s) { ?><div class="ex-sub"><h3>{{ $s->title }}</h3><p>{{ $s->manual->count() }} manual questions · {{ $s->pools->sum('question_count') }} random questions</p>
<?php foreach($s->manual as $m) { ?><div class="ex-line"><span>{{ $m->body }} ({{ $m->marks }} marks)</span><?php if($draft&&$can('edit')) { ?><form method="POST" action="{{ $actionUrl }}" class="ex-form">
@csrf
<input type="hidden" name="action" value="remove"><input type="hidden" name="section" value="{{ $s->id }}"><input type="hidden" name="item" value="{{ $m->id }}"><input type="hidden" name="kind" value="manual"><button class="ex-outline" type="submit">Remove</button></form>
<?php } ?></div><?php } ?>
<?php foreach($s->pools as $p) { ?><div class="ex-line"><span>{{ $p->bank }} · {{ $p->difficulty??'Any difficulty' }} · {{ $p->question_count }} questions × {{ $p->marks }} marks · {{ $p->frozen }} frozen versions</span><?php if($draft) { ?><div data-pool-url="{{ $url('availability') }}" data-pool-draft="1"><input type="hidden" name="bank_id" value="{{ $p->question_bank_id }}"><input type="hidden" name="topic_id" value="{{ $p->topic_id }}"><input type="hidden" name="difficulty" value="{{ $p->difficulty }}"><input type="hidden" name="question_count" value="{{ $p->question_count }}"><div data-pool-report role="status" aria-live="polite"></div></div><?php } ?><?php if($draft&&$can('edit')) { ?><form method="POST" action="{{ $actionUrl }}" class="ex-form">
@csrf
<input type="hidden" name="action" value="remove"><input type="hidden" name="section" value="{{ $s->id }}"><input type="hidden" name="item" value="{{ $p->id }}"><input type="hidden" name="kind" value="pool"><button class="ex-outline" type="submit">Remove</button></form>
<?php } ?></div><?php } ?>
<?php if($draft&&$can('edit')) { ?><h4>Add random pool</h4><form data-pool-url="{{ $url('availability') }}" method="POST" action="{{ $actionUrl }}" class="ex-form">
@csrf
<input type="hidden" name="action" value="pool"><input type="hidden" name="section" value="{{ $s->id }}"><div class="ex-grid"><label>Bank<select name="question_bank_id"><option value="">Select bank</option><?php foreach($lists['question_banks'] as $r) { ?><option data-subject="{{ $r->subject_id??'' }}" value="{{ $r->id }}">{{ $r->name }}</option><?php } ?></select></label><label>Topic<select name="topic_id"><option value="">All topics</option><?php foreach($lists['topics'] as $r) { ?><option data-subject="{{ $r->subject_id??'' }}" value="{{ $r->id }}">{{ $r->name }}</option><?php } ?></select></label><label>Difficulty<select name="difficulty"><option value="">Any</option><option>easy</option><option>medium</option><option>hard</option></select></label><label>Question count<input type="number" name="question_count" min="1" required></label><label>Marks each<input type="number" name="marks" min="0.0001" step="0.0001" required value="1"></label></div><div data-pool-report role="status" aria-live="polite"></div><button class="ex-btn" type="submit">Add pool</button></form>
<form method="POST" action="{{ $actionUrl }}" class="ex-form">
@csrf
<input type="hidden" name="action" value="remove"><input type="hidden" name="section" value="{{ $s->id }}"><input type="hidden" name="item" value="{{ $s->id }}"><input type="hidden" name="kind" value="section"><button class="ex-outline" type="submit">Remove empty section</button></form>
<?php } ?></div><?php } ?></div>
<div class="ex-card"><h2>Schedules and assignments</h2><p>Enter local times in {{ $timezone }}. Saved schedules are displayed in UTC. Attempts will end at the earlier of the individual time limit and closing time.</p><?php if($draft&&$can('schedule')) { ?><form method="POST" action="{{ $actionUrl }}" class="ex-form">
@csrf
<input type="hidden" name="action" value="sch"><div class="ex-grid"><label>Opens<input type="datetime-local" name="opens_at" required></label><label>Closes<input type="datetime-local" name="closes_at" required></label></div><button class="ex-btn" type="submit">Add schedule</button></form>
<?php } ?>
<?php foreach($schedules as $s) { ?><div class="ex-sub"><h3>{{ $s->opens_at }} – {{ $s->closes_at }} UTC</h3><p>{{ $s->assigned }} assigned candidates</p><?php if($draft&&$can('assign')) { ?><form method="POST" action="{{ $actionUrl }}" class="ex-form">
@csrf
<input type="hidden" name="action" value="assign"><input type="hidden" name="schedule_id" value="{{ $s->id }}"><label>Assignment method<select name="method"><option value="all">All eligible candidates</option><option value="individual">Candidate numbers</option><option value="group">Candidate group</option><?php $ac=app(\App\Services\Academic\AcademicStructure::class);if($ac->enabled('programmes')||$ac->enabled('academic_levels')||$ac->enabled('academic_sessions')) { ?><option value="academic">Academic criteria</option><?php } ?><?php if($exam->programme_subject_id) { ?><option value="course">Registered for examination course</option><?php } ?></select></label><p>Complete only the fields needed for your selected method.</p><label>Candidate numbers (comma or newline separated)<textarea name="numbers"></textarea></label><div class="ex-grid"><label>Group<select name="group_id"><option value="">Select group</option><?php foreach($lists['candidate_groups'] as $r) { ?><option value="{{ $r->id }}">{{ $r->name }}</option><?php } ?></select></label><?php if($ac->enabled('programmes')) { ?><label>Programme<select name="programme_id"><option value="">Select programme</option><?php foreach($lists['programmes'] as $r) { ?><option value="{{ $r->id }}">{{ $r->name }}</option><?php } ?></select></label><?php } ?><?php if($ac->enabled('academic_levels')) { ?><label>Level<select name="level_id"><option value="">Select level</option><?php foreach($lists['academic_levels'] as $r) { ?><option value="{{ $r->id }}">{{ $r->name }}</option><?php } ?></select></label><?php } ?><?php if($ac->enabled('academic_sessions')) { ?><label>Session<select name="session_id"><option value="">Select session</option><?php foreach($lists['academic_sessions'] as $r) { ?><option value="{{ $r->id }}">{{ $r->name }}</option><?php } ?></select></label><?php } ?></div><button class="ex-btn" type="submit">Assign candidates</button></form>
<form method="POST" action="{{ $actionUrl }}" class="ex-form">
@csrf
<input type="hidden" name="action" value="remove_assignments"><input type="hidden" name="schedule_id" value="{{ $s->id }}"><label>Type REMOVE to clear this schedule’s assignments<input name="confirm" required></label><button class="ex-outline" type="submit">Clear assignments</button></form>
<?php } ?><?php if($draft&&$can('schedule')) { ?><form method="POST" action="{{ $actionUrl }}" class="ex-form">
@csrf
<input type="hidden" name="action" value="remove_schedule"><input type="hidden" name="schedule_id" value="{{ $s->id }}"><label>Type REMOVE to remove empty schedule<input name="confirm" required></label><button class="ex-outline" type="submit">Remove schedule</button></form>
<?php } ?></div><?php } ?></div>
<div class="ex-card"><h2>Publication and lifecycle</h2><?php if($draft&&$can('publish')) { ?><form method="POST" action="{{ $actionUrl }}" class="ex-form">
@csrf
<input type="hidden" name="action" value="publish"><p>Confirm that all question selections, schedules and assignments are correct. Published content cannot be edited.</p><button class="ex-btn" type="submit">Publish examination</button></form>
<?php } ?><?php if($can('cancel')) { ?><?php if($exam->status==='published') { ?><form method="POST" action="{{ $actionUrl }}" class="ex-form">
@csrf
<input type="hidden" name="action" value="suspend"><button class="ex-outline" type="submit">Suspend examination</button></form>
<?php } elseif($exam->status==='suspended') { ?><form method="POST" action="{{ $actionUrl }}" class="ex-form">
@csrf
<input type="hidden" name="action" value="resume"><button class="ex-btn" type="submit">Resume examination</button></form>
<?php } ?><?php if(in_array($exam->status,['draft','suspended'],true)) { ?><form method="POST" action="{{ $actionUrl }}" class="ex-form">
@csrf
<input type="hidden" name="action" value="archive"><button class="ex-outline" type="submit">Archive examination</button></form>
<?php } ?><?php } ?><?php if($draft&&$can('delete')) { ?><form method="POST" action="{{ $actionUrl }}" class="ex-form">
@csrf
<input type="hidden" name="action" value="delete"><label>Type DELETE to permanently delete an empty draft<input name="confirm" required></label><button class="ex-danger" type="submit">Delete empty draft</button></form>
<?php } ?></div>
<script src="{{ asset('js/eduvelis-pool-availability.js') }}" defer></script>
@endsection
