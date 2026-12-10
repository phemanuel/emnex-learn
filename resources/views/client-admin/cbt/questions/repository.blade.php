@extends(app(\App\Services\Tenancy\TenantContext::class)->layout())
@section('title','Question bank')
@push('styles')
@include('client-admin.cbt.questions.styles')
@endpush
@section('content')
<?php
$ctx=app(\App\Services\Tenancy\TenantContext::class);$url=fn($n,$p=[])=>route($ctx->routeName('admin.cbt.questions.'.$n),['tenantSlug'=>$ctx->tenant()->slug]+$p);$access=app(\App\Services\Authorization\ModuleAccess::class);$can=fn($a)=>$access->allows('cbt.question_bank.'.$a);
?>
@include('super-admin.catalog.feedback')
<div class="ev-page-heading"><div><h1>Question bank</h1><p>Browse your repository by subject, topic or bank.</p></div><div class="qb-actions"><a class="cat-secondary" href="{{ $url('taxonomy') }}">Manage classifications</a><?php if($can('create')&&$access->allows('cbt.question_import.import')) { ?><a class="cat-secondary" href="{{ $url('import') }}">Import questions</a><?php } ?><?php if($can('create')) { ?><a class="cat-primary" href="{{ $url('create') }}">Add question</a><?php } ?></div></div>
<div class="qb-stats"><article><span>Total questions</span><h2>{{ $total }}</h2></article><?php foreach($counts as $label=>$count) { ?><article><span>{{ ucfirst($label) }}</span><h2>{{ $count }}</h2></article><?php } ?></div>
<div class="qb-actions"><?php foreach(['subjects'=>$academic->config()->subject_label.'s','topics'=>'Topics','banks'=>'Question banks'] as $key=>$label) { ?><a class="{{ $kind===$key?'cat-primary':'cat-secondary' }}" href="{{ $url('index',['kind'=>$key]+array_filter($af)) }}">{{ $label }}</a><?php } ?></div>
<form class="qb-panel qb-grid" method="GET"><input type="hidden" name="kind" value="{{ $kind }}"><label>Search<input name="q" value="{{ request('q') }}"></label><?php $ac=$academic->config(); if($academic->enabled('curriculum')) { foreach(['faculty_id'=>['faculties','Faculty'],'department_id'=>['departments','Department'],'programme_id'=>['programmes',$ac->programme_label],'level_id'=>['academic_levels',$ac->level_label],'academic_session_id'=>['academic_sessions','Session'],'academic_period_id'=>['academic_periods',$ac->period_label]] as $field=>[$table,$label]) { if(!$academic->enabled($table))continue; ?>
<label>{{ $label }}<select name="{{ $field }}"><option value="">All</option><?php foreach($academic->table($table)->orderBy('name')->get() as $option) { ?><option value="{{ $option->id }}" {{ (string)($af[$field]??'')===(string)$option->id?'selected':'' }}>{{ $option->name }}</option><?php } ?></select></label>
<?php } } ?><div><button class="cat-primary">Search</button></div></form>
<div class="qb-panel qb-table"><table class="client-table"><thead><tr><th>Name</th><th>Questions</th><th>Availability</th><th>Protection</th><th>Actions</th></tr></thead><tbody>
<?php foreach($rows as $row) { ?><tr><td>{{ $row->name }}<small>{{ $row->code??'' }}</small></td><td>{{ $row->question_count }}</td><td>{{ $row->effective_enabled?'Enabled':'Disabled' }}<small>{{ $row->access_mode }}</small></td><td>{{ $row->effective_locked?'Locked':'Unlocked' }}</td><td><div class="qb-actions"><a class="cat-primary" href="{{ $url('directory',['kind'=>$kind,'item'=>$row->id]) }}">View questions</a></div>
@include('client-admin.cbt.questions.controls',['targetKind'=>$kind,'targetId'=>$row->id,'target'=>$row])
</td></tr><?php } ?>
<?php if($rows->isEmpty()) { ?><tr><td colspan="5">No classifications found.</td></tr><?php } ?>
</tbody></table></div>
@include('super-admin.catalog.pagination',['pages'=>$rows])
@endsection
