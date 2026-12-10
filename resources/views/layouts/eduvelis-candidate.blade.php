<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="csrf-token" content="{{ csrf_token() }}"><title>Eduvelis · Candidate portal</title><link rel="stylesheet" href="{{ asset('css/eduvelis-candidate.css') }}">
<?php if(is_file(public_path('vendor/katex/katex.min.js'))) { ?><link rel="stylesheet" href="{{ asset('vendor/katex/katex.min.css') }}"><script defer src="{{ asset('vendor/katex/katex.min.js') }}"></script><script defer src="{{ asset('vendor/katex/contrib/auto-render.min.js') }}"></script><?php } ?>
</head><body>
<?php $slug=request()->route('tenantSlug'); $ctx=app(\App\Services\Tenancy\TenantContext::class); ?>
<header class="cp-header"><a class="cp-brand" href="{{ route('candidate.home',['tenantSlug'=>$slug]) }}">Eduvelis <span>Candidate portal</span></a><div class="cp-account"><span>{{ auth()->user()->name }}</span><a href="{{ route('candidate.profile',['tenantSlug'=>$slug]) }}">Profile</a><a href="{{ route('workspace.index') }}">Workspaces</a><a href="{{ route('password.change') }}">Password</a><form method="post" action="{{ route('logout') }}">@csrf<button type="submit" class="cp-secondary">Sign out</button></form></div></header>
<main class="cp-main">
<?php if($errors->any()) { ?><div class="cp-error" role="alert"><?php foreach($errors->all() as $message) { ?><p>{{ $message }}</p><?php } ?></div><?php } ?>
@yield('content')
</main><script defer src="{{ asset('js/eduvelis-candidate.js') }}"></script></body></html>
