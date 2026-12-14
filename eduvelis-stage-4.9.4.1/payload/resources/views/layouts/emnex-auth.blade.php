<!doctype html>
<html lang="{{ str_replace('_','-',app()->getLocale()) }}"><head><link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}"><link rel="alternate icon" href="{{ asset('favicon.ico') }}"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>@yield('title','Account access') · {{ config('app.name') }}</title><link rel="stylesheet" href="{{ asset('css/emnex-core.css') }}?v=4811"><link rel="stylesheet" href="{{ asset('css/eduvelis-recovery.css') }}?v=4811">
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
<link rel="stylesheet" href="{{ asset('css/eduvelis-navigation-metrics.css') }}?v=4941">
</head>
<body class="recovery-body"><main class="recovery-shell"><aside class="recovery-aside"><div class="recovery-brand"><x-eduvelis.icon name="brand" /> {{ config('app.name') }}</div><div><h2>Secure access.<br><span>Connected learning.</span></h2><p>Get back to your education workspace securely.</p></div><small>Learn. Assess. Advance.</small></aside><section class="recovery-main"><div class="recovery-form"><div class="recovery-mobile">{{ config('app.name') }}</div>@if(session('status'))<p class="notice" role="status">{{ session('status') }}</p>@endif @if($errors->any())<div class="error" role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif @yield('content')</div></section></main>
<!-- eduvelis-toast:feed -->
@include('components.eduvelis.toast-feed')
</body></html>
