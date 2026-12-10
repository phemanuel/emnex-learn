<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientAdmin\ExaminationController as E;
use App\Http\Middleware\{ResolvePlatformTenant,EnsureModulePermission};
$examRoutes=function(){
 $p=fn($a)=>EnsureModulePermission::class.':cbt.scheduled_exams.'.$a;
 Route::get('/',[E::class,'index'])->name('index');
 Route::get('availability',[E::class,'availability'])->middleware('throttle:60,1')->name('availability');
 Route::get('create',[E::class,'create'])->middleware($p('create'))->name('create');
 Route::post('/',[E::class,'store'])->middleware($p('create'))->name('store');
 Route::get('{exam}',[E::class,'show'])->whereNumber('exam')->name('show');
 Route::get('{exam}/edit',[E::class,'edit'])->whereNumber('exam')->middleware($p('edit'))->name('edit');
 Route::put('{exam}',[E::class,'update'])->whereNumber('exam')->middleware($p('edit'))->name('update');
 Route::post('{exam}/action',[E::class,'action'])->whereNumber('exam')->middleware('throttle:60,1')->name('action');
};
$examAccess=[EnsureModulePermission::class.':admin.dashboard',EnsureModulePermission::class.':cbt.scheduled_exams.view'];
Route::prefix('t/{tenantSlug}/admin/cbt/exams')->name('admin.cbt.exams.')->middleware(['auth','tenant',...$examAccess])->group($examRoutes);
Route::prefix('super-admin/organisations/{tenantSlug}/cbt/exams')->name('super-admin.operational.cbt.exams.')->middleware(['auth',ResolvePlatformTenant::class,...$examAccess])->group($examRoutes);
Route::get('super-admin/exams',\App\Http\Controllers\SuperAdmin\ExaminationDirectoryController::class)->middleware(['auth','platform.permission:dashboard.view','platform.permission:oversight.view','platform.permission:oversight.exams_view'])->name('super-admin.exams.index');
