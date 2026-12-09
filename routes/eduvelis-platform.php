<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SuperAdmin\{PlatformSettingsController,ClientOversightController};

Route::prefix('super-admin')->name('super-admin.')->middleware(['auth','platform.permission:dashboard.view'])->group(function () {
    Route::get('settings',[PlatformSettingsController::class,'index'])->middleware('platform.permission:settings.view')->name('settings.index');
    Route::put('settings',[PlatformSettingsController::class,'update'])->middleware(['platform.permission:settings.view','platform.permission:settings.edit'])->name('settings.update');
    Route::get('oversight',[ClientOversightController::class,'index'])->middleware('platform.permission:oversight.view')->name('oversight.index');
    Route::get('oversight/clients/{tenant}',[ClientOversightController::class,'show'])->middleware('platform.permission:oversight.view')->name('oversight.show');
    Route::get('candidates',[ClientOversightController::class,'candidates'])->middleware(['platform.permission:oversight.view','platform.permission:oversight.candidates_view'])->name('candidates.index');
});
