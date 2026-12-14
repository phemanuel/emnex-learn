<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientAdmin\ExamAttendanceController as A;
use App\Http\Middleware\{EnsureActiveAccount,EnsureModulePermission,ResolvePlatformTenant};
$attendanceRoutes=function(){
    Route::get('/',[A::class,'index'])->name('index');
    Route::post('/',[A::class,'save'])->middleware('throttle:30,1,ev-attendance-write:')->name('save');
    Route::get('/print',[A::class,'print'])->name('print');
    Route::get('/csv',[A::class,'csv'])->middleware('throttle:15,1,ev-attendance-export:')->name('csv');
};
Route::prefix('t/{tenantSlug}/admin/cbt/my-duties/{scope}/attendance')->name('admin.cbt.duties.attendance.')->where(['scope'=>'[0-9]+'])->middleware(['auth',EnsureActiveAccount::class,'tenant',EnsureModulePermission::class.':admin.dashboard',EnsureModulePermission::class.':cbt.exam_centres.duty_view',EnsureModulePermission::class.':cbt.exam_centres.attendance_view'])->group($attendanceRoutes);
$admin=[EnsureModulePermission::class.':cbt.exam_centres.view',EnsureModulePermission::class.':cbt.exam_centres.attendance_manage'];
Route::prefix('t/{tenantSlug}/admin/cbt/centres/{scope}/attendance')->name('admin.cbt.centres.attendance.')->where(['scope'=>'[0-9]+'])->middleware(['auth',EnsureActiveAccount::class,'tenant',EnsureModulePermission::class.':admin.dashboard',...$admin])->group($attendanceRoutes);
Route::prefix('super-admin/organisations/{tenantSlug}/cbt/centres/{scope}/attendance')->name('super-admin.operational.cbt.centres.attendance.')->where(['scope'=>'[0-9]+'])->middleware(['auth',EnsureActiveAccount::class,ResolvePlatformTenant::class,EnsureModulePermission::class.':admin.dashboard',...$admin])->group($attendanceRoutes);
