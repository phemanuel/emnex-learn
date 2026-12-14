<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="csrf-token" content="{{ csrf_token() }}"><title>Eduvelis · Student portal</title><link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}"><link rel="alternate icon" href="{{ asset('favicon.ico') }}"><link rel="stylesheet" href="{{ asset('css/eduvelis-candidate.css') }}?v=4918">
<?php if(is_file(public_path('vendor/katex/katex.min.js'))) { ?><link rel="stylesheet" href="{{ asset('vendor/katex/katex.min.css') }}"><script defer src="{{ asset('vendor/katex/katex.min.js') }}"></script><script defer src="{{ asset('vendor/katex/contrib/auto-render.min.js') }}"></script><?php } ?>

<!-- eduvelis-compact-interface:start -->
<link rel="stylesheet" href="{{ asset('css/eduvelis-compact.css') }}?v=4811">
<meta name="ev-compact-errors" content="{{ isset($errors)&&$errors->any()?'1':'0' }}">
<script defer src="{{ asset('js/eduvelis-compact.js') }}?v=481"></script>
<!-- eduvelis-compact-interface:end -->

<!-- eduvelis-interface-accessibility:start -->
<link rel="stylesheet" href="{{ asset('css/eduvelis-contrast.css') }}?v=4811">
<link rel="stylesheet" href="{{ asset('css/eduvelis-dialog.css') }}?v=4811">
<script src="{{ asset('js/eduvelis-dialog.js') }}?v=4811"></script>
<!-- eduvelis-interface-accessibility:end -->

<!-- eduvelis-toast:assets -->
<link rel="stylesheet" href="{{ asset('css/eduvelis-toast.css') }}?v=4912">
<script src="{{ asset('js/eduvelis-toast.js') }}?v=4912" defer></script>
<!-- eduvelis-assessment-brand:css -->
<link rel="stylesheet" href="{{ asset('css/eduvelis-assessment-brand.css') }}?v=4915">
<link rel="stylesheet" href="{{ asset('css/eduvelis-navigation-metrics.css') }}?v=4941">
</head><body>
<?php $slug=request()->route('tenantSlug'); $ctx=app(\App\Services\Tenancy\TenantContext::class); ?>
<header class="cp-header sp-header"><a class="cp-brand sp-brand" href="{{ route('candidate.home',['tenantSlug'=>$slug]) }}"><span class="sp-brand-mark"><x-eduvelis.icon name="brand"/></span><span class="sp-brand-word">Eduvelis <small>Student portal</small></span></a><nav class="sp-nav" aria-label="Student navigation"><a class="{{ request()->routeIs('candidate.home')?'sp-active':'' }}" href="{{ route('candidate.home',['tenantSlug'=>$slug]) }}">Home</a><?php if(app(\App\Services\Authorization\CandidateAccess::class)->cbtEnabled($ctx->tenant()->id)){ ?><a class="{{ request()->routeIs('candidate.cbt','candidate.details','candidate.attempt')?'sp-active':'' }}" href="{{ route('candidate.cbt',['tenantSlug'=>$slug]) }}">CBT</a><a class="{{ request()->routeIs('candidate.results.*')?'sp-active':'' }}" href="{{ route('candidate.results.index',['tenantSlug'=>$slug]) }}">My results</a><?php } ?><a class="{{ request()->routeIs('candidate.learning')?'sp-active':'' }}" href="{{ route('candidate.learning',['tenantSlug'=>$slug]) }}">E-learning</a></nav><details class="sp-account"><summary><span class="sp-avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name,0,1)) }}</span><span class="sp-account-name">{{ auth()->user()->name }}<small>Student account</small></span><x-eduvelis.icon name="down"/></summary><div class="sp-dropdown"><a href="{{ route('candidate.profile',['tenantSlug'=>$slug]) }}">My profile</a><a href="{{ route('workspace.index') }}">Switch workspace</a><a href="{{ route('password.change') }}">Change password</a><form method="post" action="{{ route('logout') }}">@csrf<button type="submit" class="cp-secondary">Sign out</button></form></div></details></header>
<!-- eduvelis-assessment-brand:header -->
<?php if(request()->routeIs('candidate.cbt','candidate.details','candidate.attempt')) { ?>
@include('components.eduvelis.assessment-brand-header')
<?php } ?>
<main class="cp-main">
<?php if($errors->any()) { ?><div class="cp-error" role="alert"><?php foreach($errors->all() as $message) { ?><p>{{ $message }}</p><?php } ?></div><?php } ?>
@yield('content')
</main>
<!-- eduvelis-assessment-brand:footer -->
<?php if(request()->routeIs('candidate.cbt','candidate.details','candidate.attempt')) { ?>
@include('components.eduvelis.assessment-brand-footer')
<?php } ?>
<footer class="sp-footer">© {{ date('Y') }} Eduvelis <span>Learn. Assess. Advance.</span></footer><script defer src="{{ asset('js/eduvelis-candidate.js') }}?v=4918"></script>
<!-- eduvelis-toast:feed -->
@include('components.eduvelis.toast-feed')
</body></html>
