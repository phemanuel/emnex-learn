@extends(app(\App\Services\Tenancy\TenantContext::class)->layout())
@section('title','Practice test setup')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/eduvelis-exams.css') }}?v=4811">
@endpush
@section('content')
<?php
$ctx=app(\App\Services\Tenancy\TenantContext::class);
$url=fn($n,$p=[])=>route($ctx->routeName('admin.cbt.practice.'.$n),['tenantSlug'=>$ctx->tenant()->slug]+$p);
$s=json_decode($test->settings??'{}',true)??[];$editing=$test&&!$duplicate;
$local=fn($v)=>$v?\Carbon\CarbonImmutable::parse($v,'UTC')->setTimezone($timezone)->format('Y-m-d\TH:i'):'';
?>
@include('client-admin.cbt.exams.feedback')
<div class="ex-heading"><div><h1>{{ $editing?'Edit practice test':($duplicate?'Duplicate practice test':'Create practice test') }}</h1><p>Configure one random pool and a candidate audience.</p></div><a class="ev-return-link" href="{{ $url('index') }}">← Back to tests</a></div>
<form data-pool-url="{{ $url('availability') }}" data-pool-draft="1" method="POST" action="{{ $editing?$url('update',['test'=>$test->id]):$url('store') }}">
@csrf
<?php if($editing) { ?><input type="hidden" name="_method" value="PUT"><?php } ?>
<div class="ex-card"><h2>Test information</h2><div class="ex-grid">
<label>Code<input name="code" required maxlength="80" value="{{ old('code',$duplicate?'':($test->code??'')) }}"></label>
<label>Title<input name="title" required maxlength="255" value="{{ old('title',$test->title??'') }}"></label>
<label>Mode<select name="practice_mode"><?php foreach(['learning'=>'Learning mode','mock'=>'Mock examination'] as $k=>$v) { ?><option value="{{ $k }}" {{ old('practice_mode',$s['practice_mode']??'learning')===$k?'selected':'' }}>{{ $v }}</option><?php } ?></select></label>
<label>Duration (minutes; 0 = untimed)<input type="number" name="duration" min="0" max="1440" value="{{ old('duration',($test->duration_seconds??0)/60) }}"></label>
<label>Maximum attempts (0 = unlimited)<input type="number" name="max_attempts" min="0" max="1000" required value="{{ old('max_attempts',$test->max_attempts??0) }}"></label>
<label>Pass percentage<input type="number" name="pass_mark" min="0" max="100" step="0.01" value="{{ old('pass_mark',$test->pass_mark??50) }}" required></label>
</div><label>Description<textarea name="description">{{ old('description',$test->description??'') }}</textarea></label><label>Instructions<textarea name="instructions">{{ old('instructions',$test->instructions??'') }}</textarea></label>
<div style="display:flex;gap:20px;flex-wrap:wrap"><label style="display:flex;align-items:center;gap:8px"><input type="hidden" name="shuffle_options" value="0"><input style="width:auto" type="checkbox" name="shuffle_options" value="1" {{ old('shuffle_options',$s['shuffle_options']??true)?'checked':'' }}> Shuffle answer options</label><label style="display:flex;align-items:center;gap:8px"><input type="hidden" name="show_explanations" value="0"><input style="width:auto" type="checkbox" name="show_explanations" value="1" {{ old('show_explanations',$s['show_explanations']??true)?'checked':'' }}> Show explanations</label></div></div>
<div class="ex-card"><h2>Question pool</h2><p>Only active, practice-enabled objective and fill-in-the-blank questions are eligible.</p><div class="ex-grid">
<?php foreach(['bank_id'=>['Question bank','question_banks',$pool->question_bank_id??null],'topic_id'=>['Topic (optional)','topics',$pool->topic_id??null]] as $key=>[$label,$table,$current]) { ?><label>{{ $label }}<select name="{{ $key }}" {{ $key==='bank_id'?'required':'' }}><option value="">{{ $key==='bank_id'?'Select bank':'All topics' }}</option><?php foreach($lists[$table] as $item) { ?><option data-subject="{{ $item->subject_id??'' }}" value="{{ $item->id }}" {{ (string)old($key,$current)===(string)$item->id?'selected':'' }}>{{ $item->name }}</option><?php } ?></select></label><?php } ?>
<label>Difficulty<select name="difficulty"><option value="">Any difficulty</option><?php foreach(['easy','medium','hard'] as $v) { ?><option value="{{ $v }}" {{ old('difficulty',$pool->difficulty??'')===$v?'selected':'' }}>{{ ucfirst($v) }}</option><?php } ?></select></label>
<label>Number of questions<input required type="number" min="1" max="1000" name="question_count" value="{{ old('question_count',$pool->question_count??5) }}"></label><label>Marks per question<input required type="number" min="0.0001" max="10000" step="0.0001" name="marks" value="{{ old('marks',$pool->marks??1) }}"></label>
<?php if(in_array('curriculum',$components,true)) { ?><label>Curriculum (optional)<select name="mapping_id"><option value="">General practice</option><?php foreach($mappings as $m) { ?><option value="{{ $m->id }}" {{ (string)old('mapping_id',$test->programme_subject_id??'')===(string)$m->id?'selected':'' }}>{{ $m->label }}</option><?php } ?></select></label><?php } ?>
</div><div data-pool-report role="status" aria-live="polite"></div></div>
<div class="ex-card"><h2>Availability and audience</h2><p>Times are in {{ $timezone }}. Leave empty for no date restriction. Audience is saved as a candidate snapshot; edit the draft to refresh it.</p><div class="ex-grid"><label>Opens at (optional)<input type="datetime-local" name="opens_at" value="{{ old('opens_at',$local($s['opens_at']??null)) }}"></label><label>Closes at (optional)<input type="datetime-local" name="closes_at" value="{{ old('closes_at',$local($s['closes_at']??null)) }}"></label>
<label>Audience<select name="audience"><option value="all" {{ old('audience',$test?'individual':'all')==='all'?'selected':'' }}>All eligible candidates</option><option value="individual" {{ old('audience',$test?'individual':'all')==='individual'?'selected':'' }}>Individual candidates</option><option value="group" {{ old('audience')==='group'?'selected':'' }}>Candidate group</option><?php if(array_intersect($components,['programmes','academic_levels','academic_sessions'])) { ?><option value="academic" {{ old('audience')==='academic'?'selected':'' }}>Academic criteria</option><?php } ?><?php if(in_array('curriculum',$components,true)) { ?><option value="course" {{ old('audience')==='course'?'selected':'' }}>Registered course candidates</option><?php } ?></select></label>
<label>Candidate numbers (individual audience)<textarea name="numbers">{{ old('numbers',$numbers) }}</textarea></label><label>Candidate group (group audience)<select name="group_id"><option value="">Select group</option><?php foreach($lists['candidate_groups'] as $g) { ?><option value="{{ $g->id }}" {{ (string)old('group_id')===(string)$g->id?'selected':'' }}>{{ $g->name }}</option><?php } ?></select></label>
<?php foreach(['programme_id'=>['Programme','programmes'],'level_id'=>['Level','academic_levels'],'session_id'=>['Session','academic_sessions']] as $key=>[$label,$table]) { if(!in_array($table,$components,true))continue; ?><label>{{ $label }} (academic audience)<select name="{{ $key }}"><option value="">Select {{ strtolower($label) }}</option><?php foreach($lists[$table] as $item) { ?><option value="{{ $item->id }}" {{ (string)old($key)===(string)$item->id?'selected':'' }}>{{ $item->name }}</option><?php } ?></select></label><?php } ?>
</div><button class="ex-btn">Save draft</button></div></form>
<script src="{{ asset('js/eduvelis-pool-availability.js') }}?v=4912" defer></script>
@endsection
