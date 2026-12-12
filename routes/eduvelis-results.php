<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientAdmin\AssessmentResultsController as A;
use App\Http\Controllers\Candidate\ResultController as S;
use App\Http\Middleware\{EnsureActiveAccount,EnsureCandidate,ResolvePlatformTenant,EnsureModulePermission};
$resultsRoutes=function(){
 Route::post('grading/{attempt}/suggest/{question}',[\App\Http\Controllers\ClientAdmin\GradingController::class,'suggest'])->whereNumber(['attempt','question'])->middleware([EnsureModulePermission::class.':cbt.core.manual_grade',EnsureModulePermission::class.':cbt.ai_grading.suggest','throttle:6,1'])->name('grading.suggest');
 Route::get('grading/{attempt}',[\App\Http\Controllers\ClientAdmin\GradingController::class,'show'])->whereNumber('attempt')->middleware(EnsureModulePermission::class.':cbt.core.manual_grade')->name('grading');
 Route::post('grading/{attempt}',[\App\Http\Controllers\ClientAdmin\GradingController::class,'save'])->whereNumber('attempt')->middleware([EnsureModulePermission::class.':cbt.core.manual_grade','throttle:30,1'])->name('grading.save');
 Route::get('{mode}/analytics/export',[\App\Http\Controllers\ClientAdmin\GradingController::class,'analyticsExport'])->whereIn('mode',['scheduled','practice'])->middleware([EnsureModulePermission::class.':cbt.advanced_results.generate',EnsureModulePermission::class.':cbt.advanced_results.export'])->name('analytics.export');
 Route::get('{mode}/analytics',[\App\Http\Controllers\ClientAdmin\GradingController::class,'analytics'])->whereIn('mode',['scheduled','practice'])->middleware(EnsureModulePermission::class.':cbt.advanced_results.generate')->name('analytics');

 Route::get('/',[A::class,'home'])->name('home');
 Route::get('{mode}',[A::class,'index'])->whereIn('mode',['scheduled','practice'])->name('index');
 Route::get('{mode}/export',[A::class,'export'])->whereIn('mode',['scheduled','practice'])->middleware(EnsureModulePermission::class.':cbt.advanced_results.export')->name('export');
 Route::get('{mode}/attempts/{attempt}',[A::class,'detail'])->whereIn('mode',['scheduled','practice'])->whereNumber('attempt')->name('detail');
 Route::get('{mode}/attempts/{attempt}/script',[A::class,'script'])->whereIn('mode',['scheduled','practice'])->whereNumber('attempt')->name('script');
 Route::get('{mode}/attempts/{attempt}/script/images/{question}/{media}',[A::class,'scriptImage'])->whereIn('mode',['scheduled','practice'])->whereNumber(['attempt','question','media'])->name('script.image');
 Route::post('{mode}/exams/{exam}/policy',[A::class,'policy'])->whereIn('mode',['scheduled','practice'])->whereNumber('exam')->middleware([EnsureModulePermission::class.':cbt.core.results_release','throttle:30,1'])->name('policy');
 Route::post('{mode}/release',[A::class,'release'])->whereIn('mode',['scheduled','practice'])->middleware([EnsureModulePermission::class.':cbt.core.results_release','throttle:30,1'])->name('release');
};
$resultAccess=['auth',EnsureActiveAccount::class,EnsureModulePermission::class.':admin.dashboard',EnsureModulePermission::class.':cbt.core.results_view'];
// Resolve context before the permission middleware.
Route::prefix('t/{tenantSlug}/admin/cbt/results')->name('admin.cbt.results.')->middleware(['auth',EnsureActiveAccount::class,'tenant',...array_slice($resultAccess,2)])->group($resultsRoutes);
Route::prefix('super-admin/organisations/{tenantSlug}/cbt/results')->name('super-admin.operational.cbt.results.')->middleware(['auth',EnsureActiveAccount::class,ResolvePlatformTenant::class,...array_slice($resultAccess,2)])->group($resultsRoutes);
Route::prefix('t/{tenantSlug}/candidate/results')->name('candidate.results.')->middleware(['auth',EnsureActiveAccount::class,'tenant',EnsureCandidate::class])->group(function(){
 Route::get('/',[S::class,'index'])->name('index');
 Route::get('{mode}/{attempt}',[S::class,'show'])->whereIn('mode',['scheduled','practice'])->whereNumber('attempt')->name('show');
 Route::get('{mode}/{attempt}/images/{question}/{media}',[S::class,'reviewImage'])->whereIn('mode',['scheduled','practice'])->whereNumber(['attempt','question','media'])->name('image');
});
