@extends('layouts.eduvelis-admin')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/eduvelis-catalog.css') }}">
<link rel="stylesheet" href="{{ asset('css/eduvelis-permissions.css') }}?v=4811">
@endpush
@section('title', 'Permissions')
@section('content')
@include('super-admin.catalog.feedback')
<div class="ev-page-heading"><div><span class="ev-eyebrow">ADMINISTRATION &amp; SECURITY</span><h1>Permission registry</h1><p>All registered platform and client permissions, including planned capabilities.</p></div></div>
<form method="GET" class="cat-filter"><label>Search<input name="q" value="{{ $q }}"></label><label>Scope<select name="scope"><option value="">All scopes</option><option value="platform" <?php echo $scope==='platform'?'selected':''; ?>>Platform</option><option value="tenant" <?php echo $scope==='tenant'?'selected':''; ?>>Client</option></select></label><button class="cat-secondary">Filter</button></form>
<div class="ev-card ev-table-wrap"><table><thead><tr><th>Permission</th><th>Module / feature</th><th>Scope</th><th>Status</th></tr></thead><tbody>
<?php foreach ($rows as $p) { ?><tr><td>{{ $p->name }}<br><code>{{ $p->code }}</code></td><td>{{ $p->module_code ?? 'Unregistered' }}<br>{{ $p->feature_code ?? '—' }}</td><td>{{ ucfirst($p->scope) }}</td><td><span class="ep-state {{ $p->is_implemented ? 'ep-ready' : '' }}">{{ $p->is_implemented ? 'Implemented' : 'Planned / inactive' }}</span></td></tr><?php } ?>
<?php if ($rows->isEmpty()) { ?><tr><td colspan="4">No permissions found.</td></tr><?php } ?>
</tbody></table></div>
@include('super-admin.catalog.pagination',['pages'=>$rows])
@endsection
