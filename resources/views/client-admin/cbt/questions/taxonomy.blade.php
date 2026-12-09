@extends(app(\App\Services\Tenancy\TenantContext::class)->layout())
@section('title','Subjects and banks')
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
<div class="ev-page-heading"><div><h1>Subjects, topics &amp; banks</h1><p>Question banks serve as categories. Create subjects before topics and banks.</p></div><a class="cat-secondary" href="{{ $url('index') }}">Question bank</a></div>
<?php foreach(['subjects'=>$subjects,'topics'=>$topics,'banks'=>$banks] as $kind=>$items) { ?>
<section class="qb-panel"><h2>{{ ucfirst($kind) }}</h2>
<?php if($can('create')) { ?><details open><summary>Add {{ rtrim($kind,'s') }}</summary><form class="qb-grid" method="POST" action="{{ $url('taxonomy.store',['kind'=>$kind]) }}">
@csrf
<label>Name<input name="name" required maxlength="150"></label>
<?php if($kind==='subjects') { ?><label>Code<input name="code" required maxlength="50" placeholder="MATH"></label><?php } else { ?><label>Subject<select name="subject_id" required><option value="">Choose subject</option><?php foreach($subjects as $s) { ?><option value="{{ $s->id }}">{{ $s->name }}</option><?php } ?></select></label><?php } ?>
<?php if($kind==='banks') { ?><label>Description<input name="description" maxlength="2000"></label><?php } ?>
<?php if($kind!=='topics') { ?><input type="hidden" name="status" value="active"><?php } ?><div><button class="cat-primary">Add {{ rtrim($kind,'s') }}</button></div></form></details><?php } ?>
<?php foreach($items as $item) { ?><details class="qb-tax-row"><summary>{{ $item->name }} {{ $kind==='subjects'?' · '.$item->code:'' }} {{ $kind!=='topics'?' · '.$item->status:'' }}</summary>
<?php if($can('edit')) { ?><form class="qb-grid" method="POST" action="{{ $url('taxonomy.update',['kind'=>$kind,'item'=>$item->id]) }}">
@csrf
@method('PUT')
<label>Name<input name="name" value="{{ $item->name }}" required></label>
<?php if($kind==='subjects') { ?><label>Code<input name="code" value="{{ $item->code }}" required></label><?php } else { ?><input type="hidden" name="subject_id" value="{{ $item->subject_id }}"><p>{{ $subjects->firstWhere('id',$item->subject_id)?->name }}</p><?php } ?>
<?php if($kind==='banks') { ?><label>Description<input name="description" value="{{ $item->description }}"></label><?php } ?>
<?php if($kind!=='topics') { ?><label>Status<select name="status"><option value="active" {{ $item->status==='active'?'selected':'' }}>Active</option><option value="inactive" {{ $item->status==='inactive'?'selected':'' }}>Inactive</option></select></label><?php } ?><div><button class="cat-secondary">Save</button></div></form><?php } ?>
</details><?php } ?>
<?php if($items->isEmpty()) { ?><p>No records yet.</p><?php } ?></section><?php } ?>
@endsection
