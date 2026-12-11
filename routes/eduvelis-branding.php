<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientAdmin\InstitutionBrandingController as B;
use App\Http\Middleware\{EnsureActiveAccount,ResolvePlatformTenant,EnsureModulePermission};
$brandingRoutes=function(){Route::get('/',[B::class,'edit'])->name('edit');Route::post('/',[B::class,'update'])->middleware('throttle:15,1')->name('update');};
$permissions=[EnsureModulePermission::class.':admin.dashboard',EnsureModulePermission::class.':tenant.settings.edit'];
Route::prefix('t/{tenantSlug}/admin/branding')->name('admin.branding.')->middleware(['auth',EnsureActiveAccount::class,'tenant',...$permissions])->group($brandingRoutes);
Route::prefix('super-admin/organisations/{tenantSlug}/branding')->name('super-admin.operational.branding.')->middleware(['auth',EnsureActiveAccount::class,ResolvePlatformTenant::class,...$permissions])->group($brandingRoutes);
