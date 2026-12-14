@extends('layouts.eduvelis-admin')
@section('title','Edit client')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/eduvelis-catalog.css') }}">
<link rel="stylesheet" href="{{ asset('css/eduvelis-clients.css') }}">
@endpush
@section('content')
@include('super-admin.catalog.feedback')
<div class="ev-page-heading"><div><h1>Edit {{ $tenant->name }}</h1><p>Update organisation details. Workspace slug and subscription are unchanged.</p></div><a class="ev-return-link cat-secondary" href="{{ route('super-admin.clients.show',$tenant) }}">← Client details</a></div>
<form class="cat-form ev-card client-panel" action="{{ route('super-admin.clients.update',$tenant) }}" method="POST">
    @csrf
    @method('PUT')
    @include('super-admin.clients.fields',['tenant'=>$tenant])
    <div class="cat-actions"><button class="cat-primary">Save organisation</button></div>
</form>
@endsection
