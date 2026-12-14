<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head><link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}"><link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') · {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/eduvelis-admin.css') }}?v=4811">
    <script src="{{ asset('js/eduvelis-admin.js') }}" defer></script>
    <link rel="stylesheet" href="{{ asset('css/eduvelis-operational.css') }}?v=4811">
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
    $evUser=auth()->user();
    $evAccess=app(\App\Services\Authorization\AccessService::class);
    $evSwitch=app(\App\Services\Authorization\WorkspaceService::class)->available($evUser)->count()>1;
    $evOperational=app(\App\Services\Tenancy\TenantContext::class);
    $evCanOperate=$evAccess->isSuperAdmin($evUser)&&$evAccess->platform($evUser,'oversight.operate');
    $evSelected=$evOperational->platformActor()!==null?$evOperational->tenant():null;
    $evGroups=[
        'PLATFORM MANAGEMENT'=>[
            ['Clients','building','super-admin.clients.index',['clients.view']],
            ['Modules','layers','super-admin.modules.index',['modules.view']],
            ['Features & pricing','layers','super-admin.features.index',['features.view']],
            ['Users','users','super-admin.users.index',['users.view']],
        ],
        'OVERSIGHT'=>[
            ['Client oversight','building','super-admin.oversight.index',['oversight.view']],
            ...($evCanOperate ? [['Academic structure','layers','super-admin.academic.index',['oversight.operate']]] : []),
            ['Candidates','users','super-admin.candidates.index',['oversight.view','oversight.candidates_view']],
            ['Question bank','exam','super-admin.questions.index',['oversight.view','oversight.questions_view']],
            ['Practice tests','exam','super-admin.practice.index',['oversight.view','oversight.practice_view']],
            ['Examinations','exam','super-admin.exams.index',['oversight.view','oversight.exams_view']],
        ],
        'BILLING'=>[
            ['Subscriptions','credit','super-admin.subscriptions.index',['subscriptions.view']],
            ['Invoices','exam','super-admin.invoices.index',['invoices.view']],
            ['Payments','wallet','super-admin.payments.index',['payments.view']],
        ],
        'SYSTEM'=>[
            ['Roles','users','super-admin.roles.index',['roles.view']],
            ['Permissions','users','super-admin.permissions.index',['permissions.view']],
            ['Activity logs','clock','super-admin.activity-logs.index',['activity.view']],
            ['Settings','settings','super-admin.settings.index',['settings.view']],
        ],
    ];
    $evVisible=function(array $item) use ($evAccess,$evUser):bool {
        if (!\Illuminate\Support\Facades\Route::has($item[2])) return false;
        foreach ($item[3] as $code) { if (!$evAccess->platform($evUser,$code)) return false; }
        return true;
    };
?>
<a class="ev-skip" href="#main-content">Skip to content</a>
<div class="ev-shell" id="admin-shell">
    <aside class="ev-sidebar" id="admin-sidebar" aria-label="Administration navigation">
        <a class="ev-brand" href="{{ route('super-admin.dashboard') }}">
            <span class="ev-brand-mark"><x-eduvelis.icon name="brand"/></span>
            <span class="ev-nav-text">{{ config('app.name') }}<small>Platform administration</small></span>
        </a>
        <div class="ev-nav-group"><span class="ev-nav-label">WORKSPACE</span>
            <a class="ev-nav-link {{ request()->routeIs('super-admin.dashboard')?'is-active':'' }}" href="{{ route('super-admin.dashboard') }}" aria-current="{{ request()->routeIs('super-admin.dashboard')?'page':'false' }}" title="Dashboard"><x-eduvelis.icon name="dashboard"/><span class="ev-nav-text">Dashboard</span></a>
        </div>
        <?php foreach ($evGroups as $evGroup=>$evItems) { ?>
            <?php $evItems=array_filter($evItems,$evVisible); if (!$evItems) continue; ?>
            <div class="ev-nav-group"><span class="ev-nav-label">{{ $evGroup }}</span>
                <?php foreach ($evItems as [$evLabel,$evIcon,$evRoute,$evPermissions]) { ?>
                    <a class="ev-nav-link {{ request()->routeIs($evRoute,str_replace('.index','.*',$evRoute))?'is-active':'' }}" href="{{ route($evRoute) }}" title="{{ $evLabel }}"><x-eduvelis.icon :name="$evIcon"/><span class="ev-nav-text">{{ $evLabel }}</span></a>
                <?php } ?>
            </div>
        <?php } ?>
        <?php if ($evCanOperate && $evSelected) { ?>
        <?php if (\Illuminate\Support\Facades\Route::has('super-admin.operational.academic.index') && app(\App\Services\Authorization\ModuleAccess::class)->allows('tenant.academic.view')) { ?>
        <div class="ev-nav-group"><span class="ev-nav-label">ACADEMIC</span><a class="ev-nav-link" href="{{ route('super-admin.operational.academic.index',[$evSelected->slug]) }}"><x-eduvelis.icon name="layers"/><span class="ev-nav-text">Academic structure</span></a></div>
        <?php } ?>
        <div class="ev-nav-group"><span class="ev-nav-label">CBT · SELECTED ORGANISATION</span>
          <?php foreach (['Practice tests'=>['practice.index','cbt.practice_tests.view'],'Examinations'=>['exams.index','cbt.scheduled_exams.view'],'Candidates'=>['candidates.index','cbt.candidates.view'],'Candidate groups'=>['groups.index','cbt.candidates.groups_manage'],'Import candidates'=>['candidates.import','cbt.candidates.import'],'Question bank'=>['questions.index','cbt.question_bank.view'],'Subjects & banks'=>['questions.taxonomy','cbt.question_bank.view'],'Import questions'=>['questions.import','cbt.question_import.import']] as $label=>[$name,$permission]) { if (!\Illuminate\Support\Facades\Route::has('super-admin.operational.cbt.'.$name)||!app(\App\Services\Authorization\ModuleAccess::class)->allows($permission)) continue; if($name==='questions.import'&&(!app(\App\Services\Authorization\ModuleAccess::class)->allows('cbt.question_bank.view')||!app(\App\Services\Authorization\ModuleAccess::class)->allows('cbt.question_bank.create')))continue; ?>
          <a class="ev-nav-link {{ request()->routeIs('super-admin.operational.cbt.'.$name)?'is-active':'' }}" href="{{ route('super-admin.operational.cbt.'.$name,[$evSelected->slug]) }}"><x-eduvelis.icon name="users"/><span class="ev-nav-text">{{ $label }}</span></a>
          <?php } ?>
        </div>
        <?php } ?>
        <?php if($evCanOperate && $evSelected && \Illuminate\Support\Facades\Route::has('super-admin.operational.cbt.results.home') && app(\App\Services\Authorization\ModuleAccess::class)->allows('cbt.core.results_view')) { ?>
        <div class="ev-nav-group"><span class="ev-nav-label">CBT · REPORTING</span>
          <a class="ev-nav-link {{ request()->routeIs('super-admin.operational.cbt.results.*')?'is-active':'' }}" href="{{ route('super-admin.operational.cbt.results.home',['tenantSlug'=>$evSelected->slug]) }}"><x-eduvelis.icon name="exam"/><span class="ev-nav-text">Results &amp; reports</span></a>
        </div>
        <?php } ?>
        <?php if($evCanOperate && $evSelected && \Illuminate\Support\Facades\Route::has('super-admin.operational.cbt.monitoring.index') && app(\App\Services\Authorization\ModuleAccess::class)->allows('cbt.exam_monitoring.monitor')) { ?>
<div class="ev-nav-group"><span class="ev-nav-label">CBT · INVIGILATION</span><a class="ev-nav-link {{ request()->routeIs('super-admin.operational.cbt.monitoring.*')?'is-active':'' }}" href="{{ route('super-admin.operational.cbt.monitoring.index',['tenantSlug'=>$evSelected->slug]) }}"><x-eduvelis.icon name="exam"/><span class="ev-nav-text">Live Monitoring</span></a></div>
<?php } ?>
<?php if($evCanOperate && $evSelected && \Illuminate\Support\Facades\Route::has('super-admin.operational.cbt.centres.index') && app(\App\Services\Authorization\ModuleAccess::class)->allows('cbt.exam_centres.view')) { ?>
<div class="ev-nav-group"><span class="ev-nav-label">CBT · CENTRES</span><a class="ev-nav-link {{ request()->routeIs('super-admin.operational.cbt.centres.*')?'is-active':'' }}" href="{{ route('super-admin.operational.cbt.centres.index',['tenantSlug'=>$evSelected->slug]) }}"><x-eduvelis.icon name="exam"/><span class="ev-nav-text">Examination centres</span></a></div>
<?php } ?>
<div class="ev-sidebar-bottom">
            <?php if ($evSwitch) { ?><a class="ev-nav-link" href="{{ route('workspace.index') }}" title="Switch workspace"><x-eduvelis.icon name="switch"/><span class="ev-nav-text">Switch workspace</span></a><?php } ?>
            <span class="ev-nav-label">{{ config('app.name') }} · Administration</span>
        </div>
    </aside>
    <button type="button" class="ev-overlay" aria-label="Close navigation" hidden></button>
    <div class="ev-main">
        <header class="ev-header">
            <div class="ev-header-left">
                <button type="button" class="ev-icon-btn" id="sidebar-toggle" aria-controls="admin-sidebar" aria-expanded="true" aria-label="Toggle navigation"><x-eduvelis.icon name="menu"/></button>
                <nav class="ev-breadcrumb ev-workspace-trail" aria-label="Breadcrumb"><a href="{{ route('super-admin.dashboard') }}">Platform dashboard</a> <x-eduvelis.icon name="chevron"/> <strong aria-current="page">@yield('title','Dashboard')</strong></nav>
            </div>
            <?php if ($evCanOperate && \Illuminate\Support\Facades\Route::has('super-admin.operational.select')) { ?>
            <form method="GET" action="{{ route('super-admin.operational.select') }}" class="ev-org-selector">
                <input type="hidden" name="module" value="{{ request()->routeIs('super-admin.operational.cbt.practice.*','super-admin.practice.index')?'practice':(request()->routeIs('super-admin.operational.cbt.exams.*','super-admin.exams.index')?'exams':(request()->routeIs('super-admin.operational.academic.*','super-admin.academic.index')?'academic':(request()->routeIs('super-admin.operational.cbt.questions.import*')?'question_import':(request()->routeIs('super-admin.operational.cbt.questions.taxonomy*')?'taxonomy':(request()->routeIs('super-admin.operational.cbt.questions.*','super-admin.questions.index')?'questions':(request()->routeIs('super-admin.operational.cbt.groups.*')?'groups':(request()->routeIs('super-admin.operational.cbt.candidates.import*')?'import':'candidates'))))))) }}">
                <label for="ev-org">Organisation</label>
                <select id="ev-org" name="tenant" aria-label="Organisation">
                    <option value="">All organisations</option>
                    <?php foreach (\App\Models\Tenant::query()->orderBy('name')->get(['id','slug','name']) as $org) { ?>
                    <option value="{{ $org->slug }}" {{ ($evSelected?->slug===$org->slug || (request()->routeIs('super-admin.candidates.index','super-admin.questions.index','super-admin.exams.index','super-admin.practice.index') && (string)request()->query('tenant')===(string)$org->id))?'selected':'' }}>{{ $org->name }}</option>
                    <?php } ?>
                </select><button type="submit">Open</button>
            </form>
            <?php } ?>
            <details class="ev-profile">
                <summary>
                    <span class="ev-avatar">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($evUser->name,0,1)) }}</span>
                    <span class="ev-profile-name"><strong>{{ $evUser->name }}</strong><small>{{ $evAccess->isSuperAdmin($evUser)?'Super administrator':'Platform staff' }}</small></span>
                    <x-eduvelis.icon name="down"/>
                </summary>
                <div class="ev-dropdown">
                    <p>{{ $evUser->email }}</p>
                    <?php if ($evSwitch) { ?><a href="{{ route('workspace.index') }}"><x-eduvelis.icon name="switch"/> Switch workspace</a><?php } ?>
                    <?php if (\Illuminate\Support\Facades\Route::has('password.change')) { ?>
                        <a href="{{ route('password.change') }}"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/><circle cx="12" cy="16" r="1"/><path d="M12 17v2"/></svg> Change password</a>
                    <?php } ?>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"><x-eduvelis.icon name="logout"/> Sign out</button>
                    </form>
                </div>
            </details>
        </header>
        <main id="main-content" class="ev-content">
            <?php if ($evSelected) { ?>
            <div class="ev-card" style="padding:12px;margin-bottom:16px;border-left:4px solid #4F46E5"><strong>Platform support · {{ $evSelected->name }}</strong><p>All changes apply only to this organisation and are audited.</p></div>
            <?php } ?>
            @include('components.eduvelis.module-guide')
@yield('content')
        </main>
        <footer class="ev-footer">© {{ now()->year }} {{ config('app.name') }} <span>Platform administration</span></footer>
    </div>
</div>
@stack('scripts')

<!-- eduvelis-toast:feed -->
@include('components.eduvelis.toast-feed')
</body>
</html>
