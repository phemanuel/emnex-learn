@extends(app(\App\Services\Tenancy\TenantContext::class)->layout())
@section('title','Question preview')
@push('styles')
@include('client-admin.cbt.questions.styles')
<?php if(is_file(public_path('vendor/katex/katex.min.css'))) { ?>
<link rel="stylesheet" href="{{ asset('vendor/katex/katex.min.css') }}">
<?php } ?>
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
<div class="ev-page-heading"><div><h1>Question preview</h1><p>Administrator view · Version {{ $version->version }} · {{ ucfirst($question->status) }}</p></div><a class="ev-return-link cat-secondary" href="{{ $url('index') }}">← Questions</a></div>
<form method="GET" class="qb-panel qb-actions"><label>Version<select name="version"><?php foreach($versions as $v) { ?><option value="{{ $v->version }}" {{ $v->version==$version->version?'selected':'' }}>{{ $v->version }}</option><?php } ?></select></label><button class="cat-secondary">View version</button></form>
<div class="qb-panel" id="qb-math-preview"><p class="qb-muted">{{ str_replace('_',' ',$version->type) }} · {{ \App\Services\Cbt\FlexibleGrading::label($version->type,json_decode($version->grading_config??'{}',true)) }} · {{ $version->marks }} marks</p><div class="qb-text">{{ $version->body }}</div>
<?php foreach($attachments as $a) { ?><img class="qb-image" src="{{ $url('image',['attachment'=>$a->id]) }}" alt="Question attachment"><?php } ?>
<?php foreach($options as $o) { ?><div class="qb-preview-option {{ $o->is_correct?'qb-correct':'' }}">{{ $o->position }}. {{ $o->body }} {{ $o->is_correct?'(Correct)':'' }}</div><?php } ?>
<?php $scheme=json_decode($version->grading_config??'{}',true);if(!empty($scheme['criteria'])) { ?><h3>Weighted marking criteria</h3><div class="qb-text">{{ \App\Services\Cbt\FlexibleGrading::text($scheme['criteria']) }}</div><?php } ?>
<?php if($version->type==='fill_blank'||(json_decode($version->grading_config??'{}',true)['method']??'')==='exact') { ?><h3>Accepted answers</h3><div class="qb-text">{{ implode("\n",json_decode($version->answer_key??'{}',true)['accepted']??[]) }}</div><?php } ?>
<h3>Explanation / marking notes</h3><div class="qb-text">{{ $version->explanation??'None' }}</div></div>
<div class="qb-actions">
<?php if($can('edit')&&$question->status!=='archived') { ?><a class="cat-primary" href="{{ $url('edit',['question'=>$question->id]) }}">Edit latest version</a><?php } ?>
<?php if($can('create')) { ?><form method="POST" action="{{ $url('duplicate',['question'=>$question->id]) }}">
@csrf
<button class="cat-secondary">Duplicate latest as draft</button></form><?php } ?>
<?php if($can('delete')) { ?><form method="POST" action="{{ $url('status',['question'=>$question->id]) }}">
@csrf
@method('PATCH')
<input type="hidden" name="status" value="{{ $question->status==='archived'?'draft':'archived' }}"><button class="cat-secondary">{{ $question->status==='archived'?'Restore as draft':'Archive question' }}</button></form><?php } ?>
</div>
@endsection

@push('scripts')
<?php if(is_file(public_path('vendor/katex/katex.min.js')) && is_file(public_path('vendor/katex/contrib/auto-render.min.js'))) { ?>
<script src="{{ asset('vendor/katex/katex.min.js') }}" defer></script>
<script src="{{ asset('vendor/katex/contrib/auto-render.min.js') }}" defer></script>
<script src="{{ asset('js/eduvelis-question-math.js') }}" defer></script>
<?php } ?>
@endpush
