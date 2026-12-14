<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientAdmin\CentreIncidentController as I;
use App\Http\Middleware\{EnsureActiveAccount,EnsureModulePermission,ResolvePlatformTenant};
$incidentRoutes=function(){
 Route::get('/',[I::class,'index'])->name('index');
 Route::post('/',[I::class,'record'])->middleware('throttle:20,1,ev-incident-write:')->name('record');
 Route::post('/review',[I::class,'review'])->middleware('throttle:20,1,ev-incident-review:')->name('review');
 Route::get('/print',[I::class,'print'])->name('print');
 Route::get('/csv',[I::class,'csv'])->middleware('throttle:10,1,ev-incident-export:')->name('csv');
};
Route::prefix('t/{tenantSlug}/admin/cbt/my-duties/{scope}/incidents')->name('admin.cbt.duties.incidents.')->where(['scope'=>'[0-9]+'])->middleware(['auth',EnsureActiveAccount::class,'tenant',EnsureModulePermission::class.':admin.dashboard',EnsureModulePermission::class.':cbt.exam_centres.duty_view',EnsureModulePermission::class.':cbt.exam_centres.incident_view'])->group($incidentRoutes);
$incidentAdmin=[EnsureModulePermission::class.':cbt.exam_centres.view',EnsureModulePermission::class.':cbt.exam_centres.incident_manage'];
Route::prefix('t/{tenantSlug}/admin/cbt/centres/{scope}/incidents')->name('admin.cbt.centres.incidents.')->where(['scope'=>'[0-9]+'])->middleware(['auth',EnsureActiveAccount::class,'tenant',EnsureModulePermission::class.':admin.dashboard',...$incidentAdmin])->group($incidentRoutes);
Route::prefix('super-admin/organisations/{tenantSlug}/cbt/centres/{scope}/incidents')->name('super-admin.operational.cbt.centres.incidents.')->where(['scope'=>'[0-9]+'])->middleware(['auth',EnsureActiveAccount::class,ResolvePlatformTenant::class,EnsureModulePermission::class.':admin.dashboard',...$incidentAdmin])->group($incidentRoutes);
