@extends('layouts.emnex-auth')
@section('title','Reset password')
@section('content')
<h1>Choose a new password</h1><p>Use at least 12 characters for your new password.</p><form method="POST" action="{{ route('password.update') }}">@csrf<input type="hidden" name="token" value="{{ $token }}"><label for="email">Email address</label><input id="email" type="email" name="email" value="{{ old('email',$email) }}" required autocomplete="email"><label for="password">New password</label><input id="password" type="password" name="password" minlength="12" required autocomplete="new-password"><label for="confirmation">Confirm password</label><input id="confirmation" type="password" name="password_confirmation" minlength="12" required autocomplete="new-password"><button type="submit">Reset password</button></form><a class="ev-return-link recovery-back" href="{{ route('login') }}">← Back to sign in</a>
@endsection
