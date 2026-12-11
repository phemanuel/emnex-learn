@extends(app(\App\Services\Tenancy\TenantContext::class)->layout())
@push('styles')
<?php if(app(\App\Services\Tenancy\TenantContext::class)->platformActor()!==null) { ?>
<link rel="stylesheet" href="{{ asset('css/eduvelis-catalog.css') }}">
<link rel="stylesheet" href="{{ asset('css/eduvelis-clients.css') }}">
<link rel="stylesheet" href="{{ asset('css/eduvelis-client-admin.css') }}">
<?php } ?>
@endpush
@section('title', 'Candidates')
@section('content')
@include('super-admin.catalog.feedback')
<?php $ctx=app(\App\Services\Tenancy\TenantContext::class);$slug=$ctx->tenant()->slug;$access=app(\App\Services\Authorization\AccessService::class);$can=fn($action)=>app(\App\Services\Authorization\ModuleAccess::class)->allows('cbt.candidates.'.$action); ?>
<div class="ev-page-heading"><div><span class="ev-eyebrow">COMPUTER-BASED TESTING</span><h1>Candidates</h1><p>Register candidates and organise examination groups.</p></div><div class="ca-permission-toolbar">
<?php if(app(\App\Services\Authorization\ModuleAccess::class)->allows('tenant.academic.view') && app(\App\Services\Authorization\ModuleAccess::class)->allows('tenant.academic.enrol_view') && \Illuminate\Support\Facades\Route::has($ctx->routeName('admin.academic.index'))) { ?><a class="cat-secondary" href="{{ route($ctx->routeName('admin.academic.index'),['tenantSlug'=>$slug,'kind'=>'candidate_academic_enrolments']) }}">Academic enrolments</a><?php } ?>
<?php if($can('groups_manage')){ ?><a class="cat-secondary" href="{{ route(app(\App\Services\Tenancy\TenantContext::class)->routeName('admin.cbt.groups.index'),[$slug]) }}">Groups</a><?php } ?>
<?php if($can('export')){ ?><a class="cat-secondary" href="{{ route(app(\App\Services\Tenancy\TenantContext::class)->routeName('admin.cbt.candidates.export'),array_merge(['tenantSlug'=>$slug],$filters)) }}">Export CSV</a><?php } ?>
<?php if($can('import')){ ?><a class="cat-primary" href="{{ route(app(\App\Services\Tenancy\TenantContext::class)->routeName('admin.cbt.candidates.import'),[$slug]) }}">Import candidates</a><?php } ?>
<?php if($can('create')){ ?><a class="cat-primary" href="{{ route(app(\App\Services\Tenancy\TenantContext::class)->routeName('admin.cbt.candidates.create'),[$slug]) }}">Add candidate</a><?php } ?></div></div>
<div class="ev-card client-panel"><strong>Student sign-in details</strong><p>Share the student's Login ID shown below (or their registered email) and temporary password. Student sign-in: <a href="{{ route('login.student') }}">{{ route('login.student') }}</a>. The login ID is globally unique and may differ from the institution's student number. No institution code is required.</p></div><div class="ca-grid"><article class="ca-tile"><span>Total candidates</span><h2>{{ $total }}</h2></article><article class="ca-tile"><span>Active candidates</span><h2>{{ $active }}</h2></article><article class="ca-tile"><span>Active candidate limit</span><h2>{{ $limit===null?'Unlimited':$limit }}</h2></article></div>
<form method="GET" class="cat-filter"><label>Search<input name="q" value="{{ $filters['q']??'' }}" placeholder="Name, email, login ID or candidate number"></label><label>Status<select name="status"><option value="">All statuses</option><?php foreach(['active','inactive'] as $status){ ?><option value="{{ $status }}" {{ ($filters['status']??'')===$status?'selected':'' }}>{{ ucfirst($status) }}</option><?php } ?></select></label><button class="cat-secondary">Filter</button></form>
<?php $bulk=$can('deactivate')||$can('groups_manage'); ?>
<?php if($bulk){ ?>
<form id="candidate-bulk" class="cat-filter" method="POST" action="{{ route(app(\App\Services\Tenancy\TenantContext::class)->routeName('admin.cbt.candidates.bulk'),[$slug]) }}">
@csrf
<label>Bulk action<select name="operation" required>
<?php if($can('deactivate')){ ?><option value="activate">Activate selected</option><option value="deactivate">Deactivate selected</option><?php } ?>
<?php if($can('groups_manage')){ ?><option value="group">Add selected to group</option><?php } ?>
</select></label>
<?php if($can('groups_manage')){ ?><label>Group (for group action)<select name="group_id"><option value="">Choose group</option><?php foreach(\App\Models\CandidateGroup::forTenant($ctx->tenant()->id)->orderBy('name')->get() as $g){ ?><option value="{{ $g->id }}">{{ $g->name }}</option><?php } ?></select></label><?php } ?>
<button class="cat-secondary">Apply to selected</button></form>
<?php } ?>
<div class="ev-card client-panel client-table-wrap"><table class="client-table"><thead><tr><?php if($bulk){ ?><th>Select</th><?php } ?><th>Student number</th><th>Student login ID</th><th>Name</th><th>Email</th><th>Status</th><th>Actions</th></tr></thead><tbody>
<?php foreach($rows as $row){ ?><tr><?php if($bulk){ ?><td><input type="checkbox" form="candidate-bulk" name="ids[]" value="{{ $row->id }}" aria-label="Select {{ $row->candidate_number }}"></td><?php } ?><td>{{ $row->candidate_number }}</td><td>{{ $row->student_login_id ?? "Not assigned — contact support" }}</td><td>{{ $row->name }}</td><td>{{ $row->email ?? 'No email registered' }}</td><td>{{ ucfirst($row->status) }}</td><td><div class="ca-permission-toolbar">
<?php if(($ctx->platformActor()!==null||$access->owner($ctx->membership()))&&$can('reset_password')){ ?><a class="cat-secondary" href="{{ route(app(\App\Services\Tenancy\TenantContext::class)->routeName('admin.cbt.candidates.reset-password'),[$slug,$row->id]) }}">Reset password</a><?php } ?>
<?php if($can('edit')){ ?><a class="cat-secondary" href="{{ route(app(\App\Services\Tenancy\TenantContext::class)->routeName('admin.cbt.candidates.edit'),[$slug,$row->id]) }}">Edit</a><?php } ?>
<?php if($can('deactivate')){ ?><form method="POST" action="{{ route(app(\App\Services\Tenancy\TenantContext::class)->routeName('admin.cbt.candidates.status'),[$slug,$row->id]) }}">
@csrf
@method('PATCH')
<input type="hidden" name="status" value="{{ $row->status==='active'?'inactive':'active' }}"><button class="cat-secondary">{{ $row->status==='active'?'Deactivate':'Reactivate' }}</button></form><?php } ?></div></td></tr><?php } ?>
</tbody></table><?php if($rows->isEmpty()){ ?><p>No candidates found.</p><?php } ?></div>
@include('super-admin.catalog.pagination',['pages'=>$rows])
@endsection
