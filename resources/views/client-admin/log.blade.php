@extends('layouts.eduvelis-client')
@section('title', 'Activity details')
@section('content')
@include('super-admin.catalog.feedback')
<?php $ctx=app(\App\Services\Tenancy\TenantContext::class);$slug=$ctx->tenant()->slug;$access=app(\App\Services\Authorization\AccessService::class);$owner=$access->owner($ctx->membership()); ?>
<div class="ev-page-heading"><div><h1>Activity details</h1><p>{{ $row->created_at }} · {{ $row->module }} · {{ $row->action }}</p></div><a class="ev-return-link cat-secondary" href="{{ route('admin.activity.index',[$slug]) }}">← Activity logs</a></div><section class="ev-card client-panel"><h2>{{ $row->description??$row->action }}</h2><p>Outcome: {{ $row->outcome }} · Actor membership: {{ $row->actor_membership_id??(isset(json_decode($row->metadata??'{}',true)['platform_actor_user_id'])?'Platform support':'System') }}</p><p>Request: {{ $row->request_id??'—' }}</p><pre class="ca-json">{{ json_encode(json_decode($row->metadata??'{}',true),JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE) }}</pre></section>
@endsection
