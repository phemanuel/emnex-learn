<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SuperAdmin\ClientController;

Route::prefix('super-admin')->name('super-admin.')->middleware(['auth','platform.permission:dashboard.view'])->group(function(){
    Route::middleware('platform.permission:clients.view')->group(function(){
        Route::get('clients',[ClientController::class,'index'])->name('clients.index');
        Route::middleware(['super.admin','platform.permission:clients.create','platform.permission:clients.memberships','platform.permission:subscriptions.create'])->group(function(){
            Route::get('clients/create',[ClientController::class,'create'])->name('clients.create');
            Route::post('clients/quote',[ClientController::class,'quote'])->name('clients.quote');
            Route::post('clients',[ClientController::class,'store'])->name('clients.store');
        });
        Route::get('clients/{tenant}',[ClientController::class,'show'])->name('clients.show');
        Route::get('clients/{tenant}/edit',[ClientController::class,'edit'])->middleware('platform.permission:clients.edit')->name('clients.edit');
        Route::put('clients/{tenant}',[ClientController::class,'update'])->middleware('platform.permission:clients.edit')->name('clients.update');
        Route::patch('clients/{tenant}/status',[ClientController::class,'status'])->middleware('platform.permission:clients.suspend')->name('clients.status');
    });
    Route::middleware('platform.permission:subscriptions.view')->group(function(){
        Route::get('subscriptions',[ClientController::class,'subscriptions'])->name('subscriptions.index');
        Route::get('subscriptions/{subscription}',[ClientController::class,'subscription'])->name('subscriptions.show');
        Route::patch('subscriptions/{subscription}/cancel',[ClientController::class,'cancel'])->middleware('platform.permission:subscriptions.cancel')->name('subscriptions.cancel');
    });
});
