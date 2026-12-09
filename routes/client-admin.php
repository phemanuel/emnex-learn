<?php
use Illuminate\Support\Facades\Route;
Route::prefix('t/{tenantSlug}/admin')->name('admin.')->middleware(['auth','tenant','permission:admin.dashboard'])->group(function () {
    Route::get('/dashboard',fn()=>view('client-admin.home',['tenant'=>app(\App\Services\Tenancy\TenantContext::class)->tenant()]))->name('dashboard');
});
