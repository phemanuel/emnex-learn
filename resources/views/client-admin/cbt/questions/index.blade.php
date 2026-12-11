@extends(app(\App\Services\Tenancy\TenantContext::class)->layout())
@section('title','Question bank')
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
<div class="ev-page-heading"><div><span class="ev-eyebrow">COMPUTER-BASED TESTING</span><h1>{{ $group->name }}</h1><p>Questions in the selected classification.</p></div><div class="qb-actions">
<a class="cat-secondary" href="{{ $url('index',['kind'=>$kind]) }}">Back to repository</a>
<?php if($can('export')) { ?><a class="cat-secondary" href="{{ $url('export',$filters) }}">Export index</a><?php } ?>
<?php if($import) { ?><a class="cat-secondary" href="{{ $url('import',['kind'=>$kind,'item'=>$item]) }}">Import questions</a><?php } ?>
<?php if($can('create')) { ?><a class="cat-primary" href="{{ $url('create',[match($kind){'subjects'=>'subject_id','topics'=>'topic_id','banks'=>'bank_id'}=>$item]) }}">Add question</a><?php } ?>
</div></div>
<div class="qb-panel"><strong>Classification availability: {{ $group->name }}</strong><p>Access mode: {{ ['exam'=>'Examination only','practice'=>'Practice only','both'=>'Examination and practice'][$group->access_mode]??'Unknown' }}. Parent restrictions override individual question settings.</p>
@include('client-admin.cbt.questions.controls',['targetKind'=>$kind,'targetId'=>$item,'target'=>$group])
</div>
<div class="qb-stats"><article><span>Total questions</span><h2>{{ $total }}</h2></article><article><span>Active questions</span><h2>{{ $active }}</h2></article><article><span>Remaining capacity</span><h2>{{ $remaining??'Unlimited' }}</h2></article></div>
<form class="qb-panel qb-grid" method="GET"><label>Search<input name="q" value="{{ $filters['q']??'' }}"></label>
<?php foreach(['subject'=>$subjects,'bank'=>$banks,'topic'=>$topics] as $key=>$items) { if($key===match($kind){'subjects'=>'subject','topics'=>'topic','banks'=>'bank'})continue; ?><label>{{ ucfirst($key) }}<select name="{{ $key }}"><option value="">All</option><?php foreach($items as $choice) { ?><option value="{{ $choice->id }}" {{ (string)($filters[$key]??'')===(string)$choice->id?'selected':'' }}>{{ $choice->name }}</option><?php } ?></select></label><?php } ?>
<?php foreach(['type'=>\App\Services\Cbt\QuestionBankService::TYPES,'difficulty'=>['easy','medium','hard'],'status'=>['draft','active','archived']] as $key=>$items) { ?><label>{{ ucfirst($key) }}<select name="{{ $key }}"><option value="">All</option><?php foreach($items as $choice) { ?><option value="{{ $choice }}" {{ ($filters[$key]??'')===$choice?'selected':'' }}>{{ ucfirst(str_replace('_',' ',$choice)) }}</option><?php } ?></select></label><?php } ?>
<div class="qb-actions"><button class="cat-primary">Filter</button><a class="cat-secondary" href="{{ $url('directory',['kind'=>$kind,'item'=>$item]) }}">Clear</a></div></form>
<?php if($can('purge')||$can('lock')||$can('availability')||$can('delete')) { ?>
<form id="qb-bulk" method="POST" class="qb-panel qb-actions" action="{{ $url('manage',['kind'=>$kind,'item'=>$item]) }}">
@csrf
<input type="hidden" name="selected_only" value="1"><label>Bulk action<select name="action"><?php foreach(['lock'=>'lock','unlock'=>'lock','enable'=>'availability','disable'=>'availability','mode'=>'availability','archive'=>'delete','restore'=>'delete','purge'=>'purge'] as $action=>$perm) { if($can($perm)) { ?><option value="{{ $action }}">{{ $action==='mode'?'Change access mode':ucfirst($action) }}</option><?php } } ?></select></label><?php if($can('availability')) { ?><label data-bulk-mode>Access mode (for Change access mode)<select name="mode"><option value="exam">Examination only</option><option value="practice">Practice only</option><option value="both">Examination and practice</option></select></label><?php } ?><label data-bulk-confirm>Type DELETE for permanent deletion<input name="confirm"></label><span data-bulk-count role="status">0 selected</span><button class="cat-primary">Apply selected</button></form><?php } ?>
<div class="ev-card qb-panel qb-table"><table class="client-table"><thead><tr><th><input type="checkbox" aria-label="Select all questions on this page" data-bulk-all> Select</th><th>Question</th><th>Subject / bank</th><th>Type / difficulty</th><th>Marks</th><th>Status</th><th>Actions</th></tr></thead><tbody>
<?php foreach($rows as $row) { ?><tr><td><input type="checkbox" name="ids[]" form="qb-bulk" value="{{ $row->id }}" aria-label="Select question"></td><td>{{ \Illuminate\Support\Str::limit($row->body,120) }}<small>Version {{ $row->version }}</small></td><td>{{ $row->subject??'—' }}<small>{{ $row->bank }} · {{ $row->topic??'No topic' }}</small></td><td>{{ str_replace('_',' ',$row->type) }}<small>{{ ucfirst($row->difficulty) }}</small></td><td>{{ $row->marks }}</td><td>{{ ucfirst($row->status) }}<small>{{ $row->is_enabled?'Enabled':'Disabled' }} · {{ ['exam'=>'Examination only','practice'=>'Practice only','both'=>'Examination and practice'][$row->access_mode]??'Unknown' }}</small><?php if(!$row->practice_diagnostic) { ?><small>Practice: {{ $row->practice_exclusion==='unsupported_type'?'Unsupported type — choose an objective question for practice.':'Eligible' }}</small><?php } ?><?php if(!$row->exam_diagnostic) { ?><small>Exam: Eligible</small><?php } ?><?php foreach(['Exam'=>$row->exam_diagnostic,'Practice'=>$row->practice_diagnostic] as $label=>$detail) { if(!$detail)continue; ?><small>{{ $label }}: {{ $detail['name'] }} ({{ $detail['type'] }}) — {{ $detail['setting'] }}. {{ $can('availability')?$detail['instruction']:'Ask an authorised Question Bank administrator.' }} <?php if($detail['kind']!=='questions') { ?><a href="{{ $url('directory',['kind'=>$detail['kind'],'item'=>$detail['id']]) }}">Open {{ $detail['type'] }}</a><?php } ?></small><?php } ?></td><td><div class="qb-actions"><a class="cat-secondary" href="{{ $url('show',['question'=>$row->id]) }}">Preview</a><?php if($can('edit')&&$row->status!=='archived'&&!$row->effective_locked) { ?><a class="cat-secondary" href="{{ $url('edit',['question'=>$row->id]) }}">Edit</a><?php } ?></div><small>{{ $row->protected?'Referenced / protected':'Not referenced' }} · {{ $row->effective_locked?'Locked':'Unlocked' }}</small>
@include('client-admin.cbt.questions.controls',['targetKind'=>'questions','targetId'=>$row->id,'target'=>$row])
</td></tr><?php } ?>
<?php if($rows->isEmpty()) { ?><tr><td colspan="7">No questions found. Create a subject and bank first.</td></tr><?php } ?>
</tbody></table></div>
@include('super-admin.catalog.pagination',['pages'=>$rows])
<script src="{{ asset('js/eduvelis-question-bulk.js') }}" defer></script>
@endsection
