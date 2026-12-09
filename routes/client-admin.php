<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientAdmin\AdministrationController as C;
Route::prefix('t/{tenantSlug}/admin')->name('admin.')->middleware(['auth','tenant','permission:admin.dashboard'])->group(function(){
 Route::get('dashboard',[C::class,'home'])->name('dashboard');
 Route::get('users',[C::class,'users'])->middleware('permission:tenant.users.view')->name('users.index');
 Route::middleware(['permission:tenant.users.view','permission:tenant.users.assign_roles'])->group(function(){
  Route::get('users/create',[C::class,'userForm'])->middleware('permission:tenant.users.create')->name('users.create');
  Route::post('users',[C::class,'storeUser'])->middleware('permission:tenant.users.create')->name('users.store');
  Route::get('users/{membership}/edit',[C::class,'userForm'])->whereNumber('membership')->middleware('permission:tenant.users.suspend')->name('users.edit');
  Route::put('users/{membership}',[C::class,'updateUser'])->whereNumber('membership')->middleware('permission:tenant.users.suspend')->name('users.update');
 });
 Route::get('roles',[C::class,'roles'])->middleware('permission:tenant.roles.view')->name('roles.index');
 Route::middleware(['permission:tenant.roles.view','permission:tenant.roles.assign_permissions'])->group(function(){
  Route::get('roles/create',[C::class,'roleForm'])->middleware('permission:tenant.roles.create')->name('roles.create');
  Route::post('roles',[C::class,'storeRole'])->middleware('permission:tenant.roles.create')->name('roles.store');
  Route::get('roles/{role}/edit',[C::class,'roleForm'])->whereNumber('role')->middleware('permission:tenant.roles.edit')->name('roles.edit');
  Route::put('roles/{role}',[C::class,'updateRole'])->whereNumber('role')->middleware('permission:tenant.roles.edit')->name('roles.update');
 });
 Route::get('activity-logs',[C::class,'logs'])->middleware('permission:tenant.activity.view')->name('activity.index');
 Route::get('activity-logs/{log}',[C::class,'log'])->whereNumber('log')->middleware(['permission:tenant.activity.view','permission:tenant.activity.details'])->name('activity.show');
 Route::get('settings',[C::class,'settings'])->middleware('permission:tenant.settings.edit')->name('settings.edit');
 Route::put('settings',[C::class,'updateSettings'])->middleware('permission:tenant.settings.edit')->name('settings.update');
});

require __DIR__.'/eduvelis-cbt-candidates.php';
