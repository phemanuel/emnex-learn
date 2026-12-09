<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientAdmin\CandidateController as C;
use App\Http\Controllers\ClientAdmin\CandidateImportController as I;
Route::prefix('super-admin/organisations/{tenantSlug}/cbt')->name('super-admin.operational.cbt.')->middleware(['auth',\App\Http\Middleware\ResolvePlatformTenant::class,\App\Http\Middleware\EnsureModulePermission::class.':admin.dashboard',\App\Http\Middleware\EnsureModulePermission::class.':cbt.candidates.view'])->group(function(){
 Route::get('candidates',[C::class,'index'])->name('candidates.index');
 Route::middleware(\App\Http\Middleware\EnsureModulePermission::class.':cbt.candidates.import')->group(function(){
  Route::get('candidates/import',[I::class,'index'])->name('candidates.import');
  Route::get('candidates/import/template/{format}',[I::class,'template'])->whereIn('format',['csv','xlsx'])->name('candidates.import.template');
  Route::post('candidates/import/preview',[I::class,'preview'])->name('candidates.import.preview');
  Route::post('candidates/import/confirm',[I::class,'confirm'])->name('candidates.import.confirm');
  Route::get('candidates/import/errors',[I::class,'errors'])->name('candidates.import.errors');
 });
 Route::get('candidates/{candidate}/reset-password',[\App\Http\Controllers\Auth\AdministrativePasswordController::class,'form'])->whereNumber('candidate')->defaults('passwordScope','platform_candidate')->middleware(\App\Http\Middleware\EnsureModulePermission::class.':cbt.candidates.reset_password')->name('candidates.reset-password');
 Route::post('candidates/{candidate}/reset-password',[\App\Http\Controllers\Auth\AdministrativePasswordController::class,'reset'])->whereNumber('candidate')->defaults('passwordScope','platform_candidate')->middleware([\App\Http\Middleware\EnsureModulePermission::class.':cbt.candidates.reset_password','throttle:5,1'])->name('candidates.reset-password.store');
 Route::post('candidates/bulk',[I::class,'bulk'])->name('candidates.bulk');
 Route::get('candidates/create',[C::class,'create'])->middleware(\App\Http\Middleware\EnsureModulePermission::class.':cbt.candidates.create')->name('candidates.create');
 Route::post('candidates',[C::class,'store'])->middleware(\App\Http\Middleware\EnsureModulePermission::class.':cbt.candidates.create')->name('candidates.store');
 Route::get('candidates/export',[C::class,'export'])->middleware(\App\Http\Middleware\EnsureModulePermission::class.':cbt.candidates.export')->name('candidates.export');
 Route::get('candidates/{candidate}/edit',[C::class,'edit'])->whereNumber('candidate')->middleware(\App\Http\Middleware\EnsureModulePermission::class.':cbt.candidates.edit')->name('candidates.edit');
 Route::put('candidates/{candidate}',[C::class,'update'])->whereNumber('candidate')->middleware(\App\Http\Middleware\EnsureModulePermission::class.':cbt.candidates.edit')->name('candidates.update');
 Route::patch('candidates/{candidate}/status',[C::class,'status'])->whereNumber('candidate')->middleware(\App\Http\Middleware\EnsureModulePermission::class.':cbt.candidates.deactivate')->name('candidates.status');
 Route::get('groups',[C::class,'groups'])->middleware(\App\Http\Middleware\EnsureModulePermission::class.':cbt.candidates.groups_manage')->name('groups.index');
 Route::post('groups',[C::class,'storeGroup'])->middleware(\App\Http\Middleware\EnsureModulePermission::class.':cbt.candidates.groups_manage')->name('groups.store');
 Route::get('groups/{group}',[C::class,'group'])->whereNumber('group')->middleware(\App\Http\Middleware\EnsureModulePermission::class.':cbt.candidates.groups_manage')->name('groups.show');
 Route::put('groups/{group}',[C::class,'updateGroup'])->whereNumber('group')->middleware(\App\Http\Middleware\EnsureModulePermission::class.':cbt.candidates.groups_manage')->name('groups.update');
 Route::put('groups/{group}/members',[C::class,'members'])->whereNumber('group')->middleware(\App\Http\Middleware\EnsureModulePermission::class.':cbt.candidates.groups_manage')->name('groups.members');
});

Route::get('super-admin/organisation-selection',\App\Http\Controllers\SuperAdmin\OperationalSelectionController::class)->middleware(['auth','platform.permission:dashboard.view'])->name('super-admin.operational.select');
