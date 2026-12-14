<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="referrer" content="no-referrer"><title>Account security · Eduvelis</title><link rel="stylesheet" href="{{ asset('css/eduvelis-passwords.css') }}?v=4811">
<!-- eduvelis-interface-accessibility:start -->
<link rel="stylesheet" href="{{ asset('css/eduvelis-contrast.css') }}?v=4811">
<link rel="stylesheet" href="{{ asset('css/eduvelis-dialog.css') }}?v=4811">
<script src="{{ asset('js/eduvelis-dialog.js') }}?v=4811"></script>
<!-- eduvelis-interface-accessibility:end -->

<!-- eduvelis-toast:assets -->
<link rel="stylesheet" href="{{ asset('css/eduvelis-toast.css') }}?v=4912">
<script src="{{ asset('js/eduvelis-toast.js') }}?v=4912" defer></script>
<link rel="stylesheet" href="{{ asset('css/eduvelis-navigation-metrics.css') }}?v=4941"></head><body><main class="pw-card"><div class="pw-brand">Eduvelis <small>ACCOUNT SECURITY</small></div><h1>Reset account password</h1>
@include('components.eduvelis.module-guide')
<p>Generate a new temporary password for <strong>{{ $target->name }}</strong> ({{ $target->email ?? 'No email registered — student login ID sign-in' }}). Their old password and sessions will become invalid.</p><?php if($target->student_login_id!==null) { ?><p>Student login ID: <strong>{{ $target->student_login_id }}</strong>. Sign in at <a href="{{ route('login.student') }}">Student sign in</a>. No institution code is needed.</p><?php } ?><?php if($errors->any()){ ?><div class="pw-error" role="alert"><?php foreach($errors->all() as $error){ ?><p>{{ $error }}</p><?php } ?></div><?php } ?><form method="POST" action="{{ url()->current() }}" autocomplete="off">
@csrf
<label>Your own administrator login password<input type="password" name="current_password" autocomplete="current-password" required></label><p>Enter the password you use to sign in as an administrator. This verifies your identity; you do not need the account holder’s existing password. Your own password will not change.</p><label class="pw-check"><input type="checkbox" name="confirm" value="1" required> Confirm reset of this account’s password</label><button type="submit">Generate temporary password</button></form><a class="ev-return-link" href="{{ $back }}">← Cancel</a></main>
<!-- eduvelis-toast:feed -->
@include('components.eduvelis.toast-feed')
</body></html>