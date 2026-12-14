<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientAdmin\DutyMonitoringController as D;
use App\Http\Middleware\{EnsureActiveAccount,EnsureModulePermission};
Route::prefix('t/{tenantSlug}/admin/cbt/my-duties')->name('admin.cbt.duties.')->middleware(['auth',EnsureActiveAccount::class,'tenant',EnsureModulePermission::class.':admin.dashboard',EnsureModulePermission::class.':cbt.exam_centres.duty_view'])->group(function(){
    Route::get('{duty}/snapshot',[D::class,'snapshot'])->whereNumber('duty')->middleware('throttle:60,1,ev-duty-snapshot:')->name('snapshot');
    Route::post('{duty}/attempts/{attempt}',[D::class,'intervene'])->whereNumber('duty')->whereNumber('attempt')->middleware('throttle:20,1,ev-duty-action:')->name('intervene');
});
