<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>
    <link rel="stylesheet" href="{{ asset('css/emnex-core.css') }}">
    <link rel="stylesheet" href="{{ asset('css/emnex-login.css') }}?v=522">
    <script src="{{ asset('js/emnex-login.js') }}?v=522" defer></script>

<!-- eduvelis-compact-interface:start -->
<link rel="stylesheet" href="{{ asset('css/eduvelis-compact.css') }}?v=481">
<meta name="ev-compact-errors" content="{{ isset($errors)&&$errors->any()?'1':'0' }}">
<script defer src="{{ asset('js/eduvelis-compact.js') }}?v=481"></script>
<!-- eduvelis-compact-interface:end -->
</head>
<body class="em-login">
    @yield('content')
</body>
</html>
