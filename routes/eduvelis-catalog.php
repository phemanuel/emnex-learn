<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SuperAdmin\{ModuleController,FeatureController,FeaturePriceController};
Route::prefix('super-admin')->name('super-admin.')->middleware(['auth','platform.permission:dashboard.view'])->group(function(){
 foreach(['modules'=>ModuleController::class,'features'=>FeatureController::class] as $name=>$controller){
  Route::middleware('platform.permission:'.$name.'.view')->group(function()use($name,$controller){
   Route::get($name,[$controller,'index'])->name($name.'.index');
   $extra=$name==='features'?['platform.permission:features.dependencies','platform.permission:features.toggle_status']:['platform.permission:modules.toggle_status'];
   $param=$name==='modules'?'module':'feature';
   Route::get($name.'/create',[$controller,'create'])->middleware(array_merge(['platform.permission:'.$name.'.create'],$extra))->name($name.'.create');
   Route::post($name,[$controller,'store'])->middleware(array_merge(['platform.permission:'.$name.'.create'],$extra))->name($name.'.store');
   Route::get($name.'/{'.$param.'}/edit',[$controller,'edit'])->middleware(array_merge(['platform.permission:'.$name.'.edit'],$extra))->name($name.'.edit');
   Route::match(['put','patch'],$name.'/{'.$param.'}',[$controller,'update'])->middleware(array_merge(['platform.permission:'.$name.'.edit'],$extra))->name($name.'.update');
  });
 }
 Route::get('features/{feature}/prices',[FeaturePriceController::class,'index'])->middleware(['platform.permission:features.view','platform.permission:pricing.view'])->name('features.prices.index');
 Route::post('features/{feature}/prices',[FeaturePriceController::class,'store'])->middleware(['platform.permission:features.view','platform.permission:pricing.view','platform.permission:pricing.create'])->name('features.prices.store');
});
