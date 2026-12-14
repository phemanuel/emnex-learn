<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientAdmin\CentreController as C;
use App\Http\Middleware\{EnsureActiveAccount,ResolvePlatformTenant,EnsureModulePermission};
$centreRoutes=function(){Route::get('/operations',[\App\Http\Controllers\ClientAdmin\CentreOperationsController::class,'index'])->name('operations.index');Route::get('/',[C::class,'index'])->name('index');Route::post('/',[C::class,'action'])->middleware('throttle:60,1')->name('action');};
$centrePermissions=[EnsureModulePermission::class.':admin.dashboard',EnsureModulePermission::class.':cbt.exam_centres.view'];
Route::prefix('t/{tenantSlug}/admin/cbt/centres')->name('admin.cbt.centres.')->middleware(['auth',EnsureActiveAccount::class,'tenant',...$centrePermissions])->group($centreRoutes);
Route::prefix('super-admin/organisations/{tenantSlug}/cbt/centres')->name('super-admin.operational.cbt.centres.')->middleware(['auth',EnsureActiveAccount::class,ResolvePlatformTenant::class,...$centrePermissions])->group($centreRoutes);
Route::get('t/{tenantSlug}/admin/cbt/my-duties',[C::class,'myDuties'])->name('admin.cbt.duties.index')->middleware(['auth',EnsureActiveAccount::class,'tenant',EnsureModulePermission::class.':admin.dashboard',EnsureModulePermission::class.':cbt.exam_centres.duty_view']);
