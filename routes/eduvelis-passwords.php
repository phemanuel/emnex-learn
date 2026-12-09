<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\{AdministrativePasswordController as A,ChangePasswordController as C};
Route::middleware('auth')->group(function(){
 Route::get('/account/change-password',[C::class,'form'])->name('password.change');
 Route::post('/account/change-password',[C::class,'update'])->middleware('throttle:5,1')->name('password.change.update');
});
$register=function($path,$name,$scope,$middleware){
 Route::get($path,[A::class,'form'])->middleware($middleware)->defaults('passwordScope',$scope)->name($name);
 Route::post($path,[A::class,'reset'])->middleware(array_merge($middleware,['throttle:5,1']))->defaults('passwordScope',$scope)->name($name.'.store');
};
$platform=['auth','super.admin','platform.permission:dashboard.view'];
$register('/super-admin/users/{user}/reset-password','super-admin.users.reset-password','platform',array_merge($platform,['platform.permission:users.reset_password']));
$register('/super-admin/clients/{tenant}/owners/{membership}/reset-password','super-admin.clients.reset-password','client',array_merge($platform,['platform.permission:clients.reset_password']));
$tenant=['auth','tenant','permission:admin.dashboard'];
$register('/t/{tenantSlug}/admin/users/{membership}/reset-password','admin.users.reset-password','member',array_merge($tenant,['permission:tenant.users.reset_password']));
$register('/t/{tenantSlug}/admin/cbt/candidates/{candidate}/reset-password','admin.cbt.candidates.reset-password','candidate',array_merge($tenant,['permission:cbt.candidates.reset_password']));
