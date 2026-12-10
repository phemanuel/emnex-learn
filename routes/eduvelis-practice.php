<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientAdmin\PracticeController as E;
use App\Http\Middleware\{ResolvePlatformTenant,EnsureModulePermission};
$practiceRoutes=function(){
 $p=fn($a)=>EnsureModulePermission::class.':cbt.practice_tests.'.$a;
 Route::get('/',[E::class,'index'])->name('index');
 Route::get('availability',[E::class,'availability'])->middleware('throttle:60,1')->name('availability');
 Route::get('create',[E::class,'create'])->middleware($p('create'))->name('create');
 Route::post('/',[E::class,'store'])->middleware($p('create'))->name('store');
 Route::get('{test}',[E::class,'show'])->whereNumber('test')->name('show');
 Route::get('{test}/edit',[E::class,'edit'])->whereNumber('test')->middleware($p('edit'))->name('edit');
 Route::get('{test}/duplicate',[E::class,'duplicate'])->whereNumber('test')->middleware($p('create'))->name('duplicate');
 Route::put('{test}',[E::class,'update'])->whereNumber('test')->middleware($p('edit'))->name('update');
 Route::post('{test}/action',[E::class,'action'])->whereNumber('test')->middleware('throttle:60,1')->name('action');
};
$practiceAccess=[EnsureModulePermission::class.':admin.dashboard',EnsureModulePermission::class.':cbt.practice_tests.view'];
Route::prefix('t/{tenantSlug}/admin/cbt/practice')->name('admin.cbt.practice.')->middleware(['auth','tenant',...$practiceAccess])->group($practiceRoutes);
Route::prefix('super-admin/organisations/{tenantSlug}/cbt/practice')->name('super-admin.operational.cbt.practice.')->middleware(['auth',ResolvePlatformTenant::class,...$practiceAccess])->group($practiceRoutes);
Route::get('super-admin/practice',\App\Http\Controllers\SuperAdmin\PracticeDirectoryController::class)->middleware(['auth','platform.permission:dashboard.view','platform.permission:oversight.view','platform.permission:oversight.practice_view'])->name('super-admin.practice.index');
