@extends(app(\App\Services\Tenancy\TenantContext::class)->layout())
@section('title','Question editor')
@push('styles')
@include('client-admin.cbt.questions.styles')
@endpush
@section('content')
<?php
$ctx=app(\App\Services\Tenancy\TenantContext::class);
$slug=$ctx->tenant()->slug;
$url=fn($name,$params=[])=>route($ctx->routeName('admin.cbt.questions.'.$name),['tenantSlug'=>$slug]+$params);
$access=app(\App\Services\Authorization\ModuleAccess::class);
$can=fn($action)=>$access->allows('cbt.question_bank.'.$action);
$import=$can('create')&&$access->allows('cbt.question_import.import');
?>

@include('super-admin.catalog.feedback')
<?php $value=fn($key,$default='')=>old($key,$data[$key]??$default); ?>
<div class="ev-page-heading"><div><h1>{{ $question?'Edit question':'Add question' }}</h1><p>Every saved edit creates a new version. Existing examination versions remain unchanged.</p></div><a class="ev-return-link cat-secondary" href="{{ $url('index') }}">← Back to questions</a></div>
<form method="POST" enctype="multipart/form-data" class="qb-panel" action="{{ $question?$url('update',['question'=>$question->id]):$url('store') }}" id="qb-editor">
@csrf
<?php if($question) { ?>
@method('PUT')
<input type="hidden" name="version" value="{{ old('version',$data['version']) }}">
<?php } ?>
<div class="qb-grid"><label>Question bank<select name="bank_id" required><option value="">Select bank</option><?php foreach($banks as $b) { ?><option value="{{ $b->id }}" data-subject="{{ $b->subject_id }}" {{ (string)$value('bank_id')===(string)$b->id?'selected':'' }}>{{ $subjects->firstWhere('id',$b->subject_id)?->name }} — {{ $b->name }} ({{ $b->status }})</option><?php } ?></select></label><label>Topic<select name="topic_id"><option value="">None</option><?php foreach($topics as $t) { ?><option value="{{ $t->id }}" data-subject="{{ $t->subject_id }}" {{ (string)$value('topic_id')===(string)$t->id?'selected':'' }}>{{ $t->name }}</option><?php } ?></select></label>
<?php foreach(['type'=>\App\Services\Cbt\QuestionBankService::TYPES,'difficulty'=>['easy','medium','hard'],'status'=>['draft','active']] as $key=>$items) { ?><label>{{ ucfirst($key) }}<select name="{{ $key }}" required><?php foreach($items as $item) { ?><option value="{{ $item }}" {{ $value($key,['type'=>'single_choice','difficulty'=>'medium','status'=>'draft'][$key])===$item?'selected':'' }}>{{ ucfirst(str_replace('_',' ',$item)) }}</option><?php } ?></select></label><?php } ?>
<label>Marks<input type="number" step="0.0001" min="0.0001" max="10000" name="marks" value="{{ $value('marks',1) }}" required></label><label>Negative marks<input type="number" step="0.0001" min="0" name="negative_marks" value="{{ $value('negative_marks',0) }}"></label></div>
<label>Question text<textarea name="body" rows="5" required maxlength="12000">{{ $value('body') }}</textarea></label><p class="qb-muted">Plain text and Unicode mathematics are supported. Use \( ... \) or \[ ... \] for LaTeX; the preview renders equations if local KaTeX assets are installed.</p>
<label>Question image (JPEG, PNG, WebP; max 2 MB)<input type="file" name="image" accept="image/jpeg,image/png,image/webp"></label>
<?php foreach($attachments as $a) { ?><img class="qb-image" src="{{ $url('image',['attachment'=>$a->id]) }}" alt="Existing question attachment"><?php } ?>
<p class="qb-muted">A new image replaces the image in the new version only; old versions retain their attachments.</p>
<section id="qb-options"><h2>Answer options</h2><p class="qb-muted">Enter 2–12 options and tick the correct answer(s). True/False uses fixed options 1=True, 2=False.</p>
<?php $opts=$value('options',[]);$correct=array_map('intval',(array)$value('correct',[]));for($i=0;$i<12;$i++) { ?><div class="qb-option"><span>{{ $i+1 }}</span><input name="options[{{ $i }}]" value="{{ $opts[$i]??'' }}" placeholder="Option {{ $i+1 }}" aria-label="Option {{ $i+1 }}"><label><input type="checkbox" name="correct[]" value="{{ $i+1 }}" {{ in_array($i+1,$correct,true)?'checked':'' }}> Correct</label></div><?php } ?>
</section>
<details id="qb-grading" class="ev-compact-native" open><summary>Grading configuration</summary><label>Grading method<select name="grading_method" id="qb-grading-method"><?php foreach(['manual'=>'Manual grading','exact'=>'Automatic — accepted answers (short answer only)','criteria'=>'Automatic — structured answer points','hybrid'=>'Hybrid — suggested score, examiner approval'] as $k=>$label) { ?><option value="{{ $k }}" {{ $value('grading_method','manual')===$k?'selected':'' }}>{{ $label }}</option><?php } ?></select></label><div id="qb-criteria"><label>Marking criteria (one per line)<textarea name="criteria_text" rows="4" maxlength="12000" placeholder="1 | keyboard
2 | processor | CPU">{{ $value('criteria_text') }}</textarea></label><p>Use weight | accepted answer | alternative. Weights are relative to the examination marks. Ask candidates to separate answer points with commas, semicolons or new lines. Automatic criteria use exact item matching, not essay comprehension. Use hybrid for free prose.</p></div></details>
<label id="qb-accepted">Accepted answers (one per line)<textarea name="accepted" rows="3">{{ $value('accepted') }}</textarea></label>
<label>Explanation / model answer / marking notes<textarea name="explanation" rows="4">{{ $value('explanation') }}</textarea></label>
<div class="qb-actions"><button class="cat-primary">Save question</button><a class="ev-return-link cat-secondary" href="{{ $url('index') }}">← Cancel</a></div></form>
@endsection
@push('scripts')
<script src="{{ asset('js/eduvelis-questions.js').'?v=483' }}" defer></script>
@endpush
