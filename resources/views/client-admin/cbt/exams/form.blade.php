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
<?php $settings=json_decode($exam?->settings??'{}',true)?:[]; ?>
<div class="ex-heading"><h1>{{ $exam?'Edit examination':'Create examination' }}</h1><a href="{{ $url('index') }}">Back to examinations</a></div>
<form class="ex-card" method="POST" action="{{ $exam?$url('update',['exam'=>$exam->id]):$url('store') }}">
@csrf
<?php if($exam) { ?>
@method('PUT')
<?php } ?>
<div class="ex-grid"><label>Code<input name="code" required maxlength="80" value="{{ old('code',$exam?->code) }}"></label><label>Title<input name="title" required value="{{ old('title',$exam?->title) }}"></label><label>Type<select name="type"><?php foreach(['academic','aptitude','assessment','mock'] as $t) { ?><option value="{{ $t }}" {{ old('type',$settings['type']??'academic')===$t?'selected':'' }}>{{ ucfirst($t) }}</option><?php } ?></select></label><?php if(app(\App\Services\Academic\AcademicStructure::class)->enabled('curriculum')) { ?><label>Curriculum (optional)<select name="programme_subject_id"><option value="">General examination</option><?php foreach($mappings as $m) { ?><option value="{{ $m->id }}" {{ (string)old('programme_subject_id',$exam?->programme_subject_id)===(string)$m->id?'selected':'' }}>{{ $m->label }}</option><?php } ?></select></label><?php } ?><label>Duration (minutes)<input type="number" min="1" max="1440" name="duration" required value="{{ old('duration',$exam?$exam->duration_seconds/60:60) }}"></label><label>Maximum attempts<input type="number" min="1" max="20" name="max_attempts" required value="{{ old('max_attempts',$exam?->max_attempts??1) }}"></label><label>Pass percentage<input type="number" min="0" max="100" step="0.01" name="pass_mark" required value="{{ old('pass_mark',$exam?->pass_mark??50) }}"></label></div>
<label>Description<textarea name="description">{{ old('description',$exam?->description) }}</textarea></label><label>Instructions<textarea name="instructions" rows="5">{{ old('instructions',$exam?->instructions) }}</textarea></label><div class="ex-grid"><?php foreach(['shuffle_questions'=>'Shuffle questions','shuffle_options'=>'Shuffle options','allow_backtracking'=>'Allow backtracking','negative_marking'=>'Enable negative marking'] as $key=>$label) { ?><label class="ex-check"><input type="hidden" name="{{ $key }}" value="0"><input type="checkbox" name="{{ $key }}" value="1" {{ old($key,$settings[$key]??($key!=='negative_marking'))?'checked':'' }}>{{ $label }}</label><?php } ?></div><p>After saving, add sections and questions, allocate marks, configure schedules, assign candidates and publish. Enable negative marking only if incorrect objective answers should incur deductions.</p><button class="ex-btn">{{ $exam?'Save settings':'Save & Configure Examination' }}</button></form>
@endsection
