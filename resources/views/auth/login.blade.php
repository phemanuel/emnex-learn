@extends('layouts.emnex-login')
@section('title', 'Sign in | ' . config('app.name'))
@section('content')
<main class="login-shell">
    <aside class="login-showcase" aria-label="About {{ config('app.name') }}">
        <div class="login-brand">
            <span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 32 32" fill="none"><path d="m3 12 13-6 13 6-13 6-13-6Zm5 3v7c5 4 11 4 16 0v-7" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg></span>
            <span class="brand-wordmark">{{ config('app.name') }}</span>
        </div>
        <div class="showcase-content">
            <div class="showcase-eyebrow"><span></span> THE EDUCATION WORKSPACE</div>
            <h1>Built for learning.<br><em>Designed for progress.</em></h1>
            <p>One connected workspace for delivering courses, managing assessments and empowering learners.</p>
            <div class="product-art" aria-hidden="true">
                <div class="art-top"><span class="art-logo">E</span><span>Learning workspace</span><span class="art-dots">•••</span></div>
                <div class="art-body">
                    <div class="art-heading">Your education ecosystem</div>
                    <div class="art-grid">
                        <div class="art-tile"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="m2 9 10-5 10 5-10 5-10-5Zm4 2v6c4 3 8 3 12 0v-6" stroke-linejoin="round"/></svg><strong>E-Learning</strong><span>Courses &amp; lessons</span></div>
                        <div class="art-tile"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="4" width="18" height="13" rx="2"/><path d="m9 10 2 2 4-4M8 21h8m-4-4v4" stroke-linecap="round" stroke-linejoin="round"/></svg><strong>CBT</strong><span>Exams &amp; results</span></div>
                    </div>
                    <div class="art-bottom"><span class="art-line"></span><span class="art-line short"></span><span class="art-pill">Connected learning</span></div>
                </div>
            </div>
        </div>
        <div class="showcase-footer">{{ config('app.name') }} <span>•</span> Learn. Assess. Advance.</div>
    </aside>
    <section class="login-main" aria-labelledby="login-title">
        <div class="mobile-brand login-brand"><span class="brand-mark" aria-hidden="true">E</span><span class="brand-wordmark">{{ config('app.name') }}</span></div>
        <div class="login-form-wrap">
            <?php $portal=$portal??'choose'; $isStudent=$portal==='student'; ?>
            <?php if($portal==='choose') { ?>
            <div class="form-kicker">YOUR EDUCATION WORKSPACE</div>
            <h2 id="login-title">Welcome to Eduvelis.</h2>
            <p class="login-intro">Choose the workspace you want to sign in to.</p>
            <?php } else { ?>
            <a class="ev-login-back" href="{{ route('login') }}">&#8592; Choose another sign-in option</a>
            <div class="form-kicker">{{ $isStudent?'STUDENT PORTAL':'ADMINISTRATION' }}</div>
            <h2 id="login-title">{{ $isStudent?'Student sign in':'Administrator sign in' }}</h2>
            <p class="login-intro">{{ $isStudent?'Access your assessments and learning workspace.':'Manage your institution or the Eduvelis platform.' }}</p>
            <?php } ?>
            @if(session('status'))
                <p class="notice" role="status">{{ session('status') }}</p>
            @endif
            @if($errors->any())
                <div class="error" role="alert">
                    @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                </div>
            @endif
            <?php if($portal==='choose') { ?>
            <div class="ev-login-options">
                <a class="ev-login-option ev-login-student" href="{{ route('login.student') }}">
                    <span class="ev-login-option-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="m2 9 10-5 10 5-10 5-10-5Zm4 2v6c4 3 8 3 12 0v-6M22 9v7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                    <span class="ev-login-option-copy"><strong>Student</strong><span>Open your CBT and e-learning workspace.</span><b>Student sign in &#8594;</b></span>
                </a>
                <a class="ev-login-option ev-login-admin" href="{{ route('login.admin') }}">
                    <span class="ev-login-option-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18M9 9v11M13 13h4m-4 3h4" stroke-linecap="round"/></svg></span>
                    <span class="ev-login-option-copy"><strong>Administrator</strong><span>Manage institutions, users, assessments and courses.</span><b>Administrator sign in &#8594;</b></span>
                </a>
            </div>
            <div class="login-help">Not sure which option to choose? <span>Ask your institution administrator.</span></div>
            <?php } else { ?>
            <form method="POST" action="{{ route($isStudent?'login.student.store':'login.admin.store') }}" data-student-login="{{ $isStudent?'1':'0' }}">
                @csrf
                <label for="identifier">{{ $isStudent?'Email address or student login ID':'Administrator email address' }}</label>
                <div class="login-field">
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                    <input id="identifier" name="identifier" type="{{ $isStudent?'text':'email' }}" value="{{ old('identifier',old('email')) }}" required autocomplete="username" maxlength="255" placeholder="{{ $isStudent?'Email or student login ID':'you@example.com' }}" autocapitalize="none" spellcheck="false" @error('identifier') aria-invalid="true" @enderror>
                </div>
                <?php if($isStudent) { ?><p class="ev-login-hint">Use the student login ID issued by your school or your registered email. No institution code is needed.</p><?php } ?>
                <div class="password-label"><label for="password">Password</label><a href="{{ route('password.request') }}">Forgot password?</a></div>
                <div class="login-field">
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3m-4 4v3"/></svg>
                    <input id="password" name="password" type="password" placeholder="Enter your password" required autocomplete="current-password" @error('password') aria-invalid="true" @enderror>
                    <button type="button" class="password-toggle" aria-controls="password" aria-pressed="false" hidden>Show</button>
                </div>
                <button type="submit" class="login-submit"><span class="ev-login-spinner" aria-hidden="true" hidden></span><span class="ev-login-submit-text">{{ $isStudent?'Sign in to student portal':'Sign in to administration' }}</span> <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14m-6-6 6 6-6 6" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
            </form>
            <div class="login-help">{{ $isStudent?'No email or forgotten password?':'Need help accessing your account?' }} <span>{{ $isStudent?'Contact your institution administrator for a temporary password.':'Use password recovery or contact your platform administrator.' }}</span></div>
            <?php } ?>
        </div>
        <footer class="login-footer">&copy; {{ date('Y') }} {{ config('app.name') }}.</footer>
    </section>
</main>
@endsection
