
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head><link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}"><link rel="alternate icon" href="{{ asset('favicon.ico') }}">

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Dashboard') · {{ config('app.name') }}</title>

    <link rel="stylesheet" href="{{ asset('css/eduvelis-admin.css') }}?v=4811">
    <link rel="stylesheet" href="{{ asset('css/eduvelis-catalog.css') }}">
    <link rel="stylesheet" href="{{ asset('css/eduvelis-clients.css') }}">
    <link rel="stylesheet" href="{{ asset('css/eduvelis-client-admin.css') }}">

    <script src="{{ asset('js/eduvelis-admin.js') }}" defer></script>
    <script src="{{ asset('js/eduvelis-client-admin.js') }}" defer></script>

    @stack('styles')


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

<body>

<?php

    $user = auth()->user();

    $context = app(
        \App\Services\Tenancy\TenantContext::class
    );

    $workspace = $context->tenant();

    $member = $context->membership();

    $access = app(
        \App\Services\Authorization\AccessService::class
    );

    $owner = $access->owner($member);

    $navGroups = app(
        \App\Services\Authorization\ClientNavigation::class
    )->groups($member);

    $slug = $workspace->slug;

    $switch = app(
        \App\Services\Authorization\WorkspaceService::class
    )->available($user)->count() > 1;

?>

<a class="ev-skip" href="#main-content">
    Skip to content
</a>

<div class="ev-shell" id="admin-shell">

    {{-- Organisation sidebar --}}
    <aside class="ev-sidebar"
           id="admin-sidebar"
           aria-label="Organisation navigation">

        {{-- Brand --}}
        <a class="ev-brand"
           href="{{ route('admin.dashboard', ['tenantSlug' => $slug]) }}">

            <span class="ev-brand-mark">
                <x-eduvelis.icon name="brand"/>
            </span>

            <span class="ev-nav-text">

                {{ config('app.name') }}

                <small>
                    {{ \Illuminate\Support\Str::limit($workspace->name, 25) }}
                </small>

            </span>

        </a>

        {{-- Dynamic feature and permission-based navigation --}}
        <?php foreach ($navGroups as $group => $links) { ?>

            <?php if (count($links) > 0) { ?>

                <div class="ev-nav-group">

                    <span class="ev-nav-label">
                        {{ strtoupper($group) }}
                    </span>

                    <?php foreach ($links as $link) { ?>

                        <a class="ev-nav-link {{ request()->routeIs($link['route'], str_replace('.index', '.*', $link['route'])) ? 'is-active' : '' }}"
                           href="{{ route($link['route'], ['tenantSlug' => $slug]) }}"
                           title="{{ $link['label'] }}">

                            <x-eduvelis.icon :name="$link['icon']"/>

                            <span class="ev-nav-text">
                                {{ $link['label'] }}
                            </span>

                        </a>

                    <?php } ?>

                </div>

            <?php } ?>

        <?php } ?>

        {{-- Sidebar footer --}}
        <div class="ev-sidebar-bottom">

            <?php if ($switch) { ?>

                <a class="ev-nav-link"
                   href="{{ route('workspace.index') }}"
                   title="Switch workspace">

                    <x-eduvelis.icon name="switch"/>

                    <span class="ev-nav-text">
                        Switch workspace
                    </span>

                </a>

            <?php } ?>

            <span class="ev-nav-label">
                Organisation administration
            </span>

        </div>

    </aside>

    {{-- Mobile navigation overlay --}}
    <button type="button"
            class="ev-overlay"
            aria-label="Close navigation"
            hidden>
    </button>

    {{-- Main application area --}}
    <div class="ev-main">

        {{-- Application header --}}
        <header class="ev-header">

            <div class="ev-header-left">

                <button type="button"
                        class="ev-icon-btn"
                        id="sidebar-toggle"
                        aria-controls="admin-sidebar"
                        aria-expanded="true"
                        aria-label="Toggle navigation">

                    <x-eduvelis.icon name="menu"/>

                </button>

                <nav class="ev-breadcrumb ev-workspace-trail" aria-label="Breadcrumb">

                    <a href="{{ route('admin.dashboard',['tenantSlug'=>$slug]) }}">{{ $workspace->name }}</a>

                    <x-eduvelis.icon name="chevron"/>

                    <strong aria-current="page">
                        @yield('title', 'Dashboard')
                    </strong>

                </nav>

            </div>

            {{-- User profile dropdown --}}
            <details class="ev-profile">

                <summary>

                    <span class="ev-avatar">

                        {{ \Illuminate\Support\Str::upper(
                            \Illuminate\Support\Str::substr($user->name, 0, 1)
                        ) }}

                    </span>

                    <span class="ev-profile-name">

                        <strong>
                            {{ $user->name }}
                        </strong>

                        <small>
                            {{ $owner
                                ? 'Organisation owner'
                                : 'Organisation member' }}
                        </small>

                    </span>

                    <x-eduvelis.icon name="down"/>

                </summary>

                <div class="ev-dropdown">

                    <p>{{ $user->email }}</p>

                    {{-- Switch workspace --}}
                    <?php if ($switch) { ?>

                        <a href="{{ route('workspace.index') }}">

                            <x-eduvelis.icon name="switch"/>

                            Switch workspace

                        </a>

                    <?php } ?>

                    {{-- Change personal password --}}
                    <?php if (\Illuminate\Support\Facades\Route::has('password.change')) { ?>

                        <a href="{{ route('password.change') }}">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                 width="18"
                                 height="18"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.8"
                                 stroke-linecap="round"
                                 stroke-linejoin="round"
                                 aria-hidden="true">

                                <rect x="3"
                                      y="11"
                                      width="18"
                                      height="11"
                                      rx="2"/>

                                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>

                                <circle cx="12" cy="16" r="1"/>

                                <path d="M12 17v2"/>

                            </svg>

                            Change password

                        </a>

                    <?php } ?>

                    {{-- Sign out --}}
                    <form method="POST"
                          action="{{ route('logout') }}">

                        @csrf

                        <button type="submit">

                            <x-eduvelis.icon name="logout"/>

                            Sign out

                        </button>

                    </form>

                </div>

            </details>

        </header>

        {{-- Main page content --}}
        <main class="ev-content" id="main-content">

            @include('components.eduvelis.module-guide')
@yield('content')

        </main>

        {{-- Application footer --}}
        <footer class="ev-footer">

            © {{ now()->year }} {{ config('app.name') }}

            <span>{{ $workspace->name }}</span>

        </footer>

    </div>

</div>

@stack('scripts')


<!-- eduvelis-toast:feed -->
@include('components.eduvelis.toast-feed')
</body>
</html>
