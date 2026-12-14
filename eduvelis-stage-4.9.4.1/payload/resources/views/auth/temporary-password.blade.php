<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="referrer" content="no-referrer"><title>Account security · Eduvelis</title><link rel="stylesheet" href="{{ asset('css/eduvelis-passwords.css') }}?v=4811">
<!-- eduvelis-interface-accessibility:start -->
<link rel="stylesheet" href="{{ asset('css/eduvelis-contrast.css') }}?v=4811">
<link rel="stylesheet" href="{{ asset('css/eduvelis-dialog.css') }}?v=4811">
<script src="{{ asset('js/eduvelis-dialog.js') }}?v=4811"></script>
<!-- eduvelis-interface-accessibility:end -->

<!-- eduvelis-toast:assets -->
<link rel="stylesheet" href="{{ asset('css/eduvelis-toast.css') }}?v=4912">
<script src="{{ asset('js/eduvelis-toast.js') }}?v=4912" defer></script>
<link rel="stylesheet" href="{{ asset('css/eduvelis-navigation-metrics.css') }}?v=4941"></head><body><main class="pw-card"><div class="pw-brand">Eduvelis <small>ACCOUNT SECURITY</small></div><h1>Temporary password</h1><p>Account: <strong>{{ $target->name }}</strong><br>{{ $target->email ?? 'No email registered — student login ID sign-in' }}</p><?php if($target->student_login_id!==null) { ?><p>Student login ID: <strong>{{ $target->student_login_id }}</strong>. Sign in at <a href="{{ route('login.student') }}">Student sign in</a>. No institution code is needed.</p><?php } ?><label>Copy this password now<input id="temporary" type="text" readonly value="{{ $temporary }}" autocomplete="off" spellcheck="false"></label><button type="button" id="copy">Copy password</button><p id="copy-status" role="status"></p><p>This password is shown only in this response. Share it securely. The account holder must change it on their next login.</p><a href="{{ $back }}">Done</a><script src="{{ asset('js/eduvelis-passwords.js') }}?v=4912" defer></script></main>
<!-- eduvelis-toast:feed -->
@include('components.eduvelis.toast-feed')
</body></html>