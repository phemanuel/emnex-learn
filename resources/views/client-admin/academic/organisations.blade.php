@extends('layouts.eduvelis-admin')
@section('title','Academic structure')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/eduvelis-catalog.css') }}">
@endpush
@section('content')
<div class="ev-page-heading"><div><h1>Academic structure</h1><p>Select an active organisation to manage its academic structure.</p></div></div>
<div class="qb-panel"><table class="client-table"><thead><tr><th>Organisation</th><th>Action</th></tr></thead><tbody>
<?php foreach($organisations as $org) { ?><tr><td>{{ $org->name }}</td><td><a class="cat-primary" href="{{ route('super-admin.operational.academic.index',['tenantSlug'=>$org->slug]) }}">Manage academic structure</a></td></tr><?php } ?>
</tbody></table></div>
@include('super-admin.catalog.pagination',['pages'=>$organisations])
@endsection
