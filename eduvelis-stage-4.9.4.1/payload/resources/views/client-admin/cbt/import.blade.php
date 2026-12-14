@extends(app(\App\Services\Tenancy\TenantContext::class)->layout())
@push('styles')
<?php if(app(\App\Services\Tenancy\TenantContext::class)->platformActor()!==null) { ?>
<link rel="stylesheet" href="{{ asset('css/eduvelis-catalog.css') }}">
<link rel="stylesheet" href="{{ asset('css/eduvelis-clients.css') }}">
<link rel="stylesheet" href="{{ asset('css/eduvelis-client-admin.css') }}">
<?php } ?>
@endpush
@section('title', 'Import candidates')
@section('content')
@include('super-admin.catalog.feedback')
<?php $slug=app(\App\Services\Tenancy\TenantContext::class)->tenant()->slug; ?>
<div class="ev-page-heading"><div><span class="ev-eyebrow">COMPUTER-BASED TESTING</span><h1>Bulk candidate import</h1><p>Upload, review and confirm candidate registrations.</p></div><a class="ev-return-link cat-secondary" href="{{ route(app(\App\Services\Tenancy\TenantContext::class)->routeName('admin.cbt.candidates.index'),[$slug]) }}">← Back to candidates</a></div>
<div class="ca-grid"><article class="ca-tile"><h2>1. Download template</h2><p>Use the supplied columns: Full Name, Email, Candidate Number, Group Code. Format candidate numbers and group codes as text in Excel.</p><div class="ca-permission-toolbar"><a class="cat-primary" href="{{ route(app(\App\Services\Tenancy\TenantContext::class)->routeName('admin.cbt.candidates.import.template'),[$slug,'xlsx']) }}">Excel template</a><a class="cat-secondary" href="{{ route(app(\App\Services\Tenancy\TenantContext::class)->routeName('admin.cbt.candidates.import.template'),[$slug,'csv']) }}">CSV template</a></div></article><article class="ca-tile"><h2>2. Upload file</h2><form method="POST" enctype="multipart/form-data" class="cat-form" action="{{ route(app(\App\Services\Tenancy\TenantContext::class)->routeName('admin.cbt.candidates.import.preview'),[$slug]) }}">
@csrf
<label>Excel or CSV (500 rows, 2 MB maximum)<input type="file" name="file" accept=".xlsx,.csv" required></label><button class="cat-primary">Validate and preview</button></form></article></div>
<div class="ev-card client-panel"><p>Full Name is required. Email may be blank for students without email. Leave Candidate Number blank to generate one. Group Code is optional. Enter the existing code shown in Candidate Groups (not the group name). For multiple groups, separate codes with semicolons, e.g. TEST-A;TEST-B. Leave Group Code blank for no group. Existing non-empty email addresses are rejected. A globally unique student login ID is assigned automatically to each imported account. After import, open Candidates or Export CSV to retrieve the login IDs. Students without email use their login ID and password. Available active candidate capacity: <strong>{{ $remaining===null?'Unlimited':$remaining }}</strong>.</p><a class="cat-secondary" href="{{ route(app(\App\Services\Tenancy\TenantContext::class)->routeName('admin.cbt.candidates.import.errors'),[$slug]) }}">Download rejected rows CSV</a></div>
<?php if($batch){ $valid=count(array_filter($batch['rows'],fn($row)=>!$row['errors'])); $invalid=count($batch['rows'])-$valid; $fits=$remaining===null||$valid<=$remaining; ?>
<div class="ev-card client-panel client-table-wrap"><h2>3. Review import</h2><p>{{ $valid }} valid · {{ $invalid }} rejected. Preview expires after 30 minutes.</p><table class="client-table"><thead><tr><th>Row</th><th>Name</th><th>Email</th><th>Number</th><th>Group Code</th><th>Validation</th></tr></thead><tbody>
<?php foreach($batch['rows'] as $row){ ?><tr><td>{{ $row['line'] }}</td><td>{{ $row['name'] }}</td><td>{{ $row['email'] }}</td><td>{{ $row['candidate_number']?:'Auto-generated' }}</td><td>{{ $row['group'] }}</td><td>{{ $row['errors']?implode('; ',$row['errors']):'Ready' }}</td></tr><?php } ?>
</tbody></table>
<?php if(!$fits){ ?><p>Valid rows exceed capacity. Upload a smaller file or increase the subscription limit.</p><?php } ?>
<?php if($valid&&$fits){ ?><form method="POST" class="cat-form" action="{{ route(app(\App\Services\Tenancy\TenantContext::class)->routeName('admin.cbt.candidates.import.confirm'),[$slug]) }}">
@csrf
<input type="hidden" name="token" value="{{ $batch['token'] }}"><p>Only valid rows will be imported. All valid registrations must succeed together.</p><button class="cat-primary">Confirm import of {{ $valid }} candidates</button></form><?php } ?></div>
<?php } ?>
@endsection
