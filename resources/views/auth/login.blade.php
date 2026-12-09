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
            <div class="form-kicker">YOUR WORKSPACE</div>
            <h2 id="login-title">Welcome back.</h2>
            <p class="login-intro">Enter your credentials to access your workspace.</p>
            @if(session('status'))
                <p class="notice" role="status">{{ session('status') }}</p>
            @endif
            @if($errors->any())
                <div class="error" role="alert">
                    @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                </div>
            @endif
            <form method="POST" action="{{ route('login.store') }}">
                @csrf
                <label for="email">Email address</label>
                <div class="login-field">
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="you@example.com" required autocomplete="username" @error('email') aria-invalid="true" @enderror>
                </div>
                <div class="password-label"><label for="password">Password</label><a href="{{ route('password.request') }}">Forgot password?</a></div>
                <div class="login-field">
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3m-4 4v3"/></svg>
                    <input id="password" name="password" type="password" placeholder="Enter your password" required autocomplete="current-password" @error('password') aria-invalid="true" @enderror>
                    <button type="button" class="password-toggle" aria-controls="password" aria-pressed="false" hidden>Show</button>
                </div>
                <button type="submit" class="login-submit">Sign in <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14m-6-6 6 6-6 6" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
            </form>
            <div class="login-help">Need help accessing your account? <span>Contact your organisation administrator.</span></div>
        </div>
        <footer class="login-footer">&copy; {{ date('Y') }} {{ config('app.name') }}.</footer>
    </section>
</main>
@endsection
