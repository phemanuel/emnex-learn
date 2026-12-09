<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SuperAdmin\SubscriptionLifecycleController as C;
foreach(['renew','modify'] as $mode){
 Route::prefix('super-admin/subscriptions/{subscription}/'.$mode)->name('super-admin.subscriptions.'.$mode.'.')->middleware(['auth','platform.permission:dashboard.view','platform.permission:subscriptions.view','platform.permission:subscriptions.'.$mode])->group(function()use($mode){
  Route::get('/',[C::class,'form'])->defaults('mode',$mode)->name('form');
  Route::post('/quote',[C::class,'quote'])->defaults('mode',$mode)->name('quote');
  Route::post('/',[C::class,'store'])->defaults('mode',$mode)->name('store');
 });
}
