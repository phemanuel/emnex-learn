@extends(app(\App\Services\Tenancy\TenantContext::class)->layout())
@section('title','Institution document branding')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/eduvelis-review.css') }}?v=4811">
@endpush
@section('content')
<?php $ctx=app(\App\Services\Tenancy\TenantContext::class);$url=route($ctx->routeName('admin.branding.update'),['tenantSlug'=>$tenant->slug]); ?>
@include('super-admin.catalog.feedback')
<div class="ev-page-heading"><div><h1>Institution document branding</h1><p>Upload your institution logo once. It will appear on the examination scripts and result summaries generated here. Future document modules must use the shared document header.</p></div></div>
<div class="ev-card client-panel"><h2>Current document header</h2><?php $documentTitle='Document preview'; ?>@include('components.eduvelis.document-header')
<p>PNG, JPEG or WebP; maximum 2 MB and 2000 × 2000 pixels. A transparent PNG is recommended. Your logo is not shared with other institutions.</p>
<form class="cat-form" method="POST" action="{{ $url }}" enctype="multipart/form-data">@csrf<input type="hidden" name="operation" value="upload"><label>Choose institution logo<input type="file" name="logo" accept="image/png,image/jpeg,image/webp" required></label><button class="cat-primary" type="submit">Upload and save logo</button></form>
<?php if($logo) { ?><form method="POST" action="{{ $url }}">@csrf<input type="hidden" name="operation" value="remove"><p>Removing the logo affects future document views, not previously printed copies.</p><button class="cat-secondary" type="submit">Remove institution logo</button></form><?php } ?>
<p>Documents use the current logo when opened. Previously downloaded or printed documents do not change.</p></div>
@endsection
