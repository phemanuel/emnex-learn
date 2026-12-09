
@extends('layouts.eduvelis-admin')


@push('styles')

<link rel="stylesheet" href="{{ asset('css/eduvelis-catalog.css') }}">

@endpush


@section('title', 'Activity logs')


@section('content')


@include('super-admin.catalog.feedback')

<div class="ev-page-heading"><div><span class="ev-eyebrow">ADMINISTRATION &amp; SECURITY</span><h1>Activity logs</h1><p>Review platform and organisation audit events.</p></div><?php if (auth()->check() && app(\App\Services\Authorization\AccessService::class)->platform(auth()->user(), 'activity.export')) { ?><a class="cat-primary" href="{{ route('super-admin.activity-logs.export',request()->only(['scope','module','action','actor','tenant','from','to'])) }}">Export CSV</a><?php } ?></div><form method="GET" class="cat-filter"><label>Scope<select name="scope"><option value="platform" <?php echo ($scope==='platform') ? 'selected' : ''; ?>>Platform</option><option value="tenant" <?php echo ($scope==='tenant') ? 'selected' : ''; ?>>Organisations</option></select></label> <?php foreach (['module','action','actor','tenant','from','to'] as $field) { ?><label>{{ ucfirst($field) }}<input name="{{ $field }}" type="{{ in_array($field,['from','to'])?'date':'text' }}" value="{{ request($field) }}"></label><?php } ?><button class="cat-secondary">Filter</button></form><div class="ev-card ev-table-wrap"><table><thead><tr><th>Event</th><th>Actor</th><th>Module</th><th>Outcome</th><th>Time</th><th></th></tr></thead><tbody><?php $__eduvelisEmpty1 = true; foreach ($rows as $log) { $__eduvelisEmpty1 = false; ?><tr><td><strong>{{ $log->description ?? $log->action }}</strong><small>{{ $log->action }} {{ $log->organisation ?? '' }}</small></td><td>{{ $log->actor ?? 'System / guest' }}</td><td>{{ $log->module }}</td><td>{{ $log->outcome }}</td><td>{{ $log->created_at }}</td><td><?php if (auth()->check() && app(\App\Services\Authorization\AccessService::class)->platform(auth()->user(), 'activity.details')) { ?><a class="cat-secondary" href="{{ route('super-admin.activity-logs.show',[$scope,$log->id]) }}">Details</a><?php } ?></td></tr><?php } if ($__eduvelisEmpty1) { ?><tr><td colspan="6">No activity recorded.</td></tr><?php } ?></tbody></table></div>
@include('super-admin.catalog.pagination',['pages'=>$rows])


@endsection

