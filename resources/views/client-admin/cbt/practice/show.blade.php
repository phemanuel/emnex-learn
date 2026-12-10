@extends(app(\App\Services\Tenancy\TenantContext::class)->layout())
@section('title','Manage practice test')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/eduvelis-exams.css') }}">
@endpush
@section('content')
<?php
$ctx=app(\App\Services\Tenancy\TenantContext::class);$url=fn($n,$p=[])=>route($ctx->routeName('admin.cbt.practice.'.$n),['tenantSlug'=>$ctx->tenant()->slug]+$p);$can=fn($a)=>app(\App\Services\Authorization\ModuleAccess::class)->allows('cbt.practice_tests.'.$a);$s=json_decode($e->settings??'{}',true)??[];
?>
@include('client-admin.cbt.exams.feedback')
<div class="ex-heading"><div><h1>{{ $e->title }}</h1><p>{{ $e->code }} · {{ ucfirst($e->status) }}</p></div><a href="{{ $url('index') }}">Back to tests</a></div>
<div class="ex-card"><h2>Configuration</h2><div class="ex-grid"><div>Mode: {{ ucfirst($s['practice_mode']??'learning') }}</div><div>Duration: {{ $e->duration_seconds?($e->duration_seconds/60).' minutes':'Untimed' }}</div><div>Attempts: {{ $e->max_attempts?:'Unlimited' }}</div><div>Pass mark: {{ $e->pass_mark }}%</div><div>Bank: {{ $bank->name??'None' }}</div><div>Questions: {{ $pool->question_count??0 }}</div><div>Frozen versions: {{ $frozen }}</div><div>Assigned candidates: {{ $assigned }}</div><div>Opens (UTC): {{ $s['opens_at']??'Any time' }}</div><div>Closes (UTC): {{ $s['closes_at']??'No deadline' }}</div></div><p>{{ $e->description }}</p><p>{{ $e->instructions }}</p></div>
<?php if($pool&&$e->status==='draft') { ?><div class="ex-card"><h2>Current pool availability</h2><div data-pool-url="{{ $url('availability') }}" data-pool-draft="1"><input type="hidden" name="bank_id" value="{{ $pool->question_bank_id }}"><input type="hidden" name="topic_id" value="{{ $pool->topic_id }}"><input type="hidden" name="difficulty" value="{{ $pool->difficulty }}"><input type="hidden" name="question_count" value="{{ $pool->question_count }}"><div data-pool-report role="status" aria-live="polite"></div></div></div><?php } ?>
<div class="ex-card"><h2>Actions</h2><p>Published content is immutable. Duplicate to revise. Candidate delivery is not included in this stage.</p><div style="display:flex;gap:12px;flex-wrap:wrap;align-items:center">
<?php if($e->status==='draft'&&$can('edit')) { ?><a class="ex-btn" href="{{ $url('edit',['test'=>$e->id]) }}">Edit draft</a><?php } ?>
<?php if($can('create')) { ?><a class="ex-btn" href="{{ $url('duplicate',['test'=>$e->id]) }}">Duplicate</a><?php } ?>
<?php if($can('publish')) { foreach(match($e->status){'draft'=>['publish','archive'],'published'=>['disable'],'suspended'=>['enable','archive'],default=>[]} as $a) { ?><form method="POST" action="{{ $url('action',['test'=>$e->id]) }}">@csrf<input type="hidden" name="action" value="{{ $a }}"><button class="ex-btn">{{ ucfirst($a) }}</button></form><?php } } ?>
</div><?php if($e->status==='draft'&&$can('delete')) { ?><form method="POST" action="{{ $url('action',['test'=>$e->id]) }}" style="margin-top:16px">@csrf<input type="hidden" name="action" value="delete"><label>Type DELETE to permanently remove this unused draft<input name="confirm" required></label><button class="ex-btn">Delete draft</button></form><?php } ?></div>
<script src="{{ asset('js/eduvelis-pool-availability.js') }}" defer></script>
@endsection
