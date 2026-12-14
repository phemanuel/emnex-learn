@extends(app(\App\Services\Tenancy\TenantContext::class)->layout())
@section('title','Import questions')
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
<div class="ev-page-heading"><div><h1>Bulk question import</h1><p>Upload, validate, preview and confirm questions.</p></div><a class="ev-return-link cat-secondary" href="{{ $scope?$url('directory',$scope):$url('index') }}">← Question directory</a></div>
<div class="qb-stats"><article><h2>1. Template</h2><div class="qb-actions"><a class="cat-primary" href="{{ $url('import.template',['format'=>'xlsx']+$scope) }}">Excel</a><a class="cat-secondary" href="{{ $url('import.template',['format'=>'csv']+$scope) }}">CSV</a></div></article><article><h2>2. Upload</h2><form method="POST" action="{{ $url('import.preview',$scope) }}" enctype="multipart/form-data">
@csrf
<label>File<input type="file" name="file" accept=".xlsx,.csv" required></label><button class="cat-primary">Validate &amp; preview</button></form></article><article><h2>{{ $remaining??'Unlimited' }}</h2><span>Remaining question capacity</span></article></div>
<div class="qb-panel"><h2>Template rules</h2><p>Create subjects, banks and topics first. Use exact subject code and bank/topic names. Replace the sample row. Maximum 200 rows and 2 MB. Use a single sheet; no formulas.</p><p>Types: single_choice, multiple_choice, true_false, fill_blank, short_answer, essay. Separate options and correct option numbers using | (e.g. A|B|C and 1|3). True/False: 1=True, 2=False. Accepted answers separated by |. Status: draft or active. No images through spreadsheets.</p><details class="ev-compact-native"><summary>Flexible grading import columns</summary><p>Grading Method: manual, exact, criteria or hybrid. Leave blank to retain default grading. Exact is for short answers only; supply Accepted Answers. For criteria or hybrid, put each weighted point on a separate line in the Marking Criteria cell (e.g. 2 | processor | CPU). Old 13-column templates remain supported.</p></details></div>
<?php if($batch) { $valid=count(array_filter($batch['rows'],fn($r)=>!$r['errors']));$rejected=count($batch['rows'])-$valid; ?>
<div class="qb-panel"><h2>3. Review import</h2><p>{{ $valid }} valid · {{ $rejected }} rejected. Preview expires in 30 minutes.</p><div class="qb-table"><table class="client-table"><thead><tr><th>Row</th><th>Question</th><th>Validation</th></tr></thead><tbody><?php foreach($batch['rows'] as $row) { ?><tr><td>{{ $row['line'] }}</td><td>{{ \Illuminate\Support\Str::limit($row['cells'][4],150) }}</td><td>{{ $row['errors']?implode('; ',$row['errors']):'Ready' }}</td></tr><?php } ?></tbody></table></div><div class="qb-actions">
<?php if($rejected) { ?><a class="cat-secondary" href="{{ $url('import.errors',$scope) }}">Download errors before confirming</a><?php } ?>
<?php if($valid&&($remaining===null||$valid<=$remaining)) { ?><form method="POST" action="{{ $url('import.confirm',$scope) }}">
@csrf
<input type="hidden" name="token" value="{{ $batch['token'] }}"><button class="cat-primary">Confirm {{ $valid }} questions</button></form><?php } else { ?><p>Import blocked: no valid rows or insufficient capacity.</p><?php } ?></div></div><?php } ?>
@endsection
