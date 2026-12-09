<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SuperAdmin\{SecurityController,ActivityLogController};
Route::prefix('super-admin')->name('super-admin.')->middleware(['auth','platform.permission:dashboard.view'])->group(function(){
 Route::get('users',[SecurityController::class,'users'])->middleware('platform.permission:users.view')->name('users.index');
 Route::get('roles',[SecurityController::class,'roles'])->middleware('platform.permission:roles.view')->name('roles.index');
 Route::get('permissions',[SecurityController::class,'permissions'])->middleware('platform.permission:permissions.view')->name('permissions.index');
 Route::middleware('super.admin')->group(function(){
  Route::get('users/create',[SecurityController::class,'createUser'])->name('users.create');Route::post('users',[SecurityController::class,'storeUser'])->name('users.store');Route::get('users/{user}/edit',[SecurityController::class,'editUser'])->name('users.edit');Route::put('users/{user}',[SecurityController::class,'updateUser'])->name('users.update');
  Route::get('roles/create',[SecurityController::class,'createRole'])->name('roles.create');Route::post('roles',[SecurityController::class,'storeRole'])->name('roles.store');Route::get('roles/{role}/edit',[SecurityController::class,'editRole'])->name('roles.edit');Route::put('roles/{role}',[SecurityController::class,'updateRole'])->name('roles.update');
 });
 Route::get('activity-logs',[ActivityLogController::class,'index'])->middleware('platform.permission:activity.view')->name('activity-logs.index');
 Route::get('activity-logs/export',[ActivityLogController::class,'export'])->middleware(['platform.permission:activity.view','platform.permission:activity.export'])->name('activity-logs.export');
 Route::get('activity-logs/{scope}/{id}',[ActivityLogController::class,'show'])->middleware(['platform.permission:activity.view','platform.permission:activity.details'])->name('activity-logs.show');
});
