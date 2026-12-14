<!doctype html>
<html lang="{{ str_replace('_','-',app()->getLocale()) }}">
<head><link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}"><link rel="alternate icon" href="{{ asset('favicon.ico') }}"><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Your workspaces · {{ config('app.name') }}</title>
<link rel="stylesheet" href="{{ asset('css/emnex-core.css') }}?v=4811"><link rel="stylesheet" href="{{ asset('css/eduvelis-workspaces.css') }}">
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
<link rel="stylesheet" href="{{ asset('css/eduvelis-navigation-metrics.css') }}?v=4941"></head>
<body class="ws-body">
<header class="ws-header"><div class="ws-header-inner"><div class="ws-brand"><span class="ws-brand-icon"><x-eduvelis.icon name="brand" /></span>{{ config('app.name') }}</div><div class="ws-account"><span class="ws-avatar">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()->name,0,1)) }}</span><span class="ws-user">{{ auth()->user()->name }}</span><form method="POST" action="{{ route('logout') }}">@csrf<button class="ws-signout" type="submit"><x-eduvelis.icon name="logout" /> Sign out</button></form></div></div></header>
<main class="ws-main">
@include('components.eduvelis.module-guide')

<div class="ws-intro"><span class="ws-kicker">YOUR EDUCATION WORKSPACE</span><h1>Welcome back, {{ auth()->user()->name }}.</h1><p>{{ $workspaces->isEmpty() ? 'Your account is signed in, but no workspace is currently available.' : 'Choose a workspace to continue. Your access is based on your assigned roles.' }}</p></div>
@if($workspaces->isEmpty())
<section class="ws-empty"><span class="ws-icon"><x-eduvelis.icon name="layers" /></span><h2>No available workspaces</h2><p>Contact your organisation administrator to request access, or sign out to use another account.</p></section>
@else
<div class="ws-count">{{ $workspaces->count() }} available workspaces</div>
<div class="ws-grid">@foreach($workspaces as $workspace)<x-eduvelis.workspace-card :title="$workspace['title']" :description="$workspace['description']" :role="$workspace['role']" :icon="$workspace['icon']" :tone="$workspace['tone']" :action="$workspace['action']" :url="$workspace['url']" />@endforeach</div>
@endif
</main><footer class="ws-footer">© {{ now()->year }} {{ config('app.name') }} · Learn. Assess. Advance.</footer>

<!-- eduvelis-toast:feed -->
@include('components.eduvelis.toast-feed')
</body></html>
