<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientAdmin\LiveMonitoringController as M;
use App\Http\Middleware\{EnsureActiveAccount,ResolvePlatformTenant,EnsureModulePermission};
$monitorRoutes=function(){Route::get('/',[M::class,'index'])->name('index');Route::post('{exam}/policy',[M::class,'policy'])->whereNumber('exam')->name('policy');Route::get('{exam}/incidents/export',[M::class,'exportIncidents'])->whereNumber('exam')->name('incidents.export');Route::get('{exam}/export',[M::class,'export'])->whereNumber('exam')->name('export');Route::post('{exam}/attempts/{attempt}',[M::class,'intervene'])->whereNumber('exam')->whereNumber('attempt')->middleware('throttle:30,1')->name('intervene');};
$permissions=[EnsureModulePermission::class.':admin.dashboard',EnsureModulePermission::class.':cbt.exam_monitoring.monitor'];
Route::prefix('t/{tenantSlug}/admin/cbt/monitoring')->name('admin.cbt.monitoring.')->middleware(['auth',EnsureActiveAccount::class,'tenant',...$permissions])->group($monitorRoutes);
Route::prefix('super-admin/organisations/{tenantSlug}/cbt/monitoring')->name('super-admin.operational.cbt.monitoring.')->middleware(['auth',EnsureActiveAccount::class,ResolvePlatformTenant::class,...$permissions])->group($monitorRoutes);
