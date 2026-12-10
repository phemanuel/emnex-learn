<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientAdmin\AcademicController as A;
use App\Http\Middleware\{ResolvePlatformTenant,EnsureModulePermission};
$academicRoutes=function(){
 Route::prefix('enrolments')->name('enrolment.')->middleware(EnsureModulePermission::class.':tenant.academic.enrol_view')->group(function(){
  $c=\App\Http\Controllers\ClientAdmin\EnrolmentManagementController::class;
  Route::get('/',[$c,'index'])->name('index');
  Route::get('export',[$c,'export'])->name('export');
  Route::middleware(EnsureModulePermission::class.':tenant.academic.enrol')->group(function()use($c){
   Route::post('bulk',[$c,'bulk'])->name('bulk');
   Route::get('template',[$c,'template'])->name('template');
   Route::get('references',[$c,'references'])->name('references');
   Route::post('preview',[$c,'preview'])->middleware('throttle:15,1')->name('preview');
   Route::post('confirm',[$c,'confirm'])->middleware('throttle:15,1')->name('confirm');
  });
 });
 Route::get('/',[A::class,'index'])->name('index');
 Route::post('configure',[A::class,'configure'])->middleware(EnsureModulePermission::class.':tenant.academic.configure')->name('configure');
 Route::put('records/{kind}/{item}',[\App\Http\Controllers\ClientAdmin\AcademicEditController::class,'update'])->whereNumber('item')->name('update');
 Route::post('records/{kind}',[A::class,'save'])->name('save');
 Route::post('records/{kind}/{item}/status',[A::class,'status'])->whereNumber('item')->name('status');
 Route::get('import/template',[A::class,'template'])->middleware(EnsureModulePermission::class.':tenant.academic.enrol')->name('template');
 Route::post('import/preview',[A::class,'preview'])->middleware([EnsureModulePermission::class.':tenant.academic.enrol',EnsureModulePermission::class.':tenant.academic.enrol_view','throttle:15,1'])->name('preview');
 Route::post('import/confirm',[A::class,'confirm'])->middleware([EnsureModulePermission::class.':tenant.academic.enrol',EnsureModulePermission::class.':tenant.academic.enrol_view','throttle:15,1'])->name('confirm');
};
$academicAccess=[EnsureModulePermission::class.':admin.dashboard',EnsureModulePermission::class.':tenant.academic.view'];
Route::prefix('t/{tenantSlug}/admin/academic')->name('admin.academic.')->middleware(['auth','tenant',...$academicAccess])->group($academicRoutes);
Route::prefix('super-admin/organisations/{tenantSlug}/academic')->name('super-admin.operational.academic.')->middleware(['auth',ResolvePlatformTenant::class,...$academicAccess])->group($academicRoutes);

Route::get('super-admin/academic',function(\Illuminate\Http\Request $r){
 $access=app(\App\Services\Authorization\AccessService::class);abort_unless($access->isSuperAdmin($r->user())&&$access->platform($r->user(),'oversight.operate'),403);
 $organisations=\App\Models\Tenant::query()->where('status','active')->orderBy('name')->paginate(25);
 return response()->view('client-admin.academic.organisations',compact('organisations'))->header('Cache-Control','private, no-store');
})->middleware(['auth','platform.permission:dashboard.view','platform.permission:oversight.operate'])->name('super-admin.academic.index');
