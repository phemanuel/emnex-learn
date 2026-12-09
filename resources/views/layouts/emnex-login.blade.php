<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>
    <link rel="stylesheet" href="{{ asset('css/emnex-core.css') }}">
    <link rel="stylesheet" href="{{ asset('css/emnex-login.css') }}">
    <script src="{{ asset('js/emnex-login.js') }}" defer></script>
</head>
<body class="em-login">
    @yield('content')
</body>
</html>
