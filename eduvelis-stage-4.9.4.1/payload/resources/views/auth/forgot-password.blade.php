@extends('layouts.emnex-auth')
@section('title','Forgot password')
@section('content')
<h1>Forgot your password?</h1><p>Enter your email address to request a password reset link.</p>
<form method="POST" action="{{ route('password.email') }}">@csrf<label for="email">Email address</label><input id="email" type="email" name="email" required autocomplete="email" value="{{ old('email') }}"><button type="submit">Send reset link</button></form><a class="ev-return-link recovery-back" href="{{ route('login') }}">← Back to sign in</a>
@endsection
