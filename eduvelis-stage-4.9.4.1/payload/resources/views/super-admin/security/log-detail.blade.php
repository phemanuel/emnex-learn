
@extends('layouts.eduvelis-admin')


@push('styles')

<link rel="stylesheet" href="{{ asset('css/eduvelis-catalog.css') }}">

@endpush


@section('title', 'Audit details')


@section('content')


@include('super-admin.catalog.feedback')

<div class="ev-page-heading"><div><span class="ev-eyebrow">ADMINISTRATION &amp; SECURITY</span><h1>Audit details</h1><p>Read-only record of the event.</p></div></div><div class="ev-card cat-form"><h2>{{ $row->description ?? $row->action }}</h2><p>{{ $row->module }} · {{ $row->action }} · {{ $row->outcome }}</p><p>{{ $row->created_at }} · Request {{ $row->request_id ?? '—' }}</p><p>Actor ID: {{ $row->actor_user_id ?? $row->actor_membership_id ?? 'System / guest' }}</p><p>Device: {{ $row->user_agent ?? '—' }}</p><pre style="white-space:pre-wrap;overflow-wrap:anywhere">{{ json_encode(json_decode($row->metadata ?? '{}',true),JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE) }}</pre><a class="ev-return-link cat-secondary" href="{{ route('super-admin.activity-logs.index',['scope'=>$scope]) }}">← Back to logs</a></div>

@endsection

