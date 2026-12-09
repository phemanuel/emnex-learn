<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Dashboard') · {{ config('app.name') }}</title>
<link rel="stylesheet" href="{{ asset('css/eduvelis-admin.css') }}">
<script src="{{ asset('js/eduvelis-admin.js') }}" defer></script>
@stack('styles')
</head>
<body>
@php
    $canSwitchWorkspace = app(
        \App\Services\Authorization\WorkspaceService::class
    )->available(auth()->user())->count() > 1;
@endphp
<a class="ev-skip" href="#main-content">Skip to content</a>
<div class="ev-shell" id="admin-shell">
<aside class="ev-sidebar" id="admin-sidebar" aria-label="Administration navigation">
<a class="ev-brand" href="{{ route('super-admin.dashboard') }}"><span class="ev-brand-mark"><x-eduvelis.icon name="brand"/></span><span class="ev-nav-text">{{ config('app.name') }}<small>Platform administration</small></span></a>
<div class="ev-nav-group"><span class="ev-nav-label">WORKSPACE</span>
<a class="ev-nav-link {{ request()->routeIs('super-admin.dashboard') ? 'is-active' : '' }}" href="{{ route('super-admin.dashboard') }}" @if(request()->routeIs('super-admin.dashboard')) aria-current="page" @endif title="Dashboard"><x-eduvelis.icon name="dashboard"/><span class="ev-nav-text">Dashboard</span></a>
</div>
@php
$access = app(\App\Services\Authorization\AccessService::class);
$groups = [ 'PLATFORM MANAGEMENT' => [['Clients','building','super-admin.clients.index'],['Modules','layers','super-admin.modules.index'],['Features & pricing','layers','super-admin.features.index'],['Users','users','super-admin.users.index']], 'BILLING' => [['Subscriptions','credit','super-admin.subscriptions.index'],['Invoices','exam','super-admin.invoices.index'],['Payments','wallet','super-admin.payments.index']], 'SYSTEM' => [['Roles','users','super-admin.roles.index'],['Permissions','users','super-admin.permissions.index'],['Activity logs','clock','super-admin.activity-logs.index'],['Settings','settings','super-admin.settings.index']]];
$permissionMap=['super-admin.clients.index'=>'clients.view','super-admin.subscriptions.index'=>'subscriptions.view','super-admin.modules.index'=>'modules.view','super-admin.features.index'=>'features.view','super-admin.users.index'=>'users.view','super-admin.roles.index'=>'roles.view','super-admin.permissions.index'=>'permissions.view','super-admin.activity-logs.index'=>'activity.view'];
$visible=fn($route)=>\Illuminate\Support\Facades\Route::has($route) && (isset($permissionMap[$route])?$access->platform(auth()->user(),$permissionMap[$route]):$access->isSuperAdmin(auth()->user()));
@endphp
@foreach($groups as $groupLabel => $items)
@if(collect($items)->contains(fn($item) => $visible($item[2])))
<div class="ev-nav-group"><span class="ev-nav-label">{{ $groupLabel }}</span>
@foreach($items as [$label,$icon,$route])
@if($visible($route))
<a class="ev-nav-link {{ request()->routeIs(str_replace('.index','.*',$route)) ? 'is-active' : '' }}" href="{{ route($route) }}" title="{{ $label }}"><x-eduvelis.icon :name="$icon"/><span class="ev-nav-text">{{ $label }}</span></a>
@endif
@endforeach
</div>
@endif
@endforeach
<div class="ev-sidebar-bottom">@if($canSwitchWorkspace)<a class="ev-nav-link" href="{{ route('workspace.index') }}" title="Switch workspace"><x-eduvelis.icon name="switch"/><span class="ev-nav-text">Switch workspace</span></a>@endif<span class="ev-nav-label">{{ config('app.name') }} · Administration</span></div>
</aside>
<button type="button" class="ev-overlay" aria-label="Close navigation" hidden></button>
<div class="ev-main"><header class="ev-header"><div class="ev-header-left"><button type="button" class="ev-icon-btn" id="sidebar-toggle" aria-controls="admin-sidebar" aria-expanded="true" aria-label="Toggle navigation"><x-eduvelis.icon name="menu"/></button><span class="ev-breadcrumb">Platform <x-eduvelis.icon name="chevron"/> <strong>@yield('title','Dashboard')</strong></span></div>
<details class="ev-profile"><summary><span class="ev-avatar">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()->name,0,1)) }}</span><span class="ev-profile-name"><strong>{{ auth()->user()->name }}</strong><small>{{ $access->isSuperAdmin(auth()->user()) ? "Super administrator" : "Platform staff" }}</small></span><x-eduvelis.icon name="down"/></summary><div class="ev-dropdown"><p>{{ auth()->user()->email }}</p>@if($canSwitchWorkspace)<a href="{{ route('workspace.index') }}"><x-eduvelis.icon name="switch"/> Switch workspace</a>@endif<form method="POST" action="{{ route('logout') }}">@csrf<button type="submit"><x-eduvelis.icon name="logout"/> Sign out</button></form></div></details></header>
<main id="main-content" class="ev-content">@yield('content')</main>
<footer class="ev-footer">© {{ now()->year }} {{ config('app.name') }} <span>Platform administration</span></footer></div></div>
</body></html>
